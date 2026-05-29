<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with(['book', 'member']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('loan_code', 'like', "%{$search}%")
                  ->orWhereHas('book', fn($b) => $b->where('title', 'like', "%{$search}%"))
                  ->orWhereHas('member', fn($m) => $m->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default: semua kecuali rejected
            $query->whereNotIn('status', ['rejected']);
        }

        // Auto-update overdue
        Loan::where('status', 'borrowed')
            ->where('due_date', '<', Carbon::today())
            ->update(['status' => 'overdue']);

        $loans = $query->latest()->paginate(10)->withQueryString();

        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $books   = Book::where('stock', '>', 0)->orderBy('title')->get()
            ->filter(fn($b) => $b->isAvailable());
        $members = Member::where('status', 'active')->orderBy('name')->get();

        return view('loans.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id'   => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'loan_date' => 'required|date',
            'due_date'  => 'required|date|after:loan_date',
            'notes'     => 'nullable|string',
        ]);

        $book = Book::findOrFail($validated['book_id']);

        if (!$book->isAvailable()) {
            return back()->with('error', 'Stok buku tidak tersedia.')->withInput();
        }

        $validated['loan_code'] = $this->generateLoanCode();
        $validated['status']    = 'borrowed';

        Loan::create($validated);

        return redirect()->route('loans.index')
            ->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function show(Loan $loan)
    {
        $loan->load(['book', 'member']);
        return view('loans.show', compact('loan'));
    }

    public function returnBook(Loan $loan)
    {
        if ($loan->status === 'returned') {
            return back()->with('error', 'Buku sudah dikembalikan.');
        }

        if (in_array($loan->status, ['pending', 'rejected'])) {
            return back()->with('error', 'Buku belum disetujui untuk dipinjam.');
        }

        $loan->load(['book', 'member']);
        return view('loans.return', compact('loan'));
    }

    public function processReturn(Request $request, Loan $loan)
    {
        $request->validate([
            'return_date' => 'required|date|after_or_equal:' . $loan->loan_date->format('Y-m-d'),
        ]);

        $returnDate = Carbon::parse($request->return_date);
        $fine       = 0;

        if ($returnDate->gt($loan->due_date)) {
            $days = $loan->due_date->diffInDays($returnDate);
            $fine = $days * 1000;
        }

        $loan->update([
            'return_date' => $returnDate,
            'status'      => 'returned',
            'fine'        => $fine,
        ]);

        return redirect()->route('loans.index')
            ->with('success', 'Pengembalian buku berhasil dicatat.' . ($fine > 0 ? " Denda: Rp " . number_format($fine, 0, ',', '.') : ''));
    }

    public function receipt(Loan $loan)
    {
        $loan->load(['book', 'member']);
        return view('loans.receipt', compact('loan'));
    }

    public function destroy(Loan $loan)
    {
        if (!in_array($loan->status, ['returned', 'rejected'])) {
            return back()->with('error', 'Hanya peminjaman yang sudah dikembalikan atau ditolak yang dapat dihapus.');
        }

        $loan->delete();

        return redirect()->route('loans.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }

    private function generateLoanCode(): string
    {
        $date = Carbon::now()->format('Ymd');
        $last = Loan::whereDate('created_at', Carbon::today())->count() + 1;
        return 'LNS-' . $date . '-' . str_pad($last, 3, '0', STR_PAD_LEFT);
    }
}
