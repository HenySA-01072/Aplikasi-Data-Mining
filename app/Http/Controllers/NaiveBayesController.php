<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\DataTraining;
use App\Models\DataTesting;
use App\Models\SesiPerhitungan;
use App\Models\ProbabilitasKelas;
use App\Models\ProbabilitasAtribut;
use App\Models\HasilKlasifikasi;

// DataTrainingVersi DIHAPUS — tidak digunakan lagi

class NaiveBayesController extends Controller
{
    public function index()
    {
        return view('admin.proses_naive_bayes');
    }

    public function proses(Request $request)
    {
        // versi_training_id tidak digunakan lagi — ambil semua data training
        try {
            // ── 1. Ambil data training ────────────────────────────────────
            $trainingRows = DataTraining::query()->get()->toArray();

            if (empty($trainingRows)) {
                return response()->json(['success' => false, 'message' => 'Data training kosong.'], 422);
            }

            // ── 2. Ambil data testing yang belum terikat sesi ─────────────
            $testingRows = DataTesting::whereNull('sesi_id')->get();

            if ($testingRows->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data testing kosong atau sudah disimpan di sesi sebelumnya. Silakan upload data testing baru.',
                ], 422);
            }

            // ── 3. Tentukan kolom fitur ───────────────────────────────────
            $skip     = ['id', 'user_id', 'created_at', 'updated_at', 'status_aktivitas'];
            $classCol = 'status_aktivitas';

            $featureCols = array_values(array_filter(
                array_keys($trainingRows[0]),
                fn($k) => !in_array($k, $skip)
            ));

            // ── 4. Hitung Prior P(C) ──────────────────────────────────────
            $classCounts = [];
            foreach ($trainingRows as $row) {
                $cls               = $row[$classCol];
                $classCounts[$cls] = ($classCounts[$cls] ?? 0) + 1;
            }
            $N       = count($trainingRows);
            $classes = array_keys($classCounts);
            $priors  = [];
            foreach ($classes as $cls) {
                $priors[$cls] = $classCounts[$cls] / $N;
            }

            // ── 5. Hitung Likelihood P(x|C) dengan Laplace Smoothing ──────
            $featureValues = [];
            $featureCounts = [];
            foreach ($featureCols as $feat) {
                $featureValues[$feat] = [];
                $featureCounts[$feat] = [];
                foreach ($classes as $cls) {
                    $featureCounts[$feat][$cls] = [];
                }
            }
            foreach ($trainingRows as $row) {
                $cls = $row[$classCol];
                foreach ($featureCols as $feat) {
                    $val = $row[$feat] ?? '';
                    if (!in_array($val, $featureValues[$feat])) {
                        $featureValues[$feat][] = $val;
                    }
                    $featureCounts[$feat][$cls][$val] = ($featureCounts[$feat][$cls][$val] ?? 0) + 1;
                }
            }

            $likelihoods = [];
            foreach ($featureCols as $feat) {
                $Vk = count($featureValues[$feat]);
                foreach ($classes as $cls) {
                    foreach ($featureValues[$feat] as $val) {
                        $cnt = $featureCounts[$feat][$cls][$val] ?? 0;
                        $likelihoods[$feat][$cls][$val] = ($cnt + 1) / ($classCounts[$cls] + $Vk);
                    }
                }
            }

            // ── 6. Klasifikasi data testing ───────────────────────────────
            $skipTesting   = ['id', 'sesi_id', 'user_id', 'created_at', 'updated_at', 'nama_sw', 'nisn', 'kelas'];
            $hasilResponse = [];

            foreach ($testingRows as $testRow) {
                $posteriors = [];
                foreach ($classes as $cls) {
                    $logP = log($priors[$cls]);
                    foreach ($featureCols as $feat) {
                        $val  = $testRow->$feat ?? '';
                        $Vk   = count($featureValues[$feat]);
                        $lk   = $likelihoods[$feat][$cls][$val]
                            ?? (1 / ($classCounts[$cls] + $Vk + 1));
                        $logP += log($lk);
                    }
                    $posteriors[$cls] = $logP;
                }
                $predicted = array_keys($posteriors, max($posteriors))[0];

                $hasilResponse[] = [
                    'data_testing_id' => $testRow->id,
                    'data'            => collect($testRow)->except($skipTesting)->toArray(),
                    'posteriors'      => $posteriors,
                    'predicted'       => $predicted,
                    'nama_sw'         => $testRow->nama_sw,
                    'nisn'            => $testRow->nisn,
                    'kelas'           => $testRow->kelas,
                ];
            }

