<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberLoanController extends Controller
{
    public function index()
    {
        $member = Auth::user()->member;

        // Auto-update overdue
        Loan::where('member_id', $member->id)
            ->where('status', 'borrowed')
            ->where('due_date', '<', Carbon::today())
            ->update(['status' => 'overdue']);

        $loans = $member->loans()->with('book')->latest()->paginate(10);

        return view('member.loans.index', compact('loans'));
    }

    public function create(Request $request)
    {
        $book   = null;
        $bookId = $request->query('book_id');

        if ($bookId) {
            $book = Book::findOrFail($bookId);
            if (!$book->isAvailable()) {
                return redirect()->route('member.books.show', $book)
                    ->with('error', 'Maaf, stok buku ini sedang habis.');
            }
        }

        // Ambil buku yang stoknya > jumlah pinjaman aktif — query langsung, tidak N+1
        $books = Book::withCount(['loans as active_loans_count' => function ($q) {
                $q->whereIn('status', ['borrowed', 'overdue', 'return_requested']);
            }])
            ->orderBy('title')
            ->get()
            ->filter(fn($b) => $b->stock > $b->active_loans_count);

        return view('member.loans.create', compact('book', 'books'));
    }

    public function store(Request $request)
    {
        $member = Auth::user()->member;

        $validated = $request->validate([
            'book_id'  => 'required|exists:books,id',
            'due_date' => 'required|date|after:today|before_or_equal:' . Carbon::today()->addDays(30)->format('Y-m-d'),
            'notes'    => 'nullable|string|max:500',
        ], [
            'due_date.before_or_equal' => 'Maksimal peminjaman adalah 30 hari.',
        ]);

        $book = Book::findOrFail($validated['book_id']);

        if (!$book->isAvailable()) {
            return back()->with('error', 'Maaf, stok buku ini sedang habis.')->withInput();
        }

        $existing = $member->loans()
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'borrowed', 'overdue', 'return_requested'])
            ->exists();

        if ($existing) {
            return back()->with('error', 'Anda sudah memiliki pinjaman aktif untuk buku ini.')->withInput();
        }

        $activeLoanCount = $member->activeLoans()->count() + $member->pendingLoans()->count();
        if ($activeLoanCount >= 3) {
            return back()->with('error', 'Anda sudah mencapai batas maksimal 3 buku.')->withInput();
        }

        Loan::create([
            'loan_code' => $this->generateLoanCode(),
            'book_id'   => $book->id,
            'member_id' => $member->id,
            'loan_date' => Carbon::today(),
            'due_date'  => $validated['due_date'],
            'status'    => 'pending',
            'notes'     => $validated['notes'] ?? null,
        ]);

        return redirect()->route('member.loans.index')
            ->with('success', "Permintaan peminjaman \"{$book->title}\" berhasil diajukan. Tunggu persetujuan petugas.");
    }

    /** Ajukan pengembalian buku */
    public function requestReturn(Loan $loan)
    {
        $member = Auth::user()->member;

        // Pastikan pinjaman milik member ini
        if ($loan->member_id !== $member->id) {
            abort(403);
        }

        // Hanya bisa ajukan jika status borrowed atau overdue
        if (!in_array($loan->status, ['borrowed', 'overdue'])) {
            return back()->with('error', 'Tidak dapat mengajukan pengembalian untuk pinjaman ini.');
        }

        $loan->update(['status' => 'return_requested']);

        return back()->with('success', "Pengajuan pengembalian \"{$loan->book->title}\" berhasil dikirim. Tunggu konfirmasi petugas.");
    }

    /** Batalkan pengajuan pengembalian */
    public function cancelReturn(Loan $loan)
    {
        $member = Auth::user()->member;

        if ($loan->member_id !== $member->id) {
            abort(403);
        }

        if ($loan->status !== 'return_requested') {
            return back()->with('error', 'Tidak ada pengajuan pengembalian yang bisa dibatalkan.');
        }

        // Kembalikan ke status sebelumnya (cek apakah sudah overdue)
        $newStatus = $loan->due_date->isPast() ? 'overdue' : 'borrowed';
        $loan->update(['status' => $newStatus]);

        return back()->with('success', 'Pengajuan pengembalian berhasil dibatalkan.');
    }

    /** Cetak bukti pengembalian */
    public function receipt(Loan $loan)
    {
        $member = Auth::user()->member;

        if ($loan->member_id !== $member->id) {
            abort(403);
        }

        if ($loan->status !== 'returned') {
            return back()->with('error', 'Bukti hanya tersedia untuk pinjaman yang sudah dikembalikan.');
        }

        $loan->load(['book', 'member']);

        return view('member.loans.receipt', compact('loan'));
    }

    /** Batalkan pengajuan pinjam (hanya jika masih pending) */
    public function cancel(Loan $loan)
    {
        $member = Auth::user()->member;

        if ($loan->member_id !== $member->id) {
            abort(403);
        }

        if ($loan->status !== 'pending') {
            return back()->with('error', 'Hanya permintaan yang masih pending yang bisa dibatalkan.');
        }

        $loan->delete();

        return back()->with('success', 'Permintaan peminjaman berhasil dibatalkan.');
    }

    private function generateLoanCode(): string
    {
        $date = Carbon::now()->format('Ymd');
        $last = Loan::whereDate('created_at', Carbon::today())->count() + 1;
        return 'LNS-' . $date . '-' . str_pad($last, 3, '0', STR_PAD_LEFT);
    }
}
