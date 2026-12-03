<!DOCTYPE html>
<html>
<head>
    <title>Penilaian KPI Baru</title>
</head>
<body>
    <h2>Halo {{ $user->name }},</h2>
    <p>Data penilaian KPI baru telah tercatat pada sistem <b>Capaian.id</b> dengan rincian berikut:</p>
    <ul>
        <li><b>Nama Karyawan:</b> {{ $kpi->nama_karyawan }}</li>
        <li><b>Divisi:</b> {{ $kpi->divisi }}</li>
        <li><b>Tanggal Evaluasi:</b> {{ $kpi->tanggal_evaluasi }}</li>
        <li><b>Skor KPI:</b> {{ $kpi->skor_kpi }}</li>
        <li><b>Keterangan:</b> {{ $kpi->keterangan ?? '-' }}</li>
    </ul>
    <br>
    <p>Salam,</p>
    <p><b>Tim {{ config('app.name') }}</b></p>
</body>
</html>