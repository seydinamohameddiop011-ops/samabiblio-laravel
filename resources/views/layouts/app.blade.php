<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SamaBiblio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f1f4f9; }
        .side { position: fixed; inset: 0 auto 0 0; width: 250px; padding: 24px 14px; background: #0b1730; display: flex; flex-direction: column; gap: 6px; }
        .side a, .side button { color: #cbd5e1; text-decoration: none; padding: 13px 16px; border-radius: 10px; border: 0; background: none; text-align: left; width: 100%; }
        .side a:hover, .side a.on { background: #1d5fd1; color: white; }
        .content { margin-left: 250px; padding: 32px 40px; }
        .box, .table { background: white; border-radius: 16px; box-shadow: 0 6px 24px #0b173012; }
        .icon { width: 56px; height: 56px; border-radius: 12px; display: grid; place-items: center; font-size: 1.6rem; background: #eaf1ff; }
        .table > * > tr > * { padding: 14px; }
        .avatar { list-style: none; width: 48px; height: 48px; border-radius: 50%; background: #1d5fd1; color: white; display: grid; place-items: center; font-weight: 700; cursor: pointer; }
    </style>
</head>
<body>
    @auth
   <nav class="side">
    <h4 class="text-white fw-bold px-3 mb-4">📖 SAMABIBLIO</h4>
    @if (auth()->user()->role !== 'member')
        <a href="{{ route('dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('books.index') }}">📚 Livres</a>
        <a href="{{ route('categories.index') }}">🏷️ Catégories</a>
        <a href="{{ route('authors.index') }}">✍️ Auteurs</a>
        <a href="{{ route('loans.index') }}">🔄 Emprunts</a>
        <a href="{{ route('loans.overdue') }}">⏰ Retards</a>
    @else
        <a href="{{ route('loans.mine') }}">📖 Mes emprunts</a>
    @endif
    <a href="{{ route('catalogue') }}">🔎 Catalogue</a>
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('users.index') }}">👥 Comptes</a>
    @endif
    <div class="mt-auto border-top border-secondary pt-2">
        <a class="d-block" href="{{ route('settings') }}">⚙️ Paramètres</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="text-danger">🚪 Déconnexion</button>
        </form>
    </div>
</nav>
    @endauth

    <main class="{{ auth()->check() ? 'content' : 'container py-5' }}">
        @auth
        <div class="d-flex justify-content-end">
            <details class="position-relative">
                <summary class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</summary>
                <div class="dropdown-menu show end-0 mt-2 shadow">
                    <span class="dropdown-header">{{ auth()->user()->name }}</span>
                    <a class="dropdown-item" href="{{ route('settings') }}">⚙️ Paramètres</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="dropdown-item text-danger">🚪 Déconnexion</button>
                    </form>
                </div>
            </details>
        </div>
        @endauth

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @foreach ($errors->all() as $error)
            <div class="alert alert-danger">{{ $error }}</div>
        @endforeach
        @if (auth()->check() && ! request()->routeIs('dashboard'))
    <button type="button" class="btn btn-outline-secondary mb-3" onclick="history.back()">← Retour</button>
@endif
        @yield('content')
    </main>
</body>
</html>