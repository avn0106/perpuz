<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberBookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::withCount([
                'loans as active_loans_count' => fn($q) =>
                    $q->whereIn('status', ['borrowed', 'overdue', 'return_requested']),
                'loans',
            ])
            ->withAvg('reviews', 'rating');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) =>
                $q->where('title', 'like', "%$s%")
                  ->orWhere('author', 'like', "%$s%")
                  ->orWhere('isbn', 'like', "%$s%")
            );
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $books      = $query->latest()->paginate(12)->withQueryString();
        $categories = Book::distinct()->pluck('category')->sort()->values();

        $member          = Auth::user()->member;
        $borrowedBookIds = $member->activeLoans()->pluck('book_id')->toArray();
        $pendingBookIds  = $member->pendingLoans()->pluck('book_id')->toArray();

        return view('member.books.index', compact(
            'books', 'categories', 'borrowedBookIds', 'pendingBookIds'
        ));
    }

    public function show(Book $book)
    {
        $book->load(['reviews.member']);
        $member = Auth::user()->member;

        $myReview       = $book->reviews->firstWhere('member_id', $member->id);
        $canReview      = $member->hasBorrowed($book->id) && !$myReview;
        $alreadyPending = $member->pendingLoans()->where('book_id', $book->id)->exists();
        $alreadyBorrowing = $member->activeLoans()->where('book_id', $book->id)->exists();

        return view('member.books.show', compact(
            'book', 'myReview', 'canReview', 'alreadyPending', 'alreadyBorrowing'
        ));
    }
}
