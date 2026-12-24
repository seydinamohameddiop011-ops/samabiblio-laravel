@extends('layouts.app')

@section('content')
    <h1>Modifier la catégorie</h1>
    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="name" class="form-control mb-3" value="{{ $category->name }}">
        <button class="btn btn-success">Enregistrer</button>
    </form>
@endsection