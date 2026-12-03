<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Capaian.id</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #0f172a; /* Warna latar dark mode */
            color: #f8fafc;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background-color: #1e293b;
            border: 1px solid #334155;
            border-radius: 12px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        }
        .form-control {
            background-color: #0f172a;
            border: 1px solid #334155;
            color: #f8fafc;
            padding: 12px 15px;
        }
        .form-control:focus {
            background-color: #0f172a;
            color: #f8fafc;
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
        }
        .btn-primary {
            background-color: #3b82f6;
            border: none;
            padding: 12px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #2563eb;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="text-center mb-4">
            <i class="bi bi-fingerprint" style="font-size: 3rem; color: #3b82f6;"></i>
            <h3 class="fw-bold mt-2">Capaian.id</h3>
            <p class="text-muted" style="color: #94a3b8 !important;">Sistem Penilaian KPI Roti Wonosari</p>
        </div>

        <!-- Menampilkan pesan error jika login gagal -->
        @if ($errors->any())
            <div class="alert alert-danger" style="background: transparent; border: 1px solid #F87171; color: #F87171;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> Email atau Password salah!
            </div>
        @endif

        <!-- Form Login Fortify -->
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="mb-3">
                <label for="email" class="form-label" style="color: #cbd5e1;">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text" style="background-color: #334155; border: 1px solid #334155; color: #cbd5e1;"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control" id="email" required autofocus placeholder="Masukkan email...">
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label" style="color: #cbd5e1;">Password</label>
                <div class="input-group">
                    <span class="input-group-text" style="background-color: #334155; border: 1px solid #334155; color: #cbd5e1;"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" id="password" required placeholder="Masukkan password...">
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login ke Dasbor</button>
            <div class="text-center mt-4">
                <span style="color: #cbd5e1;">Belum punya akun? </span>
                <a href="{{ route('register') }}" style="color: #3b82f6; text-decoration: none;">Daftar di sini</a>
            </div>

            @if (session('error'))
            <div class="alert alert-danger mt-3">{{ session('error') }}</div>
            @endif

            <hr class="my-3">
            <a href="{{ route('google.redirect') }}"
                class="btn btn-outline-dark w-100 d-flex align-items-center justify-content-center gap-2 py-2">
                <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" width="20" alt="Google">
                Login dengan Google
            </a>
        </form>
    </div>

</body>
</html>