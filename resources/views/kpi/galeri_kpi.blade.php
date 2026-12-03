<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Galeri KPI: {{ $kpi->nama_karyawan }} - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('dist/css/lightbox.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('kpi.list') }}">{{ config('app.name') }}</a>
            <a href="{{ route('kpi.list') }}" class="btn btn-sm btn-light">&larr; Kembali ke Daftar KPI</a>
        </div>
    </nav>

    <section id="album" class="py-2">
        <div class="container">
            @if (session('pesan'))
                <div class="alert alert-success">{{ session('pesan') }}</div>
            @endif

            <div class="text-center mb-4">
                <h2 class="fw-bold">KPI Karyawan: {{ $kpi->nama_karyawan }}</h2>
                <p class="text-muted mb-1">
                    Divisi: <strong>{{ $kpi->divisi }}</strong> &bull;
                    Skor: <strong>{{ $kpi->skor_kpi }}</strong> &bull;
                    Slug SEO: <code>{{ $kpi->kpi_seo }}</code>
                </p>
                <hr>
            </div>

            {{-- Form Tambah Foto Galeri --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white fw-semibold">Tambah Foto ke Galeri KPI</div>
                <div class="card-body">
                    <form action="{{ route('galeri.kpi.store', $kpi->id) }}" method="POST" enctype="multipart/form-data" class="row g-3">
                        @csrf
                        <div class="col-md-4">
                            <input type="text" name="nama_galeri" class="form-control" placeholder="Judul foto (mis. Bukti Shift Pagi)" required>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="keterangan" class="form-control" placeholder="Keterangan singkat (opsional)">
                        </div>
                        <div class="col-md-3">
                            <input type="file" name="foto" class="form-control" accept="image/*" required>
                        </div>
                        <div class="col-md-1 d-grid">
                            <button type="submit" class="btn btn-primary">Upload</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Daftar Galeri Foto dengan Lightbox2 --}}
            <div class="row g-4 text-center">
                @forelse ($galeris as $data)
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm border-0 p-2">
                            <a href="{{ asset('storage/' . $data->foto) }}"
                               data-lightbox="galeri-kpi"
                               data-title="{{ $data->nama_galeri }} - {{ $data->keterangan }}">
                                <img src="{{ asset('storage/' . $data->foto) }}"
                                     class="img-fluid rounded"
                                     style="width: 100%; height: 180px; object-fit: cover;"
                                     alt="{{ $data->nama_galeri }}">
                            </a>
                            <div class="card-body pb-1">
                                <h5 class="card-title mb-1">{{ $data->nama_galeri }}</h5>
                                @if ($data->keterangan)
                                    <p class="text-muted small mb-0">{{ $data->keterangan }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-secondary">Belum ada foto galeri untuk KPI ini. Silakan upload lewat form di atas.</div>
                    </div>
                @endforelse
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $galeris->links() }}
            </div>
        </div>
    </section>

    <script src="{{ asset('dist/js/lightbox-plus-jquery.min.js') }}"></script>
</body>
</html>