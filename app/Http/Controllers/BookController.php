<?php
namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Publisher;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index() {
        $books = Book::with(['author','publisher'])->get();
        return view('books.index', compact('books'));
    }

    public function create() {
        $authors = Author::all();
        $publishers = Publisher::all();
        return view('books.create', compact('authors','publishers'));
    }

    public function store(Request $request) {
        $request->validate([
            'title'=>'required',
            'author_id'=>'required',
            'publisher_id'=>'required',
            'year'=>'required|numeric',
            'stock'=>'required|numeric'
        ]);
        Book::create($request->all());
        return redirect()->route('books.index')->with('success','Book berhasil ditambahkan!');
    }

    public function edit(Book $book) {
        $authors = Author::all();
        $publishers = Publisher::all();
        return view('books.edit', compact('book','authors','publishers'));
    }

    public function update(Request $request, Book $book) {
        $request->validate([
            'title'=>'required',
            'author_id'=>'required',
            'publisher_id'=>'required',
            'year'=>'required|numeric',
            'stock'=>'required|numeric'
        ]);
        $book->update($request->all());
        return redirect()->route('books.index')->with('success','Book berhasil diupdate!');
    }

    public function destroy(Book $book) {
        $book->delete();
        return redirect()->route('books.index')->with('success','Book berhasil dihapus!');
    }
}
