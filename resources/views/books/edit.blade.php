@extends('layouts.app')

@section('content')
    <h1>Modifier le livre</h1>
    <form action="{{ route('books.update', $book) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="title" class="form-control mb-3" value="{{ $book->title }}">
        <input type="text" name="isbn" class="form-control mb-3" value="{{ $book->isbn }}">
        <input type="number" name="copies" class="form-control mb-3" value="{{ $book->copies }}" min="1">
        <select name="author_id" class="form-select mb-3">
            @foreach ($authors as $author)
                <option value="{{ $author->id }}" @selected($book->author_id == $author->id)>{{ $author->first_name }} {{ $author->last_name }}</option>
            @endforeach
        </select>
        <select name="category_id" class="form-select mb-3">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($book->category_id == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button class="btn btn-success">Enregistrer</button>
    </form>
@endsection