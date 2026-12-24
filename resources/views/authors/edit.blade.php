@extends('layouts.app')

@section('content')
    <h1>Modifier l'auteur</h1>
    <form action="{{ route('authors.update', $author) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="first_name" class="form-control mb-3" value="{{ $author->first_name }}">
        <input type="text" name="last_name" class="form-control mb-3" value="{{ $author->last_name }}">
        <input type="text" name="nationality" class="form-control mb-3" value="{{ $author->nationality }}">
        <button class="btn btn-success">Enregistrer</button>
    </form>
@endsection