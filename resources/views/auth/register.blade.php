<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Capaian.id</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #0f172a;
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
            <h3 class="fw-bold mt-2">Daftar Akun Baru</h3>
            <p class="text-muted" style="color: #94a3b8 !important;">Sistem Penilaian KPI Roti Wonosari</p>
        </div>

        <!-- Menampilkan pesan error jika ada data yang salah/kurang -->
        @if ($errors->any())
            <div class="alert alert-danger" style="background: transparent; border: 1px solid #F87171; color: #F87171; padding: 10px;">
                <ul class="mb-0" style="padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Register Fortify -->
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label" style="color: #cbd5e1;">Nama Lengkap</label>
                <div class="input-group">
                    <span class="input-group-text" style="background-color: #334155; border: 1px solid #334155; color: #cbd5e1;"><i class="bi bi-person"></i></span>
                    <input type="text" name="name" class="form-control" id="name" required autofocus placeholder="Masukkan nama...">
                </div>
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label" style="color: #cbd5e1;">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text" style="background-color: #334155; border: 1px solid #334155; color: #cbd5e1;"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control" id="email" required placeholder="Masukkan email...">
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label" style="color: #cbd5e1;">Password</label>
                <div class="input-group">
                    <span class="input-group-text" style="background-color: #334155; border: 1px solid #334155; color: #cbd5e1;"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" id="password" required placeholder="Buat password (min. 8 karakter)...">
                </div>
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label" style="color: #cbd5e1;">Konfirmasi Password</label>
                <div class="input-group">
                    <span class="input-group-text" style="background-color: #334155; border: 1px solid #334155; color: #cbd5e1;"><i class="bi bi-lock-fill"></i></span>
                    <!-- NAME wajib password_confirmation agar dikenali Laravel -->
                    <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" required placeholder="Ulangi password...">
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3">Daftar Sekarang</button>
            
            <div class="text-center">
                <span style="color: #cbd5e1;">Sudah punya akun? </span>
                <a href="{{ route('login') }}" style="color: #3b82f6; text-decoration: none;">Login di sini</a>
            </div>
        </form>
    </div>

</body>
</html>