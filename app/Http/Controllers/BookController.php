<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $books      = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->pluck('name');

        return view('books.index', compact('books', 'categories'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        $categories = Category::orderBy('name')->pluck('name');
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'isbn'           => 'nullable|string|unique:books,isbn',
            'publisher'      => 'nullable|string|max:255',
            'published_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'category'       => 'required|string|max:100',
            'stock'          => 'required|integer|min:1',
            'description'    => 'nullable|string',
            'cover_image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Upload cover jika ada
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('covers', 'public');
        }

        Book::create($validated);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(Book $book)
    {
        $book->load(['loans.member']);
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $this->authorizeAdmin();
        $categories = Category::orderBy('name')->pluck('name');
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'isbn'           => 'nullable|string|unique:books,isbn,' . $book->id,
            'publisher'      => 'nullable|string|max:255',
            'published_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'category'       => 'required|string|max:100',
            'stock'          => 'required|integer|min:1',
            'description'    => 'nullable|string',
            'cover_image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Upload cover baru jika ada
        if ($request->hasFile('cover_image')) {
            // Hapus cover lama
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')
                ->store('covers', 'public');
        }

        // Hapus cover jika dicentang
        if ($request->boolean('remove_cover') && $book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
            $validated['cover_image'] = null;
        }

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        $this->authorizeAdmin();

        if ($book->activeLoans()->exists()) {
            return back()->with('error', 'Buku tidak dapat dihapus karena masih dipinjam.');
        }

        // Hapus cover saat buku dihapus
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }

    private function authorizeAdmin(): void
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }
    }
}
