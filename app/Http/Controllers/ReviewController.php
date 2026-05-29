<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['book', 'member'])->latest();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->whereHas('book',   fn($b) => $b->where('title',  'like', "%$s%"))
                  ->orWhereHas('member', fn($m) => $m->where('name', 'like', "%$s%"));
            });
        }

        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        $reviews        = $query->paginate(15)->withQueryString();
        $totalReviews   = Review::count();
        $avgRating      = number_format(Review::avg('rating') ?? 0, 1);
        $reviewedBooks  = Review::distinct('book_id')->count('book_id');
        $activeReviewers = Review::distinct('member_id')->count('member_id');

        return view('reviews.index', compact(
            'reviews', 'totalReviews', 'avgRating', 'reviewedBooks', 'activeReviewers'
        ));
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