            return response()->json([
                'success'              => true,
                'jumlah_training'      => $N,
                'jumlah_testing'       => $testingRows->count(),
                'classes'              => $classes,
                'priors'               => $priors,
                'classCounts'          => $classCounts,
                'featureCols'          => $featureCols,
                'featureValues'        => $featureValues,
                'likelihoods'          => $likelihoods,
                'featureCounts'        => $featureCounts,
                'results'              => $hasilResponse,
                'ada_status_aktivitas' => $testingRows->contains(
                    fn($r) => !is_null($r->status_aktivitas_asli)
                ),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function simpan(Request $request)
    {
        $results       = $request->input('results',       []);
        $N             = $request->input('N',             0);
        $classes       = $request->input('classes',       []);
        $priors        = $request->input('priors',        []);
        $classCounts   = $request->input('classCounts',   []);
        $featureCols   = $request->input('featureCols',   []);
        $featureValues = $request->input('featureValues', []);
        $likelihoods   = $request->input('likelihoods',   []);
        $featureCounts = $request->input('featureCounts', []);

        // versi_id tidak digunakan lagi
        // $versiId    = $request->input('versi_id'); ← DIHAPUS

        if (empty($results) || empty($classes)) {
            return response()->json(['success' => false, 'message' => 'Data hasil tidak ditemukan. Silakan proses ulang.'], 422);
        }

        try {
            DB::beginTransaction();

            $testingRows = DataTesting::whereNull('sesi_id')->get();

            if ($testingRows->isEmpty()) {
                return response()->json(['success' => false, 'message' => 'Data testing sudah pernah disimpan sebelumnya.'], 422);
            }

            // ── Buat sesi perhitungan (tanpa versi_training_id) ───────────
            $sesi = SesiPerhitungan::create([
                'user_id'         => Auth::id(),
                'jumlah_training' => $N,
                'jumlah_testing'  => $testingRows->count(),
                // versi_training_id DIHAPUS
            ]);

            // ── Ikat data testing ke sesi ini (pertahankan user_id) ───────
            DataTesting::whereNull('sesi_id')->update(['sesi_id' => $sesi->id]);

            // ── Simpan probabilitas kelas ─────────────────────────────────
            foreach ($classes as $cls) {
                ProbabilitasKelas::create([
                    'sesi_id'    => $sesi->id,
                    'nama_kelas' => $cls,
                    'jumlah'     => $classCounts[$cls] ?? 0,
                    'total_data' => $N,
                    'p_c'        => $priors[$cls] ?? 0,
                ]);
            }

            // ── Simpan probabilitas atribut ───────────────────────────────
            $atributInserts = [];
            $now            = now();
            foreach ($featureCols as $feat) {
                foreach ($classes as $cls) {
                    foreach ($featureValues[$feat] ?? [] as $val) {
                        $cnt = $featureCounts[$feat][$cls][$val] ?? 0;
                        $Vk  = count($featureValues[$feat]);
                        $prob = ($cnt + 1) / (($classCounts[$cls] ?? 1) + $Vk);
                        $atributInserts[] = [
                            'sesi_id'       => $sesi->id,
                            'nama_atribut'  => $feat . '|' . $cls,
                            'nilai_atribut' => $val,
                            'jumlah_kasus'  => $cnt,
                            'probabilitas'  => $prob,
                            'created_at'    => $now,
                            'updated_at'    => $now,
                        ];
                    }
                }
            }
            foreach (array_chunk($atributInserts, 500) as $chunk) {
                ProbabilitasAtribut::insert($chunk);
            }

            // ── Simpan hasil klasifikasi ──────────────────────────────────
            $hasilInserts = [];
            foreach ($results as $r) {
                $hasilInserts[] = [
                    'sesi_id'         => $sesi->id,
                    'data_testing_id' => $r['data_testing_id'],
                    'nama_hasil'      => $r['predicted'],
                    'nilai_posterior' => max($r['posteriors']),
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ];
            }
            foreach (array_chunk($hasilInserts, 500) as $chunk) {
                HasilKlasifikasi::insert($chunk);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'sesi_id' => $sesi->id,
                'message' => 'Hasil berhasil disimpan.',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function riwayatSesi()
    {
        $sesi = SesiPerhitungan::with('user')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn($s) => [
                'id'              => $s->id,
                'admin'           => $s->user->username ?? '-',
                'jumlah_training' => $s->jumlah_training,
                'jumlah_testing'  => $s->jumlah_testing,
                'tanggal'         => $s->created_at->format('d M Y H:i'),
            ]);

        return response()->json(['success' => true, 'data' => $sesi]);
    }

    public function detailSesi(int $id)
    {
        $sesi = SesiPerhitungan::with([
            'user',
            'probabilitasKelas',
            'probabilitasAtribut',
            'hasilKlasifikasi.dataTesting',
        ])->findOrFail($id);

        return response()->json(['success' => true, 'data' => $sesi]);
    }

    public function hitungAkurasi(Request $request)
    {
        $sesiId = $request->input('sesi_id');

        if (!$sesiId) {
            return response()->json(['success' => false, 'message' => 'sesi_id tidak ditemukan.'], 422);
        }

        try {
            $hasilList = HasilKlasifikasi::where('sesi_id', $sesiId)
                ->with('dataTesting')
                ->get();

            if ($hasilList->isEmpty()) {
                return response()->json(['success' => false, 'message' => 'Tidak ada hasil klasifikasi untuk sesi ini.'], 422);
            }

            $adaLabel = $hasilList->contains(
                fn($h) => !is_null($h->dataTesting?->status_aktivitas_asli)
            );

            if (!$adaLabel) {
                return response()->json(['success' => false, 'message' => 'Tidak ada data label asli. Upload testing dengan kolom status_aktivitas.'], 422);
            }

            $allClasses = collect($hasilList)
                ->flatMap(fn($h) => [$h->nama_hasil, $h->dataTesting?->status_aktivitas_asli])
                ->filter()
                ->unique()
                ->values()
                ->toArray();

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
                $namaSiswa = $h->dataTesting?->nama_sw ?? '-';
                $nisn      = $h->dataTesting?->nisn ?? '-';

                if (is_null($labelAsli)) continue;

                if (isset($matrix[$labelAsli][$prediksi])) {
                    $matrix[$labelAsli][$prediksi]++;
                }

                $cocok = ($labelAsli === $prediksi);
                if ($cocok) $benar++;

                $detail[] = [
                    'nama_sw'    => $namaSiswa,
                    'nisn'       => $nisn,
                    'kelas'      => $h->dataTesting?->kelas ?? '-',
                    'label_asli' => $labelAsli,
                    'prediksi'   => $prediksi,
                    'keterangan' => $cocok ? 'Benar' : 'Salah',
                ];
            }

            $total   = count($detail);
            $salah   = $total - $benar;
            $akurasi = $total > 0 ? round(($benar / $total) * 100, 2) : 0;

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
                    ? round(2 * $precision * $recall / ($precision + $recall), 4) : 0;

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
                    'recall'    => round($m['recall'] * 100, 2),
                    'f1'        => round($m['f1'] * 100, 2),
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

    public function simpanPrior(Request $request)
    {
        $request->validate(['prior' => 'required|array']);
        ProbabilitasKelas::truncate();
        foreach ($request->input('prior') as $item) {
            ProbabilitasKelas::create($item);
        }
        return response()->json(['success' => true, 'data' => ProbabilitasKelas::all()]);
    }

    public function getPrior()
    {
        return response()->json(['success' => true, 'data' => ProbabilitasKelas::all()]);
    }

}