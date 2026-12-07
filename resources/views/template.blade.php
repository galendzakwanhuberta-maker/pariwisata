<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Informasi Pariwisata')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand bg-light border-bottom mb-3">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Sistem Informasi Pariwisata</a>
        <div class="navbar-nav ms-auto align-items-center">
            <a class="nav-link" href="{{ route('home') }}">Beranda</a>
            <a class="nav-link" href="{{ route('destinasi') }}">Destinasi</a>

            @if(Auth::check() && Auth::user()->level == 'admin')
                <a class="nav-link" href="{{ route('users') }}">Users</a>
                <form method="POST" action="{{ route('notifikasi.baca') }}" class="d-inline ms-2">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary btn-sm">
                        Tandai semua dibaca
                        <span class="badge bg-danger">{{ Auth::user()->unreadNotifications()->count() }}</span>
                    </button>
                </form>
            @endif

            @auth
                @if(auth()->user()->avatar)
                    <img src="{{ auth()->user()->avatar }}" class="rounded-circle ms-2" width="32" height="32"
                         alt="avatar" referrerpolicy="no-referrer">
                @endif
                <span class="navbar-text ms-2">
                    {{ auth()->user()->name }}
                    <span class="badge bg-secondary">{{ auth()->user()->level }}</span>
                </span>
                <form method="POST" action="{{ url('/logout') }}" class="d-inline ms-2">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
                </form>
            @else
                <a href="{{ url('/login') }}" class="btn btn-primary btn-sm ms-2">Login</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container py-3">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <header><h1>Sistem Informasi Pariwisata</h1></header>
    <main>
        @yield('content')
    </main>
</div>
</body>
</html>