<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - Sistem Informasi Pariwisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #eef7f6; }
        .brand-title { color: #0f766e; font-weight: 700; }
        .btn-wisata { background: #0f766e; color: #fff; }
        .btn-wisata:hover { background: #115e59; color: #fff; }
        .link-wisata { color: #0f766e; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        <div class="text-center mb-4">
                            <h3 class="brand-title mb-1">Pariwisata Indonesia</h3>
                            <p class="text-muted small mb-0">Buat akun baru untuk mulai mengelola destinasi</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ url('/register') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" id="name" name="name" class="form-control"
                                       placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" class="form-control"
                                       placeholder="nama@email.com" value="{{ old('email') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" id="password" name="password" class="form-control"
                                       placeholder="Minimal 8 karakter" required>
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                       class="form-control" placeholder="Ulangi password Anda" required>
                            </div>

                            <button type="submit" class="btn btn-wisata w-100">Daftar Sekarang</button>
                        </form>

                        <p class="mt-4 mb-0 text-center text-muted small">
                            Sudah punya akun?
                            <a href="{{ url('/login') }}" class="link-wisata">Masuk di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>