<?php

namespace App\Http\Controllers\Bk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SesiPerhitungan;
use App\Models\HasilKlasifikasi;
use App\Models\DataTesting;

class KlasifikasiController extends Controller
{
    public function index()
    {
        // Sertakan relasi user untuk tampilkan "Sesi dijalankan oleh siapa"
        $sesiList = SesiPerhitungan::with('user')
            ->orderByDesc('created_at')
            ->get();

        $sesiTerpilih = $sesiList->first();

        $kelasList = DataTesting::whereNotNull('kelas')
            ->select('kelas')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        $metrics   = $this->buildMetrics($sesiTerpilih);
        $chartData = $this->buildChartData($sesiTerpilih, $kelasList);

        // Format sesi untuk dropdown — tambahkan info username
        $sesiFormatted = $sesiList->map(function ($s) use ($sesiTerpilih) {
            return [
                'id'              => $s->id,
                'label'           => 'Sesi #' . $s->id . ' — ' . $s->created_at->format('d M Y, H:i'),
                'dijalankan_oleh' => $s->user->username ?? '-',
                'selected'        => $sesiTerpilih && $s->id === $sesiTerpilih->id,
            ];
        });

        return view('user.klasifikasi', compact(
            'sesiFormatted', 'sesiTerpilih', 'kelasList', 'metrics', 'chartData'
        ));
    }

    /**
     * Endpoint AJAX — dipanggil saat filter/pagination berubah di blade.
     */
    public function getData(Request $request)
    {
        $sesiId  = $request->input('sesi_id');
        $search  = $request->input('search');
        $kelas   = $request->input('kelas');
        $hasil   = $request->input('hasil');
        $perPage = $request->input('per_page', 8);

        $query = HasilKlasifikasi::with('dataTesting')
            ->where('sesi_id', $sesiId);

        $query->whereHas('dataTesting', function ($q) use ($search, $kelas) {
            if ($search) {
                $q->where(function ($q2) use ($search) {
                    $q2->where('nisn', 'like', "%$search%")
                       ->orWhere('nama_sw', 'like', "%$search%");
                });
            }
            if ($kelas) {
                $q->where('kelas', $kelas);
            }
        });

        if ($hasil) {
            $query->where('nama_hasil', $hasil);
        }

        $data = $query->paginate($perPage);

        $rows = $data->map(function ($item, $index) use ($data) {
            return [
                'no'         => ($data->currentPage() - 1) * $data->perPage() + $index + 1,
                'nisn'       => $item->dataTesting->nisn    ?? '-',
                'nama_sw'    => $item->dataTesting->nama_sw ?? '-',
                'kelas'      => $item->dataTesting->kelas   ?? '-',
                'nama_hasil' => $item->nama_hasil,
            ];
        });

        return response()->json([
            'success'      => true,
            'data'         => $rows,
            'current_page' => $data->currentPage(),
            'last_page'    => $data->lastPage(),
            'total'        => $data->total(),
            'from'         => $data->firstItem(),
            'to'           => $data->lastItem(),
        ]);
    }

    /**
     * Endpoint AJAX — ambil metrics + info sesi saat sesi diganti.
     * FIX: sekarang mengembalikan akurasi agar badge-akurasi di JS bisa diupdate.
     */
    public function getMetrics(Request $request)
    {
        $sesi    = SesiPerhitungan::with('user')->find($request->input('sesi_id'));
        $metrics = $this->buildMetrics($sesi);

        return response()->json([
            'success' => true,
            'metrics' => $metrics,
            'sesi_info' => $sesi ? [
                'dijalankan_oleh' => $sesi->user->username ?? '-',
                'tanggal'         => $sesi->created_at->format('d M Y, H:i'),
            ] : null,
        ]);
    }

    // ──────────────────────────────────────────────
    // PRIVATE HELPERS
    // ──────────────────────────────────────────────

    private function buildMetrics(?SesiPerhitungan $sesi): array
    {
        if (! $sesi) {
            return [
                'total'          => 0,
                'bekerja'        => 0,
                'studi'          => 0,
                'menganggur'     => 0,
                'pct_bekerja'    => 0,
                'pct_studi'      => 0,
                'pct_menganggur' => 0,
                'training'       => 0,
                'akurasi'        => null,
            ];
        }

        $hasil = HasilKlasifikasi::where('sesi_id', $sesi->id)
            ->selectRaw('nama_hasil, COUNT(*) as jumlah')
            ->groupBy('nama_hasil')
            ->pluck('jumlah', 'nama_hasil');

        $total = $hasil->sum();

        // FIX: gunakan nama yang konsisten — cek kedua varian "Study" dan "Studi"
        // agar tidak 0 meski nama di DB berbeda
        $bekerja    = $hasil->get('Bekerja', 0);
        $studi      = $hasil->get('Melanjutkan Study', 0) + $hasil->get('Melanjutkan Studi', 0);
        $menganggur = $hasil->get('Menganggur', 0);

        return [
            'total'          => $total,
            'bekerja'        => $bekerja,
            'studi'          => $studi,
            'menganggur'     => $menganggur,
            'pct_bekerja'    => $total > 0 ? round($bekerja    / $total * 100, 1) : 0,
            'pct_studi'      => $total > 0 ? round($studi      / $total * 100, 1) : 0,
            'pct_menganggur' => $total > 0 ? round($menganggur / $total * 100, 1) : 0,
            'training'       => $sesi->jumlah_training ?? 0,
            'akurasi'        => $sesi->akurasi,  // ambil dari kolom DB
        ];
    }

    private function buildChartData(?SesiPerhitungan $sesi, $kelasList): array
    {
        if (! $sesi) {
            return [];
        }

        $semuaHasil = HasilKlasifikasi::with('dataTesting')
            ->where('sesi_id', $sesi->id)
            ->get();

        $chartData   = [];
        $chartData[] = $this->chartColumn('Semua kelas', $semuaHasil);

        foreach ($kelasList as $kelas) {
            $filtered    = $semuaHasil->filter(
                fn($h) => ($h->dataTesting->kelas ?? '') === $kelas
            );
            $chartData[] = $this->chartColumn($kelas, $filtered);
        }

        return $chartData;
    }

    private function chartColumn(string $label, $rows): array
    {
        $b = $rows->where('nama_hasil', 'Bekerja')->count();
        // FIX: hitung kedua varian nama "Melanjutkan"
        $s = $rows->whereIn('nama_hasil', ['Melanjutkan Study', 'Melanjutkan Studi'])->count();
        $n = $rows->where('nama_hasil', 'Menganggur')->count();
        $max = max($b, $s, $n, 1);

        return [
            'label'           => $label,
            'bekerja'         => $b,
            'studi'           => $s,
            'menganggur'      => $n,
            'height_bekerja'  => (int) round($b / $max * 80),
            'height_studi'    => (int) round($s / $max * 80),
            'height_nganggur' => (int) round($n / $max * 80),
        ];
    }
}