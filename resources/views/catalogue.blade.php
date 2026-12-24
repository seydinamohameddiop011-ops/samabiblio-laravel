@extends('layouts.app')

@section('content')
<div class="box p-4">
    <h1>Catalogue</h1>
    <form class="d-flex gap-2 my-3">
        <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Titre ou auteur">
        <select name="category" class="form-select">
            <option value="">Toutes les catégories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary">Rechercher</button>
    </form>
    <div class="row g-3">
        @forelse ($books as $book)
            @php($dispo = $book->copies - $book->loans->whereNull('returned_at')->count())
            <div class="col-md-3">
                <div class="card h-100 p-3">
                    <h5>{{ $book->title }}</h5>
                    <p>{{ $book->author->first_name }} {{ $book->author->last_name }}<br>{{ $book->category->name }}</p>
                    <span class="badge {{ $dispo > 0 ? 'bg-success' : 'bg-danger' }}">{{ $dispo > 0 ? "$dispo disponible(s)" : 'Indisponible' }}</span>
                </div>
            </div>
        @empty
            <p>Aucun livre trouvé.</p>
        @endforelse
    </div>
    <div class="mt-3">{{ $books->links('pagination::bootstrap-5') }}</div>
</div>
@endsection