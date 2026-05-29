<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /** Laporan buku */
    public function books(Request $request)
    {
        $query = Book::withCount([
            'loans',
            'loans as active_loans_count' => fn($q) => $q->whereIn('status', ['borrowed','overdue','return_requested']),
            'loans as returned_count'     => fn($q) => $q->where('status', 'returned'),
        ])->withAvg('reviews', 'rating');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('title','like',"%$s%")->orWhere('author','like',"%$s%"));
        }

        $books      = $query->orderByDesc('loans_count')->paginate(20)->withQueryString();
        $categories = Book::distinct()->pluck('category')->sort()->values();

        $totalBooks     = Book::count();
        $totalStock     = Book::sum('stock');
        $totalBorrowed  = Loan::whereIn('status',['borrowed','overdue','return_requested'])->count();
        $totalReturned  = Loan::where('status','returned')->count();

        return view('reports.books', compact(
            'books','categories','totalBooks','totalStock','totalBorrowed','totalReturned'
        ));
    }

    /** Bukti peminjaman (cetak) */
    public function loanReceipt(Loan $loan)
    {
        $loan->load(['book','member']);
        return view('reports.loan-receipt', compact('loan'));
    }

    /** Laporan peminjaman */
    public function loans(Request $request)
    {
        $query = Loan::with(['book','member']);

        $from = $request->filled('from') ? Carbon::parse($request->from) : Carbon::now()->startOfMonth();
        $to   = $request->filled('to')   ? Carbon::parse($request->to)   : Carbon::now()->endOfMonth();

        $query->whereBetween('loan_date', [$from->startOfDay(), $to->endOfDay()]);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $loans = $query->latest()->paginate(20)->withQueryString();

        $summary = [
            'total'    => $query->count(),
            'borrowed' => Loan::whereBetween('loan_date',[$from,$to])->whereIn('status',['borrowed','overdue'])->count(),
            'returned' => Loan::whereBetween('loan_date',[$from,$to])->where('status','returned')->count(),
            'overdue'  => Loan::whereBetween('loan_date',[$from,$to])->where('status','overdue')->count(),
            'fine'     => Loan::whereBetween('loan_date',[$from,$to])->sum('fine'),
        ];

        return view('reports.loans', compact('loans','summary','from','to'));
    }
}
