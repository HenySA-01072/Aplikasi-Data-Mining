<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SesiPerhitungan;
use App\Models\HasilKlasifikasi;
use App\Models\DataTesting;

class InformasiHasilController extends Controller
{
    public function index()
    {
        $sesiList = SesiPerhitungan::with('user')
            ->withCount('hasilKlasifikasi')
            ->orderByDesc('created_at')
            ->get();

        $sesiTerpilih = $sesiList->first();

        $kelasList = DataTesting::whereNotNull('sesi_id')
            ->select('kelas')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        return view('admin.informasi_hasil', compact('sesiList', 'sesiTerpilih', 'kelasList'));
    }

    public function getData(Request $request)
    {
        $sesiId  = $request->input('sesi_id');
        $search  = $request->input('search');
        $kelas   = $request->input('kelas');
        $hasil   = $request->input('hasil');
        $perPage = 15;

        $sesi = SesiPerhitungan::with('user')->find($sesiId);

        // LEFT JOIN ke data_testings agar data tetap muncul
        // meski data_testings sudah di-reset/dihapus
        $query = HasilKlasifikasi::leftJoin('data_testings', 'hasil_klasifikasi.data_testing_id', '=', 'data_testings.id')
            ->where('hasil_klasifikasi.sesi_id', $sesiId)
            ->select(
                'hasil_klasifikasi.id',
                'hasil_klasifikasi.nama_hasil',
                'hasil_klasifikasi.data_testing_id',
                'data_testings.nisn',
                'data_testings.nama_sw',
                'data_testings.kelas'
            );

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('data_testings.nisn', 'like', "%$search%")
                  ->orWhere('data_testings.nama_sw', 'like', "%$search%");
            });
        }

        if ($kelas) {
            $query->where('data_testings.kelas', $kelas);
        }

        if ($hasil) {
            $query->where('hasil_klasifikasi.nama_hasil', $hasil);
        }

        $data = $query->paginate($perPage);

        $rows = $data->map(function ($item, $index) use ($data) {
            return [
                'no'         => ($data->currentPage() - 1) * $data->perPage() + $index + 1,
                'nisn'       => $item->nisn    ?? '-',
                'nama_sw'    => $item->nama_sw ?? '-',
                'kelas'      => $item->kelas   ?? '-',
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
            'sesi_info'    => $sesi ? [
                'dijalankan_oleh' => $sesi->user->username ?? '-',
                'tanggal'         => $sesi->created_at->format('d M Y, H:i'),
                'jumlah_training' => $sesi->jumlah_training,
                'jumlah_testing'  => $sesi->jumlah_testing,
            ] : null,
        ]);
    }
}