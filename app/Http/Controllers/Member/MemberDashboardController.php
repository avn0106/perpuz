<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class MemberDashboardController extends Controller
{
    public function index()
    {
        $member = Auth::user()->member;

        // Auto-update overdue
        Loan::where('member_id', $member->id)
            ->where('status', 'borrowed')
            ->where('due_date', '<', Carbon::today())
            ->update(['status' => 'overdue']);

        $activeLoans   = $member->activeLoans()->with('book')->get();
        $pendingLoans  = $member->pendingLoans()->with('book')->get();
        $totalBorrowed = $member->loans()->where('status', 'returned')->count();
        $totalFine     = $member->loans()->sum('fine');
        $overdueCount  = $member->loans()->where('status', 'overdue')->count();

        // Struk terbaru yang baru dikembalikan (dalam 24 jam terakhir)
        $latestReceipt = $member->loans()
            ->where('status', 'returned')
            ->whereDate('return_date', Carbon::today())
            ->with('book')
            ->latest('updated_at')
            ->first();

        // Buku yang sudah dikembalikan oleh member ini
        $returnedBookIds = $member->loans()
            ->where('status', 'returned')
            ->pluck('book_id')
            ->unique()
            ->toArray();

        // Buku yang sudah diulas oleh member ini
        $reviewedBookIds = $member->reviews()->pluck('book_id')->toArray();

        // Buku yang bisa diulas = sudah dikembalikan tapi belum diulas
        $reviewableBookIds = array_diff($returnedBookIds, $reviewedBookIds);

        $reviewableBooks = Book::whereIn('id', $reviewableBookIds)
            ->orderBy('title')
            ->take(5)
            ->get();

        // Rekomendasi buku populer yang tersedia — query langsung, tidak N+1
        $recommended = Book::withCount([
                'loans as active_loans_count' => fn($q) =>
                    $q->whereIn('status', ['borrowed', 'overdue', 'return_requested']),
                'loans',
            ])
            ->orderByDesc('loans_count')
            ->get()
            ->filter(fn($b) => ($b->stock - $b->active_loans_count) > 0)
            ->take(4);

        return view('member.dashboard', compact(
            'member', 'activeLoans', 'pendingLoans',
            'totalBorrowed', 'totalFine', 'overdueCount',
            'reviewableBooks', 'recommended', 'latestReceipt'
        ));
    }
}
