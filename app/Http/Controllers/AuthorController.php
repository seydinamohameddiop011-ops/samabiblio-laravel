<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::all();
        return view('authors.index', compact('authors'));
    }

    public function create()
    {
        return view('authors.create');
    }

    public function store(Request $request)
    {
        $request->validate(['first_name' => 'required', 'last_name' => 'required']);
        Author::create($request->all());
        return redirect()->route('authors.index');
    }

    public function edit(Author $author)
    {
        return view('authors.edit', compact('author'));
    }

    public function update(Request $request, Author $author)
    {
        $author->update($request->all());
        return redirect()->route('authors.index');
    }

    public function destroy(Author $author)
    {
        if ($author->books()->exists()) {
            return back()->withErrors('Impossible : des livres sont liés à cet auteur.');
        }

        $author->delete();
        return redirect()->route('authors.index');
    }
}