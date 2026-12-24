@extends('layouts.app')

@section('content')
    <h1>Comptes</h1>
    <form action="{{ route('users.store') }}" method="POST" class="box p-4 mb-4">
        @csrf
        <input name="name" class="form-control mb-2" placeholder="Nom" required>
        <input type="email" name="email" class="form-control mb-2" placeholder="E-mail" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Mot de passe (8 minimum)" required>
        <select name="role" class="form-select mb-2">
            <option value="member">Adhérent</option>
            <option value="librarian">Bibliothécaire</option>
            <option value="admin">Administrateur</option>
        </select>
        <button class="btn btn-primary">Créer le compte</button>
    </form>
    <table class="table">
        @foreach ($users as $user)
            <tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->role }}</td></tr>
        @endforeach
    </table>
@endsection