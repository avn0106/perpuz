<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LoanApprovalController extends Controller
{
    /** Daftar permintaan pending (pinjam + pengembalian) */
    public function index()
    {
        $pending = Loan::with(['book', 'member'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(15);

        $returnRequests = Loan::with(['book', 'member'])
            ->where('status', 'return_requested')
            ->latest()
            ->paginate(15);

        return view('loans.approvals', compact('pending', 'returnRequests'));
    }

    /** Setujui permintaan pinjam */
    public function approve(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses.');
        }

        if (!$loan->book->isAvailable()) {
            $loan->update(['status' => 'rejected']);
            return back()->with('error', 'Stok buku habis. Permintaan otomatis ditolak.');
        }

        $loan->update([
            'status'    => 'borrowed',
            'loan_date' => Carbon::today(),
        ]);

        return back()->with('success', "Peminjaman \"{$loan->book->title}\" oleh {$loan->member->name} disetujui.");
    }

    /** Tolak permintaan pinjam */
    public function reject(Request $request, Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses.');
        }

        $loan->update([
            'status' => 'rejected',
            'notes'  => $request->input('reason', 'Ditolak oleh petugas.'),
        ]);

        return back()->with('success', "Permintaan peminjaman \"{$loan->book->title}\" ditolak.");
    }

    /** Konfirmasi pengembalian — stok otomatis bertambah karena activeLoans berkurang */
    public function confirmReturn(Request $request, Loan $loan)
    {
        if ($loan->status !== 'return_requested') {
            return back()->with('error', 'Tidak ada pengajuan pengembalian untuk pinjaman ini.');
        }

        $returnDate = Carbon::today();

        // Hitung denda jika terlambat
        $fine = 0;
        if ($returnDate->gt($loan->due_date)) {
            $fine = $loan->due_date->diffInDays($returnDate) * 1000;
        }

        // Update status → returned
        // Stok otomatis bertambah karena available_stock = stock - activeLoans
        // dan 'returned' tidak masuk activeLoans
        $loan->update([
            'status'      => 'returned',
            'return_date' => $returnDate,
            'fine'        => $fine,
        ]);

        $msg = "Pengembalian \"{$loan->book->title}\" oleh {$loan->member->name} dikonfirmasi.";
        if ($fine > 0) {
            $msg .= " Denda: Rp " . number_format($fine, 0, ',', '.');
        }

        // Redirect ke halaman struk agar petugas bisa langsung cetak
        return redirect()->route('reports.loan-receipt', $loan)
            ->with('success', $msg)
            ->with('just_confirmed', true);
    }

    /** Tolak pengajuan pengembalian (kembalikan ke borrowed/overdue) */
    public function rejectReturn(Request $request, Loan $loan)
    {
        if ($loan->status !== 'return_requested') {
            return back()->with('error', 'Tidak ada pengajuan pengembalian untuk pinjaman ini.');
        }

        $newStatus = $loan->due_date->isPast() ? 'overdue' : 'borrowed';
        $loan->update([
            'status' => $newStatus,
            'notes'  => $request->input('reason', ''),
        ]);

        return back()->with('success', "Pengajuan pengembalian \"{$loan->book->title}\" ditolak.");
    }
}
