@extends('layouts.app')

@section('content')
    <h1>Nouvel emprunt</h1>
    <form action="{{ route('loans.store') }}" method="POST" class="box p-4 mb-4">
        @csrf
        <label class="form-label">Adhérent</label>
        <select name="user_id" class="form-select mb-3">
            @foreach ($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>
        <label class="form-label">Livre</label>
        <select name="book_id" class="form-select mb-3">
            @foreach ($books as $book)
                <option value="{{ $book->id }}">{{ $book->title }}</option>
            @endforeach
        </select>
        <button class="btn btn-success">Enregistrer l'emprunt</button>
    </form>

    <h4>Nouvel adhérent</h4>
    <form action="{{ route('members.store') }}" method="POST" class="box p-4">
        @csrf
        <input type="text" name="name" class="form-control mb-3" placeholder="Prénom et nom" required>
        <input type="email" name="email" class="form-control mb-3" placeholder="E-mail" required>
        <button class="btn btn-primary">Ajouter l'adhérent</button>
    </form>
@endsection