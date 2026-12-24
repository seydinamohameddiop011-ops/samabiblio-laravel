@extends('layouts.app')

@section('content')
    <h1>Nouvel auteur</h1>
    <form action="{{ route('authors.store') }}" method="POST">
        @csrf
        <input type="text" name="first_name" class="form-control mb-3" placeholder="Prénom">
        <input type="text" name="last_name" class="form-control mb-3" placeholder="Nom">
        <input type="text" name="nationality" class="form-control mb-3" placeholder="Nationalité">
        <button class="btn btn-success">Enregistrer</button>
    </form>
@endsection