@extends('layouts.app')

@section('content')
    <h1>Emprunts</h1>
    <a href="{{ route('loans.create') }}" class="btn btn-primary mb-3">Nouvel emprunt</a>

    <table class="table">
        <tr><th>Adhérent</th><th>Livre</th><th>À rendre le</th><th>Actions</th></tr>
        @foreach ($loans as $loan)
            <tr>
                <td>{{ $loan->user->name }}</td>
                <td>{{ $loan->book->title }}</td>
                <td>{{ $loan->due_at->format('d/m/Y') }}</td>
                <td>
                    @if (! $loan->returned_at)
                        <form action="{{ route('loans.return', $loan) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-sm btn-success">Rendre</button>
                        </form>
                    @else
                        ✅ Rendu
                        <form action="{{ route('loans.destroy', $loan) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cet emprunt ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
@endsection