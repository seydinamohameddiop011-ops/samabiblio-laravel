@extends('layouts.app')

@section('content')
    <h1>Mes emprunts</h1>
    <table class="table">
        <tr><th>Livre</th><th>Emprunté le</th><th>À rendre le</th><th>Statut</th></tr>
        @forelse ($loans as $loan)
            <tr>
                <td>{{ $loan->book->title }}</td>
                <td>{{ $loan->borrowed_at->format('d/m/Y') }}</td>
                <td>{{ $loan->due_at->format('d/m/Y') }}</td>
                <td>{{ $loan->returned_at ? '✅ Rendu' : ($loan->due_at->isPast() ? '🔴 En retard' : '🟢 En cours') }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Aucun emprunt.</td></tr>
        @endforelse
    </table>
@endsection