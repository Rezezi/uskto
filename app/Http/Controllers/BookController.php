<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Menampilkan daftar buku.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        if ($search) {
            $books = Book::with('category')
                ->where('title', 'like', '%' . $search . '%')
                ->orWhere('author', 'like', '%' . $search . '%')
                ->get();
        } else {
            $books = Book::with('category')->get();
        }

        return view('book.index', compact('books'));
    }

    /**
     * Form tambah buku.
     */
    public function create()
    {
        $categories = Category::all(); // Ambil semua kategori
        return view('book.create', compact('categories'));
    }

    /**
     * Simpan buku baru.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'author' => 'required|string|max:255',
                'category_id' => 'required|exists:categories,id',
                'price' => 'required|numeric',
                'stock' => 'required|integer',
                'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
                'description' => 'required|string|max:500',
            ]);

            // Simpan file gambar
            $imagePath = $request->file('image')->store('books', 'public');

            // Simpan ke database
            Book::create([
                'title' => $validated['title'],
                'author' => $validated['author'],
                'category_id' => $validated['category_id'],
                'price' => $validated['price'],
                'stock' => $validated['stock'],
                'image' => $imagePath,
                'description' => $validated['description'],
            ]);

            return redirect()->route('book.index')->with('success', 'Buku berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Form edit buku.
     */
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();
        return view('book.edit', compact('book', 'categories'));
    }

    /**
     * Update buku.
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'author' => 'required|string|max:255',
                'category_id' => 'required|exists:categories,id',
                'price' => 'required|numeric',
                'stock' => 'required|integer',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'description' => 'required|string|max:500',
            ]);

            $book = Book::findOrFail($id);

            // Jika ada gambar baru
            if ($request->hasFile('image')) {
                Storage::delete('public/' . $book->image);
                $imagePath = $request->file('image')->store('books', 'public');
                $book->image = $imagePath;
            }

            // Update data
            $book->update([
                'title' => $validated['title'],
                'author' => $validated['author'],
                'category_id' => $validated['category_id'],
                'price' => $validated['price'],
                'stock' => $validated['stock'],
                'description' => $validated['description'],
            ]);

            return redirect()->route('book.index')->with('success', 'Buku berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Hapus buku.
     */
    public function destroy($id)
    {
        try {
            $book = Book::findOrFail($id);

            // Hapus gambar jika ada
            Storage::delete('public/' . $book->image);

            $book->delete();

            return redirect()->route('book.index')->with('success', 'Buku berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
