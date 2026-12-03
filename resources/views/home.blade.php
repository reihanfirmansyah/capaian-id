<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Capaian.id - Sistem Penilaian KPI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Background Layar Penuh dengan Overlay Gelap */
        .bg-hero {
            /* Gambar dummy*/
            background-image: linear-gradient(rgba(15, 23, 42, 0.85), rgba(15, 23, 42, 0.7)), url('https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1920&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar Transparan */
        .navbar-custom {
            padding: 20px 50px;
            background: transparent;
        }

        .navbar-brand-custom {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.5rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-links-center {
            display: flex;
            gap: 30px;
        }

        .nav-link-custom {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.3s;
        }

        .nav-link-custom:hover {
            color: #ffffff;
        }

        /* Tombol Pill (Melengkung Penuh) */
        .btn-pill {
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .btn-outline-light-pill {
            border: 1px solid rgba(255, 255, 255, 0.5);
            color: #ffffff;
            background: transparent;
            transition: all 0.3s;
        }

        .btn-outline-light-pill:hover {
            background: #ffffff;
            color: #0f172a;
        }

        .btn-accent {
            background-color: #3b82f6; /* Warna biru sesuai Dasbor KPI */
            color: #ffffff;
            border: none;
        }

        .btn-accent:hover {
            background-color: #2563eb;
            color: #ffffff;
        }

        /* Konten Utama di Tengah */
        .hero-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #ffffff;
            padding: 0 20px;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            max-width: 850px;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero-subtitle {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.8);
            max-width: 600px;
            margin-bottom: 40px;
        }

        /* Efek Kaca (Glassmorphism) untuk Kartu Bawah */
        .glass-container {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 60px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            width: 320px;
            text-align: left;
            color: white;
            transition: transform 0.3s;
        }

        .glass-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.1);
        }

        .glass-icon {
            background: rgba(255, 255, 255, 0.15);
            padding: 15px;
            border-radius: 12px;
            font-size: 1.5rem;
            color: #3b82f6;
        }
    </style>
</head>
<body>

    <div class="bg-hero">
        
        <!-- NAVBAR -->
        <div class="navbar-custom d-flex justify-content-between align-items-center">
            <!-- Logo -->
            <a href="/" class="navbar-brand-custom">
                <i class="bi bi-fingerprint text-primary"></i> Capaian.id
            </a>
            
            <!-- Tombol Aksi Kanan -->
            <div class="d-flex align-items-center gap-3">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-pill btn-outline-light-pill px-4">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-pill btn-accent px-4">Daftar Akun</a>
                @endguest

                @auth
                    <span class="text-white me-2 d-none d-md-inline">Halo, <strong>{{ auth()->user()->name }}</strong></span>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-pill btn-outline-light-pill px-4">Logout</button>
                    </form>
                @endauth
            </div>
        </div>

        <!-- HERO SECTION -->
        <div class="hero-content">
            <h1 class="hero-title">Evaluasi Kinerja Terpadu untuk Kemajuan Perusahaan.</h1>
            <p class="hero-subtitle">
                Temukan kemudahan memantau indikator kinerja utama karyawan Roti Wonosari secara real-time, akurat, dan terpusat dalam satu dasbor.
            </p>
            
            <a href="/capaian/kpi" class="btn btn-pill btn-accent btn-lg px-5 shadow-sm mt-2">
                Masuk Dasbor Penilaian <i class="bi bi-arrow-right ms-2"></i>
            </a>

        </div>

    </div>

</body>
</html>