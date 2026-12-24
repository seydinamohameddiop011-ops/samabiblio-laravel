@extends('layouts.app')

@section('content')
    <h1>Auteurs</h1>
    <a href="{{ route('authors.create') }}" class="btn btn-primary mb-3">Ajouter</a>

    <table class="table">
        @foreach ($authors as $author)
            <tr>
                <td>{{ $author->first_name }} {{ $author->last_name }}</td>
                <td>{{ $author->nationality }}</td>
                <td class="text-end">
                    <a href="{{ route('authors.edit', $author) }}" class="btn btn-sm btn-warning">Modifier</a>
                    <form action="{{ route('authors.destroy', $author) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection