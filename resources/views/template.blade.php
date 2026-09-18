<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Sistem Informasi Pariwisata')</title>
    @stack('styles')
</head>
<body>
    <header>
        <h1>Sistem Informasi Pariwisata</h1>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>