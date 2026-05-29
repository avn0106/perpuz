<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $this->authorizeAdmin();

        $categories = Category::orderBy('name')->get()->map(function ($cat) {
            $cat->books_count = Book::where('category', $cat->name)->count();
            return $cat;
        });

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string|max:255',
        ], [
            'name.unique' => 'Kategori ini sudah ada.',
        ]);

        Category::create([
            'name'        => trim($request->name),
            'description' => $request->description,
        ]);

        return back()->with('success', "Kategori \"{$request->name}\" berhasil ditambahkan.");
    }

    public function update(Request $request, Category $category)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name,' . $category->id,
            'description' => 'nullable|string|max:255',
        ], [
            'name.unique' => 'Nama kategori sudah digunakan.',
        ]);

        $oldName = $category->name;
        $newName = trim($request->name);

        $category->update([
            'name'        => $newName,
            'description' => $request->description,
        ]);

        // Update semua buku yang pakai kategori lama
        if ($oldName !== $newName) {
            Book::where('category', $oldName)->update(['category' => $newName]);
        }

        return back()->with('success', "Kategori berhasil diperbarui.");
    }

    public function destroy(Category $category)
    {
        $this->authorizeAdmin();

        $booksCount = Book::where('category', $category->name)->count();
        if ($booksCount > 0) {
            return back()->with('error', "Kategori \"{$category->name}\" tidak bisa dihapus karena masih digunakan oleh {$booksCount} buku.");
        }

        $category->delete();

        return back()->with('success', "Kategori \"{$category->name}\" berhasil dihapus.");
    }

    private function authorizeAdmin(): void
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }
    }
}
