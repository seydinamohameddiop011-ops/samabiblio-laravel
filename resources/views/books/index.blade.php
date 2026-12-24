@extends('layouts.app')

@section('content')
    <h1>Livres</h1>
    <a href="{{ route('books.create') }}" class="btn btn-primary mb-3">Ajouter</a>

    <table class="table">
        <tr><th>Titre</th><th>Auteur</th><th>Catégorie</th><th>ISBN</th><th>Exemplaires</th><th></th></tr>
        @foreach ($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author->first_name }} {{ $book->author->last_name }}</td>
                <td>{{ $book->category->name }}</td>
                <td>{{ $book->isbn }}</td>
                <td>{{ $book->copies }}</td>
                <td class="text-end">
                    <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Modifier</a>
                    <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection