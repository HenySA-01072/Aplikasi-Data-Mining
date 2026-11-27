<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DataTraining;
use App\Models\DataTesting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

// DataTrainingVersi DIHAPUS — tidak perlu lagi

class DatasetController extends Controller
{
    /**
     * Upload dan simpan data training ke database.
     */
    public function uploadTraining(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,xls|max:10240',
        ]);

        $file = $request->file('file');
        $ext  = strtolower($file->getClientOriginalExtension());

        try {
            $rows = $ext === 'csv'
                ? $this->parseCsv($file->getRealPath())
                : $this->parseXlsx($file->getRealPath());

            if (empty($rows)) {
                return response()->json(['success' => false, 'message' => 'File kosong atau tidak bisa dibaca.'], 422);
            }

            $requiredHeaders = [
                'usia', 'pendidikan_orang_tua', 'pekerjaan_orang_tua',
                'penghasilan_orang_tua', 'kip', 'lama_pkl', 'tempat_pkl',
                'kualifikasi', 'nilai_akademik', 'sertifikat',
                'ekstrakurikuler', 'status_aktivitas',
            ];

            $headers = array_map('strtolower', array_map('trim', array_keys($rows[0])));
            $missing = array_diff($requiredHeaders, $headers);

            if (!empty($missing)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kolom tidak lengkap: ' . implode(', ', $missing),
                ], 422);
            }

            DB::beginTransaction();

            $inserts  = [];
            $now      = now();
            $userId   = Auth::id(); // ← simpan siapa yang upload

            foreach ($rows as $row) {
                $row = array_combine(
                    array_map(fn($k) => strtolower(trim($k)), array_keys($row)),
                    array_values($row)
                );

                $inserts[] = [
                    'user_id'               => $userId, // ← BARU
                    'usia'                  => $row['usia'] ?? null,
                    'pendidikan_orang_tua'  => $row['pendidikan_orang_tua'] ?? null,
                    'pekerjaan_orang_tua'   => $row['pekerjaan_orang_tua'] ?? null,
                    'penghasilan_orang_tua' => $row['penghasilan_orang_tua'] ?? null,
                    'kip'                   => $row['kip'] ?? null,
                    'lama_pkl'              => $row['lama_pkl'] ?? null,
                    'tempat_pkl'            => $row['tempat_pkl'] ?? null,
                    'kualifikasi'           => $row['kualifikasi'] ?? null,
                    'nilai_akademik'        => $row['nilai_akademik'] ?? null,
                    'sertifikat'            => $row['sertifikat'] ?? null,
                    'ekstrakurikuler'       => $row['ekstrakurikuler'] ?? null,
                    'status_aktivitas'      => $row['status_aktivitas'] ?? null,
                    'created_at'            => $now,
                    'updated_at'            => $now,
                ];
            }

            foreach (array_chunk($inserts, 500) as $chunk) {
                DataTraining::insert($chunk);
            }

            DB::commit();

            $totalSemuaData = DataTraining::count();

            $preview = DataTraining::where('user_id', $userId)
                ->latest('id')->limit(5)->get()
                ->map(fn($row) => collect($row)->except(['id', 'user_id', 'created_at', 'updated_at'])->toArray());

            return response()->json([
                'success'        => true,
                'message'        => count($inserts) . ' data berhasil ditambahkan.',
                'uploaded_by'    => Auth::user()->username, // ← BARU: info siapa yang upload
                'total_rows'     => count($inserts),
                'total_all_rows' => $totalSemuaData,
                'preview'        => $preview,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses file: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Upload dan simpan data testing ke database.
     */
    public function uploadTesting(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,xls|max:10240',
        ]);

        $file = $request->file('file');
        $ext  = strtolower($file->getClientOriginalExtension());

        try {
            $rows = $ext === 'csv'
                ? $this->parseCsv($file->getRealPath())
                : $this->parseXlsx($file->getRealPath());

            if (empty($rows)) {
                return response()->json(['success' => false, 'message' => 'File kosong atau tidak bisa dibaca.'], 422);
            }

            // Normalize semua key row
            $rows = array_map(function ($row) {
                $normalized = [];
                foreach ($row as $k => $v) {
                    $key = strtolower(trim((string) $k));
                    $key = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $key);
                    $normalized[$key] = is_string($v) ? trim($v) : $v;
                }
                return $normalized;
            }, $rows);

            $requiredHeaders = [
                'nama_sw', 'nisn', 'kelas',
                'usia', 'pendidikan_orang_tua', 'pekerjaan_orang_tua',
                'penghasilan_orang_tua', 'kip', 'lama_pkl', 'tempat_pkl',
                'kualifikasi', 'nilai_akademik', 'sertifikat', 'ekstrakurikuler',
            ];

            $headers = array_keys($rows[0]);
            $missing = array_diff($requiredHeaders, $headers);

            if (!empty($missing)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kolom tidak lengkap: ' . implode(', ', $missing),
                ], 422);
            }

            $adaStatusAktivitas = in_array('status_aktivitas', $headers);

            DB::beginTransaction();

            $inserts = [];
            $now     = now();
            $userId  = Auth::id(); // ← simpan siapa yang upload

            foreach ($rows as $row) {
                $statusAsli = null;
                if ($adaStatusAktivitas) {
                    $val        = $row['status_aktivitas'] ?? null;
                    $statusAsli = ($val !== null && $val !== '') ? $val : null;
                }

                $inserts[] = [
                    'user_id'               => $userId, // ← BARU
                    'nama_sw'               => $row['nama_sw'] ?? null,
                    'nisn'                  => $row['nisn'] ?? null,
                    'kelas'                 => $row['kelas'] ?? null,
                    'usia'                  => $row['usia'] ?? null,
                    'pendidikan_orang_tua'  => $row['pendidikan_orang_tua'] ?? null,
                    'pekerjaan_orang_tua'   => $row['pekerjaan_orang_tua'] ?? null,
                    'penghasilan_orang_tua' => $row['penghasilan_orang_tua'] ?? null,
                    'kip'                   => $row['kip'] ?? null,
                    'lama_pkl'              => $row['lama_pkl'] ?? null,
                    'tempat_pkl'            => $row['tempat_pkl'] ?? null,
                    'kualifikasi'           => $row['kualifikasi'] ?? null,
                    'nilai_akademik'        => $row['nilai_akademik'] ?? null,
                    'sertifikat'            => $row['sertifikat'] ?? null,
                    'ekstrakurikuler'       => $row['ekstrakurikuler'] ?? null,
                    'status_aktivitas_asli' => $statusAsli,
                    'created_at'            => $now,
                    'updated_at'            => $now,
                ];
            }

            foreach (array_chunk($inserts, 500) as $chunk) {
                DataTesting::insert($chunk);
            }

            DB::commit();

            $totalSemuaData = DataTesting::whereNull('sesi_id')->count();

            $preview = DataTesting::whereNull('sesi_id')->latest('id')->limit(5)->get()
                ->map(fn($row) => collect($row)->except(['id', 'user_id', 'created_at', 'updated_at'])->toArray());

            return response()->json([
                'success'              => true,
                'message'              => count($inserts) . ' data testing berhasil ditambahkan.',
                'uploaded_by'          => Auth::user()->username, // ← BARU
                'total_rows'           => count($inserts),
                'total_all_rows'       => $totalSemuaData,
                'ada_status_aktivitas' => $adaStatusAktivitas,
                'preview'              => $preview,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses file: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Preview data training dari DB.
     */
    public function previewTraining()
    {
        // Ambil data training terbaru (dikelompokkan per user, ambil upload terbaru)
        $rows = DataTraining::with('user')
            ->latest('id')
            ->get()
            ->map(function ($row) {
                return collect($row)->except(['id', 'user_id', 'created_at', 'updated_at'])->toArray();
            });

        $headers = $rows->count() ? array_keys($rows->first()) : [];

        // Info upload terbaru
        $uploadTerbaru = DataTraining::with('user')->latest('id')->first();

        return response()->json([
            'count'           => $rows->count(),
            'headers'         => $headers,
            'preview'         => $rows->take(5)->values(),
            'all_data'        => $rows->values(),
            'uploaded_by'     => $uploadTerbaru?->user?->username ?? '-',   // ← BARU
            'uploaded_at'     => $uploadTerbaru?->created_at?->format('d M Y H:i') ?? '-', // ← BARU
        ]);
    }

    /**
     * Cek & preview data testing dari DB.
     */
    public function checkTesting()
    {
        $rows = DataTesting::whereNull('sesi_id')->get()->map(function ($row) {
            return collect($row)->except(['id', 'user_id', 'created_at', 'updated_at'])->toArray();
        });

        $headers = $rows->count() ? array_keys($rows->first()) : [];

        $adaStatusAktivitas = DataTesting::whereNull('sesi_id')
            ->whereNotNull('status_aktivitas_asli')
            ->where('status_aktivitas_asli', '!=', '')
            ->exists();

        if (!$adaStatusAktivitas) {
            $sesiTerbaru = \App\Models\SesiPerhitungan::latest()->first();
            if ($sesiTerbaru) {
                $adaStatusAktivitas = DataTesting::where('sesi_id', $sesiTerbaru->id)
                    ->whereNotNull('status_aktivitas_asli')
                    ->where('status_aktivitas_asli', '!=', '')
                    ->exists();
            }
        }

        // Info siapa yang upload data testing terbaru
        $uploadTerbaru = DataTesting::whereNull('sesi_id')->with('user')->latest('id')->first();

        return response()->json([
            'count'                => $rows->count(),
            'headers'              => $headers,
            'preview'              => $rows->take(5)->values(),
            'all_data'             => $rows->values(),
            'ada_status_aktivitas' => $adaStatusAktivitas,
            'uploaded_by'          => $uploadTerbaru?->user?->username ?? '-',   // ← BARU
            'uploaded_at'          => $uploadTerbaru?->created_at?->format('d M Y H:i') ?? '-', // ← BARU
        ]);
    }

    /**
     * Reset data training.
     */
    public function resetTraining()
    {
        DataTraining::truncate();
        return response()->json(['success' => true]);
    }

    /**
     * Reset data testing.
     */
    public function resetTesting()
    {
        DataTesting::truncate();
        return response()->json(['success' => true]);
    }

    // ── Helpers ──────────────────────────────────────────────────────────────────

    private function parseCsv(string $path): array
    {
        $rows    = [];
        $headers = [];

        if (($handle = fopen($path, 'r')) === false) {
            throw new \Exception('File CSV tidak bisa dibuka.');
        }

        while (($line = fgetcsv($handle, 0, ',')) !== false) {
            if (empty($headers)) {
                $headers = $line;
                continue;
            }
            if (count($line) === count($headers)) {
                $rows[] = array_combine($headers, $line);
            }
        }

        fclose($handle);
        return $rows;
    }

    private function parseXlsx(string $path): array
    {
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path);
        $sheet       = $spreadsheet->getActiveSheet();
        $data        = $sheet->toArray(null, true, true, false);

        if (empty($data)) return [];

        $headers = array_shift($data);
        $rows    = [];

        foreach ($data as $row) {
            if (empty(array_filter($row, fn($v) => $v !== null && $v !== ''))) continue;
            $rows[] = array_combine($headers, $row);
        }

        return $rows;
    }
}
