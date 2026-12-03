<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar KPI - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">{{ config('app.name') }}</a>
            <div class="d-flex gap-2">
                <a href="{{ url('/capaian/kpi') }}" class="btn btn-sm btn-outline-light">Tabel KPI</a>
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light">Dashboard</a>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        <h2 class="mb-4 fw-bold">Daftar Penilaian KPI Karyawan</h2>

        <div class="row g-4">
            @forelse ($kpis as $kpi)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0">
                        @if ($kpi->foto_bukti)
                            <img src="{{ asset('storage/' . $kpi->foto_bukti) }}"
                                 class="card-img-top"
                                 style="height: 200px; object-fit: cover;"
                                 alt="{{ $kpi->nama_karyawan }}">
                        @else
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                                 style="height: 200px;">
                                Belum ada foto bukti
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-1">{{ $kpi->nama_karyawan }}</h5>
                            <p class="text-muted small mb-3">
                                Divisi: {{ $kpi->divisi }} &bull; Skor: <strong>{{ $kpi->skor_kpi }}</strong>
                            </p>
                            <a href="{{ route('galeri.kpi', $kpi->kpi_seo) }}"
                               class="btn btn-primary btn-sm mt-auto">
                                Lihat Detail &amp; Galeri
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">Belum ada data KPI.</div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $kpis->links() }}
        </div>
    </main>
</body>
</html>