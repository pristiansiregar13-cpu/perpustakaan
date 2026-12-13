<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    private function rules()
    {
        return [
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required|integer|min:1900|max:2100',
            'stok' => 'required|integer|min:0',
        ];
    }

   public function index(Request $request)
{
    $books = Book::when($request->q, function ($query, $q) {
        $query->where('judul', 'like', "%$q%")
              ->orWhere('penulis', 'like', "%$q%");
    })->latest()->get();

    return view('books.index', compact('books'));
}

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        Book::create($request->validate($this->rules()));
        return redirect()->route('books.index')->with('success', 'Buku ditambahkan');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $book->update($request->validate($this->rules()));
        return redirect()->route('books.index')->with('success', 'Buku diperbarui');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Buku dihapus');
    }
}