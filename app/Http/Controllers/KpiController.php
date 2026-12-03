<?php

namespace App\Http\Controllers;

use App\Jobs\SendKpiMailJob;
use App\Models\Kpi;
use App\Models\KpiGaleri;
use App\Models\User;
use App\Notifications\NewKpiNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KpiController extends Controller
{
    // Tampilkan daftar KPI (urut terbaru, 5 data per halaman)
    public function index()
    {
        $kpis = Kpi::orderBy('id', 'desc')->paginate(5);

        return view('kpi.index', compact('kpis'));
    }

    // Tampilkan form tambah data
    public function create()
    {
        return view('kpi.create');
    }

    // Simpan data baru, generate kpi_seo, upload foto, lalu kirim email & notifikasi
    public function store(Request $request)
    {
        $request->validate([
            'nama_karyawan'    => 'required|string',
            'divisi'           => 'required|string',
            'tanggal_evaluasi' => 'required|date',
            'skor_kpi'         => 'required|numeric',
            'foto_bukti'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'nama_karyawan.required'    => 'Nama Karyawan wajib diisi!',
            'divisi.required'           => 'Divisi wajib diisi!',
            'tanggal_evaluasi.required' => 'Tanggal Evaluasi wajib diisi!',
            'skor_kpi.required'         => 'Skor KPI wajib diisi!',
            'skor_kpi.numeric'          => 'Skor KPI harus berupa angka!',
            'foto_bukti.image'          => 'File harus berupa gambar!',
            'foto_bukti.mimes'          => 'Format gambar harus JPEG, PNG, atau JPG!',
            'foto_bukti.max'            => 'Ukuran gambar maksimal 2MB!',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto_bukti')) {
            $path = $request->file('foto_bukti')->store('foto_kpi', 'public');
            $data['foto_bukti'] = $path;
        }

        $kpi = Kpi::create($data);

        // Generate slug SEO unik berdasarkan nama karyawan + ID
        $kpi->update([
            'kpi_seo' => Str::slug($kpi->nama_karyawan . '-' . $kpi->id),
        ]);

        $penerima = User::where('level', 'user')->first() ?? $request->user();
        SendKpiMailJob::dispatch($kpi, $penerima)->delay(now()->addSeconds(10));

        $admin = User::where('level', 'admin')->first();
        if ($admin) {
            $admin->notify(new NewKpiNotification($kpi));
        }

        return redirect('/capaian/kpi')
            ->with('pesan', 'Data Penilaian KPI Berhasil Disimpan & Email Terkirim!');
    }

    public function show(string $id)
    {
        $kpi = Kpi::findOrFail($id);

        return view('kpi.show', compact('kpi'));
    }

    public function edit(string $id)
    {
        $kpi = Kpi::findOrFail($id);

        return view('kpi.edit', compact('kpi'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_karyawan'    => 'required|string',
            'divisi'           => 'required|string',
            'tanggal_evaluasi' => 'required|date',
            'skor_kpi'         => 'required|numeric',
            'foto_bukti'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'nama_karyawan.required'    => 'Nama Karyawan wajib diisi!',
            'divisi.required'           => 'Divisi wajib diisi!',
            'tanggal_evaluasi.required' => 'Tanggal Evaluasi wajib diisi!',
            'skor_kpi.required'         => 'Skor KPI wajib diisi!',
            'skor_kpi.numeric'          => 'Skor KPI harus berupa angka!',
            'foto_bukti.image'          => 'File harus berupa gambar!',
            'foto_bukti.mimes'          => 'Format gambar harus JPEG, PNG, atau JPG!',
            'foto_bukti.max'            => 'Ukuran gambar maksimal 2MB!',
        ]);

        $kpi  = Kpi::findOrFail($id);
        $data = $request->all();
        $data['kpi_seo'] = Str::slug($request->nama_karyawan . '-' . $kpi->id);

        if ($request->hasFile('foto_bukti')) {
            if ($kpi->foto_bukti && Storage::disk('public')->exists($kpi->foto_bukti)) {
                Storage::disk('public')->delete($kpi->foto_bukti);
            }

            $path = $request->file('foto_bukti')->store('foto_kpi', 'public');
            $data['foto_bukti'] = $path;
        }

        $kpi->update($data);

        return redirect('/capaian/kpi')
            ->with('pesan', 'Data Penilaian KPI Berhasil Diubah!');
    }

    public function destroy(string $id)
    {
        $kpi = Kpi::findOrFail($id);

        if ($kpi->foto_bukti && Storage::disk('public')->exists($kpi->foto_bukti)) {
            Storage::disk('public')->delete($kpi->foto_bukti);
        }

        $kpi->delete();

        return redirect('/capaian/kpi')
            ->with('pesan', 'Data Penilaian KPI Berhasil Dihapus!');
    }

    public function search(Request $request)
    {
        $batas = 5;
        $cari  = $request->kata;

        $kpis = Kpi::where('nama_karyawan', 'like', '%' . $cari . '%')
            ->orWhere('divisi', 'like', '%' . $cari . '%')
            ->paginate($batas);

        return view('kpi.search', compact('kpis', 'cari'));
    }

    public function deleteFoto(string $id)
    {
        $kpi = Kpi::findOrFail($id);

        if ($kpi->foto_bukti && Storage::disk('public')->exists($kpi->foto_bukti)) {
            Storage::disk('public')->delete($kpi->foto_bukti);
            $kpi->update(['foto_bukti' => null]);
        }

        return redirect()->back()
            ->with('pesan', 'Foto bukti berhasil dihapus!');
    }

    // === BAB X: SEO & GALERI LIGHTBOX ===

    // Tugas No. 2: Halaman daftar KPI (foto + nama)
    public function listKpi()
    {
        $kpis = Kpi::orderBy('id', 'desc')->paginate(6);

        return view('kpi.list_kpi', compact('kpis'));
    }

    // Tugas No. 3c: Halaman detail galeri KPI berbasis slug SEO
    public function galKpi(string $title)
    {
        $kpi     = Kpi::where('kpi_seo', $title)->firstOrFail();
        $galeris = $kpi->photos()->orderBy('id', 'desc')->paginate(6);

        return view('kpi.galeri_kpi', compact('kpi', 'galeris'));
    }

    // Helper upload foto ke galeri KPI
    public function storeGaleri(Request $request, string $id)
    {
        $request->validate([
            'nama_galeri' => 'required|string|max:255',
            'keterangan'  => 'nullable|string|max:255',
            'foto'        => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = $request->file('foto')->store('galeri_kpi', 'public');

        KpiGaleri::create([
            'kpi_id'      => $id,
            'nama_galeri' => $request->nama_galeri,
            'keterangan'  => $request->keterangan,
            'foto'        => $path,
        ]);

        return redirect()->back()->with('pesan', 'Foto galeri berhasil ditambahkan!');
    }
}