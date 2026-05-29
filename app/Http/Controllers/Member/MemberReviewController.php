<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberReviewController extends Controller
{
    public function store(Request $request, Book $book)
    {
        $member = Auth::user()->member;

        // Hanya bisa review buku yang sudah pernah dipinjam & dikembalikan
        if (!$member->hasBorrowed($book->id)) {
            return back()->with('error', 'Anda hanya bisa mengulas buku yang sudah pernah Anda pinjam dan kembalikan.');
        }

        // Cek sudah pernah review
        if ($member->hasReviewed($book->id)) {
            return back()->with('error', 'Anda sudah pernah mengulas buku ini.');
        }

        $validated = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Review::create([
            'book_id'   => $book->id,
            'member_id' => $member->id,
            'rating'    => $validated['rating'],
            'comment'   => $validated['comment'] ?? null,
        ]);

        return back()->with('success', 'Ulasan Anda berhasil disimpan. Terima kasih!');
    }

    public function update(Request $request, Book $book)
    {
        $member = Auth::user()->member;
        $review = Review::where('book_id', $book->id)
            ->where('member_id', $member->id)
            ->firstOrFail();

        $validated = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review->update($validated);

        return back()->with('success', 'Ulasan berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        $member = Auth::user()->member;
        Review::where('book_id', $book->id)
            ->where('member_id', $member->id)
            ->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
