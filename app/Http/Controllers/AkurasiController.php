<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HasilKlasifikasi;
use App\Models\SesiPerhitungan;

/**
 * AkurasiController
 *
 * Controller terpisah untuk semua endpoint yang berkaitan dengan
 * perhitungan dan penyimpanan akurasi Naive Bayes.
 *
 * Route yang perlu didaftarkan di routes/web.php:
 *
 *   use App\Http\Controllers\AkurasiController;
 *
 *   Route::middleware(['auth'])->prefix('naive-bayes')->name('naive-bayes.')->group(function () {
 *       // ... route lainnya ...
 *       Route::post('/hitung-akurasi',  [AkurasiController::class, 'hitungAkurasi'])->name('hitung-akurasi');
 *       Route::post('/simpan-akurasi',  [AkurasiController::class, 'simpanAkurasi'])->name('simpan-akurasi');
 *   });
 */
class AkurasiController extends Controller
{
    // =========================================================================
    // POST /naive-bayes/hitung-akurasi
    // Body JSON: { sesi_id: int }
    //
    // Menghitung akurasi, confusion matrix, precision, recall, F1-score
    // berdasarkan hasil klasifikasi yang sudah tersimpan di DB.
    // =========================================================================
    public function hitungAkurasi(Request $request)
    {
        $sesiId = $request->input('sesi_id');

        if (!$sesiId) {
            return response()->json([
                'success' => false,
                'message' => 'sesi_id tidak ditemukan.',
            ], 422);
        }

        try {
            $hasilList = HasilKlasifikasi::where('sesi_id', $sesiId)
                ->with('dataTesting')
                ->get();

            if ($hasilList->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada hasil klasifikasi untuk sesi ini.',
                ], 422);
            }

            // Pastikan ada label asli (status_aktivitas_asli) di data testing
            $adaLabel = $hasilList->contains(
                fn($h) => !is_null($h->dataTesting?->status_aktivitas_asli)
            );

            if (!$adaLabel) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada data label asli. Upload testing dengan kolom status_aktivitas.',
                ], 422);
            }

            // ── Kumpulkan semua kelas unik (prediksi + aktual) ────────────────
            $allClasses = collect($hasilList)
                ->flatMap(fn($h) => [
                    $h->nama_hasil,
                    $h->dataTesting?->status_aktivitas_asli,
                ])
                ->filter()
                ->unique()
                ->sort()          // sort agar urutan konsisten
                ->values()
                ->toArray();

            // ── Inisialisasi confusion matrix ─────────────────────────────────
            $matrix = [];
            foreach ($allClasses as $actual) {
                foreach ($allClasses as $pred) {
                    $matrix[$actual][$pred] = 0;
                }
            }

            $benar  = 0;
            $detail = [];

            foreach ($hasilList as $h) {
                $labelAsli = $h->dataTesting?->status_aktivitas_asli ?? null;
                $prediksi  = $h->nama_hasil;

                if (is_null($labelAsli)) continue;

                if (isset($matrix[$labelAsli][$prediksi])) {
                    $matrix[$labelAsli][$prediksi]++;
                }

                $cocok = ($labelAsli === $prediksi);
                if ($cocok) $benar++;

                $detail[] = [
                    'nama_sw'    => $h->dataTesting?->nama_sw ?? '-',
                    'nisn'       => $h->dataTesting?->nisn    ?? '-',
                    'kelas'      => $h->dataTesting?->kelas   ?? '-',
                    'label_asli' => $labelAsli,
                    'prediksi'   => $prediksi,
                    'keterangan' => $cocok ? 'Benar' : 'Salah',
                ];
            }

            $total   = count($detail);
            $salah   = $total - $benar;
            $akurasi = $total > 0 ? round(($benar / $total) * 100, 2) : 0;

            // ── Hitung Precision, Recall, F1-Score per kelas ──────────────────
            $metriks = [];
            foreach ($allClasses as $cls) {
                $tp = $matrix[$cls][$cls] ?? 0;
                $fp = 0;
                $fn = 0;
                foreach ($allClasses as $other) {
                    if ($other !== $cls) {
                        $fp += $matrix[$other][$cls] ?? 0;
                        $fn += $matrix[$cls][$other] ?? 0;
                    }
                }
                $precision = ($tp + $fp) > 0 ? round($tp / ($tp + $fp), 4) : 0;
                $recall    = ($tp + $fn) > 0 ? round($tp / ($tp + $fn), 4) : 0;
                $f1        = ($precision + $recall) > 0
                    ? round(2 * $precision * $recall / ($precision + $recall), 4)
                    : 0;

                $metriks[$cls] = compact('tp', 'fp', 'fn', 'precision', 'recall', 'f1');
            }

            return response()->json([
                'success'          => true,
                'akurasi'          => $akurasi,
                'benar'            => $benar,
                'salah'            => $salah,
                'total'            => $total,
                'classes'          => $allClasses,
                'confusion_matrix' => $matrix,
                'per_kelas'        => collect($metriks)->map(fn($m) => [
                    'tp'        => $m['tp'],
                    'fp'        => $m['fp'],
                    'fn'        => $m['fn'],
                    'precision' => round($m['precision'] * 100, 2),
                    'recall'    => round($m['recall']    * 100, 2),
                    'f1'        => round($m['f1']         * 100, 2),
                ]),
                'detail' => collect($detail)->map(fn($d) => [
                    'nama_sw'  => $d['nama_sw'],
                    'nisn'     => $d['nisn'],
                    'kelas'    => $d['kelas'],
                    'aktual'   => $d['label_asli'],
                    'prediksi' => $d['prediksi'],
                    'benar'    => $d['keterangan'] === 'Benar',
                ]),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghitung akurasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    // =========================================================================
    // POST /naive-bayes/simpan-akurasi
    // Body JSON: { sesi_id: int, akurasi: float }
    //
    // Menyimpan nilai akurasi ke kolom sesi_perhitungan.akurasi
    // agar muncul di dashboard.
    // =========================================================================
    public function simpanAkurasi(Request $request)
    {
        $request->validate([
            'sesi_id' => 'required|integer|exists:sesi_perhitungan,id',
            'akurasi' => 'required|numeric|min:0|max:100',
        ]);

        try {
            $sesi = SesiPerhitungan::findOrFail($request->input('sesi_id'));
            $sesi->update([
                'akurasi' => round($request->input('akurasi'), 2),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Akurasi berhasil disimpan.',
                'akurasi' => $sesi->akurasi,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan akurasi: ' . $e->getMessage(),
            ], 500);
        }
    }
}