<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Sistem Informasi Pariwisata</title>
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
            <div class="col-md-5 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        <div class="text-center mb-4">
                            <h3 class="brand-title mb-1">Pariwisata Indonesia</h3>
                            <p class="text-muted small mb-0">Silakan masuk ke akun Anda</p>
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

                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        
                        <form method="POST" action="{{ url('/login') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" class="form-control"
                                       placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" id="password" name="password" class="form-control"
                                       placeholder="Password" required>
                            </div>

                            <div class="form-check mb-4">
                                <input type="checkbox" name="remember" id="remember" class="form-check-input">
                                <label for="remember" class="form-check-label">Ingat saya</label>
                            </div>

                            <button type="submit" class="btn btn-wisata w-100">Masuk</button>
                        </form>

                        <div class="text-center text-muted small my-3">atau</div>
                        <a href="{{ route('google.redirect') }}"
                                class="btn btn-outline-dark w-100 d-flex align-items-center justify-content-center gap-2">
                                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" width="20" alt="Google">
                                    Login dengan Google
                        </a>

                        <p class="mt-4 mb-0 text-center text-muted small">
                            Belum punya akun?
                            <a href="{{ url('/register') }}" class="link-wisata">Daftar sekarang</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>