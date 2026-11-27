<?php

namespace App\Http\Controllers;

use App\Models\DataTraining;
use App\Models\DataTesting;
use App\Models\SesiPerhitungan;
use App\Models\HasilKlasifikasi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTraining = DataTraining::count();
        $totalTesting  = DataTesting::count();
        $totalSesi     = SesiPerhitungan::count();
        $sesiTerakhir  = SesiPerhitungan::with('user')->latest()->first();

        // Riwayat 5 sesi terbaru beserta info admin yang menjalankan
        $riwayatSesi = SesiPerhitungan::with(['hasilKlasifikasi', 'user'])
            ->latest()->take(5)->get();

        // FIX: gunakan whereIn agar menghitung kedua varian nama "Melanjutkan"
        $totalBekerja     = HasilKlasifikasi::where('nama_hasil', 'Bekerja')->count();
        $totalMelanjutkan = HasilKlasifikasi::whereIn('nama_hasil', ['Melanjutkan Study', 'Melanjutkan Studi'])->count();
        $totalMenganggur  = HasilKlasifikasi::where('nama_hasil', 'Menganggur')->count();

        // Info upload data training terbaru (siapa dan kapan)
        $trainingTerbaru = DataTraining::with('user')->latest('id')->first();

        // Info upload data testing terbaru (siapa dan kapan)
        $testingTerbaru = DataTesting::with('user')->latest('id')->first();

        // FIX: akurasi tertinggi dari semua sesi — dikirim ke view dan ditampilkan di card
        $akurasiTertinggi = SesiPerhitungan::whereNotNull('akurasi')->max('akurasi');

        return view('admin.dashboard', compact(
            'totalTraining', 'totalTesting', 'totalSesi',
            'sesiTerakhir', 'riwayatSesi',
            'totalBekerja', 'totalMelanjutkan', 'totalMenganggur',
            'trainingTerbaru', 'testingTerbaru',
            'akurasiTertinggi'
        ));
    }
}