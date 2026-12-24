@extends('layouts.app')

@section('content')
    <h2 class="fw-bold">Bonjour, {{ auth()->user()->name }} 👋</h2>
    <p class="text-muted">Voici un aperçu de votre bibliothèque aujourd'hui.</p>

    <div class="d-flex justify-content-between align-items-center my-4">
        <h4 class="fw-bold">Tableau de bord</h4>
        <a href="{{ route('loans.create') }}" class="btn btn-primary btn-lg">+ Nouvel emprunt</a>
    </div>

    <div class="row g-4 mb-4">
        @foreach (collect($stats)->except('🏷️ Catégories') as $label => $value)
            <div class="col">
                <div class="box p-4 d-flex align-items-center gap-3 h-100">
                    <div class="icon">{{ \Illuminate\Support\Str::before($label, ' ') }}</div>
                    <div>
                        <div class="text-muted">{{ \Illuminate\Support\Str::after($label, ' ') }}</div>
                        <div class="fs-2 fw-bold">{{ $value }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="box p-4 h-100">
                <h5 class="fw-bold">Derniers emprunts</h5>
                <table class="table shadow-none">
                    @forelse ($loans as $loan)
                        <tr>
                            <td>{{ $loan->user->name }}</td>
                            <td>{{ $loan->book->title }}</td>
                            <td>{{ $loan->returned_at ? '✅ Rendu' : '⏳ ' . $loan->due_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr><td class="text-center text-muted">Aucun emprunt à afficher</td></tr>
                    @endforelse
                </table>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="box p-4 h-100">
                <h5 class="fw-bold mb-3">Actions rapides</h5>
                <div class="row g-3">
                    @foreach (['books.create' => '📚 Nouveau livre', 'authors.create' => '✍️ Nouvel auteur', 'categories.create' => '🏷️ Nouvelle catégorie', 'loans.index' => '🔄 Voir les emprunts'] as $route => $text)
                        <div class="col-6">
                            <a href="{{ route($route) }}" class="btn btn-outline-secondary w-100 h-100 py-4">{{ $text }} →</a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection