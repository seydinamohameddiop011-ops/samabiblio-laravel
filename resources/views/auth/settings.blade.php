@extends('layouts.app')

@section('content')
    <h2 class="fw-bold mb-4">⚙️ Paramètres</h2>
    <div class="box p-4" style="max-width: 600px">
        <form action="{{ route('settings.update') }}" method="POST">
            @csrf
            @method('PUT')
            <label class="form-label">Nom d'utilisateur</label>
            <input type="text" name="name" class="form-control mb-3" value="{{ auth()->user()->name }}" required>

            <label class="form-label">Mot de passe actuel</label>
            <input type="password" name="current_password" class="form-control mb-3" required>

            <label class="form-label">Nouveau mot de passe (laisser vide pour le garder)</label>
            <input type="password" name="password" class="form-control mb-3">

            <label class="form-label">Confirmer le nouveau mot de passe</label>
            <input type="password" name="password_confirmation" class="form-control mb-4">

            <button class="btn btn-primary btn-lg">Enregistrer</button>
        </form>
    </div>
@endsection