@extends('layouts.app')

@section('content')
    <div class="box mx-auto mt-4 p-5" style="max-width: 460px">
        <div class="text-center mb-4">
            <div style="font-size: 4rem">📖</div>
            <h2 class="fw-bold">SamaBiblio</h2>
            <p class="text-muted">Bibliothèque universitaire</p>
        </div>
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <label class="form-label fw-bold">Identifiant</label>
            <input type="text" name="name" class="form-control form-control-lg mb-3" placeholder="Votre identifiant" required autofocus>

            <label class="form-label fw-bold">Mot de passe</label>
            <div class="input-group mb-3">
                <input type="password" name="password" id="password" class="form-control form-control-lg" placeholder="Votre mot de passe" required>
                <button type="button" class="btn btn-outline-secondary" onclick="password.type = password.type === 'password' ? 'text' : 'password'">👁</button>
            </div>

            <label class="mb-3"><input type="checkbox" name="remember"> Se souvenir de moi</label>
            <button class="btn btn-primary btn-lg w-100">Se connecter</button>
        </form>
    </div>
    <p class="text-center text-muted mt-3">© {{ date('Y') }} SamaBiblio</p>
@endsection