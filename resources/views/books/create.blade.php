@extends('layouts.app')

@section('content')
    <h1>Nouveau livre</h1>
    <form action="{{ route('books.store') }}" method="POST">
        @csrf
        <input type="text" name="title" class="form-control mb-3" placeholder="Titre">
        <input type="text" name="isbn" class="form-control mb-3" placeholder="ISBN">
        <input type="number" name="copies" class="form-control mb-3" value="1" min="1">
        <select name="author_id" class="form-select mb-3">
            @foreach ($authors as $author)
                <option value="{{ $author->id }}">{{ $author->first_name }} {{ $author->last_name }}</option>
            @endforeach
        </select>
        <select name="category_id" class="form-select mb-3">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
        <button class="btn btn-success">Enregistrer</button>
    </form>
@endsection