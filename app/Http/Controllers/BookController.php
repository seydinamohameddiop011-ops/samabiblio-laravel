<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        $authors = Author::all();
        $categories = Category::all();
        return view('books.create', compact('authors', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'isbn' => 'required|unique:books',
            'copies' => 'required|integer|min:1',
            'category_id' => 'required',
            'author_id' => 'required',
        ]);

        Book::create($request->all());
        return redirect()->route('books.index');
    }

    public function edit(Book $book)
    {
        $authors = Author::all();
        $categories = Category::all();
        return view('books.edit', compact('book', 'authors', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $book->update($request->all());
        return redirect()->route('books.index');
    }

    public function destroy(Book $book)
    {
        if ($book->loans()->exists()) {
            return back()->withErrors('Impossible : ce livre figure dans des emprunts.');
        }

        $book->delete();
        return redirect()->route('books.index');
    }
}