@extends('layouts.app')

@section('content')
    <h1>Nouvelle catégorie</h1>
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <input type="text" name="name" class="form-control mb-3" placeholder="Nom">
        <button class="btn btn-success">Enregistrer</button>
    </form>
@endsection