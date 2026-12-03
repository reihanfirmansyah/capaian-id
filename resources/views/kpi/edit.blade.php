<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Penilaian - Capaian.id</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="app-container">
        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="sidebar-icon" style="color: white; font-size: 24px;"><i class="bi bi-fingerprint"></i></div>
            <a href="/capaian/kpi" class="sidebar-icon active"><i class="bi bi-grid-fill"></i></a>
        </div>

        <div class="main-content">
            <div class="mb-4">
                <a href="{{ route('kpi.index') }}" style="color: var(--text-muted); text-decoration: none;"><i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar</a>
                <h3 class="mt-3 fw-bold">Edit Penilaian</h3>
            </div>

            @if (count($errors) > 0)
                <div class="alert alert-danger bg-transparent" style="border: 1px solid #F87171; color: #F87171;">
                    <ul class="mb-0">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                </div>
            @endif

            <div class="crm-panel" style="max-width: 700px;">
                <form action="{{ route('kpi.update', $kpi->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf 
                    @method('PUT')
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Karyawan</label>
                            <input type="text" name="nama_karyawan" class="form-control" value="{{ old('nama_karyawan', $kpi->nama_karyawan) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Divisi</label>
                            <select name="divisi" class="form-select">
                                <option value="">-- Pilih Divisi --</option>
                                <option value="Store manager" {{ old('divisi', $kpi->divisi) == 'Store manager' ? 'selected' : '' }}>Store manager</option>
                                <option value="Frontliner" {{ old('divisi', $kpi->divisi) == 'Frontliner' ? 'selected' : '' }}>Frontliner</option>
                                <option value="Produksi" {{ old('divisi', $kpi->divisi) == 'Produksi' ? 'selected' : '' }}>Produksi</option>
                                <option value="Driver" {{ old('divisi', $kpi->divisi) == 'Driver' ? 'selected' : '' }}>Driver</option>
                                <option value="Sales dan Marketing" {{ old('divisi', $kpi->divisi) == 'Sales dan Marketing' ? 'selected' : '' }}>Sales dan Marketing</option>
                                <option value="Supervisor" {{ old('divisi', $kpi->divisi) == 'Supervisor' ? 'selected' : '' }}>Supervisor</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Evaluasi</label>
                            <input type="text" name="tanggal_evaluasi" class="form-control date" autocomplete="off" value="{{ old('tanggal_evaluasi', $kpi->tanggal_evaluasi ? $kpi->tanggal_evaluasi->format('Y/m/d') : '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Skor KPI</label>
                            <input type="text" name="skor_kpi" class="form-control" value="{{ old('skor_kpi', $kpi->skor_kpi) }}">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Keterangan (Opsional)</label>
                        <textarea name="keterangan" rows="3" class="form-control">{{ old('keterangan', $kpi->keterangan) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="foto_bukti" class="form-label">Ganti Foto Bukti (Opsional)</label>
                        
                        @if($kpi->foto_bukti)
                            <div class="mb-2">
                                <span class="d-block" style="color: #cbd5e1; font-size: 0.85rem; margin-bottom: 5px;">Foto saat ini:</span>
                                <img src="{{ asset('storage/' . $kpi->foto_bukti) }}" alt="Foto Bukti" class="img-thumbnail" style="max-height: 150px; background-color: #1e293b; border-color: #334155;">
                            </div>
                        @endif

                        <input type="file" name="foto_bukti" class="form-control mt-2" id="foto_bukti" accept="image/*">
                        <div class="form-text" style="color: #64748b;">*Kosongkan jika tidak ingin mengganti foto. Format: JPG, PNG (Maks 2MB)</div>
                    </div>

                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Update Data</button>
                    <a href="{{ route('kpi.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script>$(document).ready(function(){ $('.date').datepicker({ format: 'yyyy/mm/dd', autoclose: true }); });</script>
</body>
</html>