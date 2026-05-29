<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Auto-update overdue
        Loan::where('status', 'borrowed')
            ->where('due_date', '<', Carbon::today())
            ->update(['status' => 'overdue']);

        if (Auth::user()->role === 'admin') {
            return $this->adminDashboard();
        }

        return $this->staffDashboard();
    }

    private function adminDashboard()
    {
        $totalBooks    = Book::count();
        $totalMembers  = Member::where('status', 'active')->count();
        $totalLoans    = Loan::whereIn('status', ['borrowed', 'overdue'])->count();
        $overdueLoans  = Loan::where('status', 'overdue')->count();
        $totalUsers    = User::count();
        $returnedToday = Loan::where('status', 'returned')
            ->whereDate('return_date', Carbon::today())->count();
        $pendingLoans  = Loan::where('status', 'pending')->count();

        $recentLoans = Loan::with(['book', 'member'])
            ->latest()->take(6)->get();

        $popularBooks = Book::withCount(['loans' => fn($q) =>
            $q->whereMonth('loan_date', Carbon::now()->month)
        ])->orderByDesc('loans_count')->take(5)->get();

        $overdueList = Loan::with(['book', 'member'])
            ->where('status', 'overdue')
            ->orderBy('due_date')
            ->take(5)->get();

        // Statistik per bulan (6 bulan terakhir)
        $monthlyStats = collect(range(5, 0))->map(function ($i) {
            $month = Carbon::now()->subMonths($i);
            return [
                'label'   => $month->isoFormat('MMM'),
                'loans'   => Loan::whereYear('loan_date', $month->year)
                                 ->whereMonth('loan_date', $month->month)->count(),
                'returns' => Loan::where('status', 'returned')
                                 ->whereYear('return_date', $month->year)
                                 ->whereMonth('return_date', $month->month)->count(),
            ];
        });

        return view('dashboard.admin', compact(
            'totalBooks', 'totalMembers', 'totalLoans', 'overdueLoans',
            'totalUsers', 'returnedToday', 'pendingLoans', 'recentLoans',
            'popularBooks', 'overdueList', 'monthlyStats'
        ));
    }

    private function staffDashboard()
    {
        $totalLoans   = Loan::whereIn('status', ['borrowed', 'overdue'])->count();
        $overdueLoans = Loan::where('status', 'overdue')->count();
        $totalBooks   = Book::count();
        $availableBooks = Book::all()->filter(fn($b) => $b->isAvailable())->count();

        $myTodayLoans = Loan::with(['book', 'member'])
            ->whereDate('loan_date', Carbon::today())
            ->latest()->get();

        $overdueList = Loan::with(['book', 'member'])
            ->where('status', 'overdue')
            ->orderBy('due_date')
            ->take(8)->get();

        $recentLoans = Loan::with(['book', 'member'])
            ->latest()->take(8)->get();

        return view('dashboard.staff', compact(
            'totalLoans', 'overdueLoans', 'totalBooks', 'availableBooks',
            'myTodayLoans', 'overdueList', 'recentLoans'
        ));
    }
}
