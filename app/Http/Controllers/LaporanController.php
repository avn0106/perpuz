<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // ── Filter params ──────────────────────────────────────────────────
        $filterCategory = $request->input('category');
        $filterMonth    = $request->input('month');   // format: YYYY-MM
        $filterYear     = $request->input('year');

        // ── Summary stats ──────────────────────────────────────────────────
        $totalBuku = Book::count();

        $loanQuery = Loan::query();
        if ($filterMonth) {
            $loanQuery->whereRaw("DATE_FORMAT(loan_date, '%Y-%m') = ?", [$filterMonth]);
        } elseif ($filterYear) {
            $loanQuery->whereYear('loan_date', $filterYear);
        }

        $totalDipinjam    = (clone $loanQuery)->whereIn('status', ['borrowed','overdue','returned','return_requested'])->count();
        $totalDikembalikan = (clone $loanQuery)->where('status', 'returned')->count();
        $totalDenda       = (clone $loanQuery)->where('status', 'returned')->sum('fine');

        // ── Per-book aggregates (no N+1) ───────────────────────────────────
        $booksQuery = Book::query()
            ->withCount([
                'loans as total_dipinjam' => function ($q) use ($filterMonth, $filterYear) {
                    $q->whereIn('status', ['borrowed','overdue','returned','return_requested']);
                    if ($filterMonth) {
                        $q->whereRaw("DATE_FORMAT(loan_date, '%Y-%m') = ?", [$filterMonth]);
                    } elseif ($filterYear) {
                        $q->whereYear('loan_date', $filterYear);
                    }
                },
                'loans as total_dikembalikan' => function ($q) use ($filterMonth, $filterYear) {
                    $q->where('status', 'returned');
                    if ($filterMonth) {
                        $q->whereRaw("DATE_FORMAT(loan_date, '%Y-%m') = ?", [$filterMonth]);
                    } elseif ($filterYear) {
                        $q->whereYear('loan_date', $filterYear);
                    }
                },
            ])
            ->withAvg('reviews as avg_rating', 'rating');

        if ($filterCategory) {
            $booksQuery->where('category', $filterCategory);
        }

        $books = $booksQuery->orderByDesc('total_dipinjam')->get();

        // ── Available stock per book (uses activeLoans count) ──────────────
        // Load activeLoans count to avoid N+1
        $books->loadCount('activeLoans');

        // ── Category list for filter dropdown ─────────────────────────────
        $categories = Book::select('category')->distinct()->orderBy('category')->pluck('category');

        // ── Year list for filter dropdown ──────────────────────────────────
        $years = Loan::selectRaw('YEAR(loan_date) as yr')
            ->distinct()
            ->orderByDesc('yr')
            ->pluck('yr');

        return view('laporan.index', compact(
            'books',
            'totalBuku',
            'totalDipinjam',
            'totalDikembalikan',
            'totalDenda',
            'categories',
            'years',
            'filterCategory',
            'filterMonth',
            'filterYear'
        ));
    }
}
