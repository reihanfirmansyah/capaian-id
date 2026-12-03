<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Capaian.id - Hasil Pencarian</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="app-container">
        
        <!-- SIDEBAR -->
        <div class="sidebar d-flex flex-column justify-content-between align-items-center py-3">
            <div class="d-flex flex-column align-items-center gap-3">
                <div class="sidebar-icon" style="color: white; font-size: 24px;"><i class="bi bi-fingerprint"></i></div>
                <a href="/capaian/kpi" class="sidebar-icon active"><i class="bi bi-grid-fill"></i></a>
            </div>

            <!-- TOMBOL LOGOUT DI BAGIAN BAWAH SIDEBAR -->
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="sidebar-icon border-0 bg-transparent text-danger" title="Logout ({{ Auth::user()->name }} - {{ Auth::user()->level }})">
                    <i class="bi bi-box-arrow-right" style="font-size: 20px;"></i>
                </button>
            </form>
        </div>

        <!-- MAIN CONTENT -->
        <div class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="m-0 fw-bold">Hasil Pencarian</h3>
                <div class="d-flex gap-3">
                    <form action="{{ route('kpi.search') }}" method="GET" class="d-flex position-relative">
                        <i class="bi bi-search position-absolute" style="top: 13px; left: 15px; color: var(--text-muted);"></i>
                        <!-- Menampilkan kembali kata yang dicari di dalam kotak input -->
                        <input type="text" name="kata" class="form-control" value="{{ $cari }}" placeholder="Cari karyawan/divisi..." style="padding-left: 45px; width: 250px; background: transparent;">
                    </form>

                    <!-- PROTEKSI TOMBOL TAMBAH PENILAIAN (Hanya Admin) -->
                    @if(Auth::check() && Auth::user()->level == 'admin')
                        <a href="{{ route('kpi.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Tambah Penilaian</a>
                    @endif
                </div>
            </div>

            <!-- BLOK NOTIFIKASI PENCARIAN -->
            @if(count($kpis))
                <div class="alert alert-success bg-transparent mb-4" style="border: 1px solid #10b981; color: #10b981;">
                    <i class="bi bi-check-circle-fill me-2"></i>Ditemukan <strong>{{ count($kpis) }}</strong> data dengan kata kunci: <strong>"{{ $cari }}"</strong>
                </div>
            @else
                <div class="alert alert-warning bg-transparent mb-4" style="border: 1px solid #F59E0B; color: #F59E0B;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Data karyawan atau divisi <strong>"{{ $cari }}"</strong> tidak ditemukan.
                    <br>
                    <a href="/capaian/kpi" class="btn btn-sm mt-3" style="background: transparent; color: #F59E0B; border: 1px solid #F59E0B;">Kembali ke Daftar</a>
                </div>
            @endif

            <div class="crm-panel">
                <table class="table table-hover table-borderless m-0">
                    <thead>
                        <tr>
                            <th>Nama Karyawan</th>
                            <th>Kategori Divisi</th>
                            <th>Tanggal Evaluasi</th>
                            <th>Skor KPI</th>
                            <th>Keterangan</th>
                            <th class="text-center">Foto Bukti</th>
                            <!-- PROTEKSI HEADER KOLOM AKSI (Hanya Admin) -->
                            @if(Auth::check() && Auth::user()->level == 'admin')
                                <th class="text-end">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kpis as $kpi)
                            @php
                                $badge = 'badge-manager';
                                if($kpi->divisi == 'Frontliner') $badge = 'badge-frontliner';
                                elseif($kpi->divisi == 'Produksi') $badge = 'badge-produksi';
                                elseif($kpi->divisi == 'Driver') $badge = 'badge-driver';
                                elseif($kpi->divisi == 'Sales dan Marketing') $badge = 'badge-sales';
                                elseif($kpi->divisi == 'Supervisor') $badge = 'badge-spv';
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div style="width: 35px; height: 35px; border-radius: 50%; background: var(--border-color); display: flex; align-items: center; justify-content: center;"><i class="bi bi-person text-muted"></i></div>
                                        <strong style="font-weight: 600;">{{ $kpi->nama_karyawan }}</strong>
                                    </div>
                                </td>
                                <td><span class="badge-divisi {{ $badge }}">{{ $kpi->divisi }}</span></td>
                                <td style="color: var(--text-muted);">{{ $kpi->tanggal_evaluasi ? $kpi->tanggal_evaluasi->format('d/m/Y') : '-' }}</td>
                                <td class="fw-bold">{{ number_format($kpi->skor_kpi, 2, ',', '.') }}</td>
                                <td style="color: var(--text-muted); font-size: 13px; max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $kpi->keterangan ? $kpi->keterangan : '-' }}
                                </td>

                                <!-- KOLOM FOTO BUKTI -->
                                <td class="text-center">
                                    @if($kpi->foto_bukti)
                                        <div class="d-flex flex-column align-items-center gap-1">
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#modalFoto{{ $kpi->id }}">
                                                <img src="{{ asset('storage/' . $kpi->foto_bukti) }}" alt="Bukti" class="img-thumbnail" style="width: 45px; height: 45px; object-fit: cover; background-color: transparent; border-color: var(--border-color); cursor: pointer; padding: 2px;">
                                            </a>

                                            <!-- PROTEKSI TOMBOL HAPUS FOTO (Hanya Admin) -->
                                            @if(Auth::check() && Auth::user()->level == 'admin')
                                                <form action="{{ route('kpi.deleteFoto', $kpi->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="btn btn-link p-0 text-danger" style="font-size: 11px; text-decoration: none;" onclick="return confirm('Yakin ingin menghapus foto bukti ini?')">Hapus Foto</button>
                                                </form>
                                            @endif
                                        </div>

                                        <!-- Pop-up Modal Bootstrap -->
                                        <div class="modal fade" id="modalFoto{{ $kpi->id }}" tabindex="-1" aria-labelledby="modalFotoLabel{{ $kpi->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                                <div class="modal-content" style="background-color: var(--panel-bg); border: 1px solid var(--border-color);">
                                                    <div class="modal-header" style="border-bottom: 1px solid var(--border-color);">
                                                        <h5 class="modal-title text-white" id="modalFotoLabel{{ $kpi->id }}">
                                                            Bukti Penilaian - {{ $kpi->nama_karyawan }}
                                                        </h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body text-center p-3">
                                                        <img src="{{ asset('storage/' . $kpi->foto_bukti) }}" class="img-fluid rounded" style="max-height: 70vh; object-fit: contain;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span style="color: var(--text-muted); font-size: 12px; font-style: italic;">Tidak ada</span>
                                    @endif
                                </td>

                                <!-- PROTEKSI TOMBOL EDIT & HAPUS (Hanya Admin) -->
                                @if(Auth::check() && Auth::user()->level == 'admin')
                                    <td class="text-end">
                                        <a href="{{ route('kpi.edit', $kpi->id) }}" class="btn btn-sm" style="background: transparent; color: var(--text-muted); border: 1px solid var(--border-color);"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ route('kpi.destroy', $kpi->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm" style="background: transparent; color: #F87171; border: 1px solid var(--border-color);" onclick="return confirm('Hapus data penilaian ini?')"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ Auth::check() && Auth::user()->level == 'admin' ? 7 : 6 }}" class="text-center text-muted py-5">
                                    Belum ada data penilaian KPI.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                
                <!-- Pagination untuk hasil pencarian -->
                <div class="mt-4">{{ $kpis->appends(['kata' => $cari])->links('pagination::bootstrap-5') }}</div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>