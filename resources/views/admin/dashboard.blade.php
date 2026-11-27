@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data dan hasil prediksi Naive Bayes.')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')

<div class="layer">

    {{-- ── PAGE HEADER ── --}}
    <div class="mb-5">
        <h2 class="text-base font-semibold" style="color:#4a0020">Selamat datang kembali 👋</h2>
        <p class="text-xs mt-0.5" style="color:rgba(74,0,32,0.45)">Berikut ringkasan sistem Naive Bayes kamu hari ini.</p>
    </div>

    {{-- ── STAT CARDS ── --}}
    {{-- FIX: grid-cols-4 → grid-cols-5 untuk menampung card Akurasi Tertinggi --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 mb-5">

        <div class="scard">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs text-white/35 uppercase tracking-wider">Data Training</span>
                <div class="w-7 h-7 rounded-lg flex items-center justify-center bg-pink-500/15">
                    <i data-lucide="database" class="w-3.5 h-3.5 text-pink-400"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-white">{{ $totalTraining ?? 0 }}</div>
            <div class="text-xs text-white/25 mt-1">baris data tersimpan</div>
            @if($trainingTerbaru?->user)
            <div class="mt-2 pt-2 border-t border-pink-900/20">
                <div class="flex items-center gap-1">
                    <i data-lucide="user" class="w-3 h-3 text-pink-400/60"></i>
                    <span class="text-xs text-white/40">Upload oleh</span>
                    <span class="text-xs font-semibold text-pink-300/80">{{ $trainingTerbaru->user->username }}</span>
                </div>
                <div class="text-xs text-white/25 mt-0.5">{{ $trainingTerbaru->created_at->format('d M Y, H:i') }}</div>
            </div>
            @endif
        </div>

        <div class="scard">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs text-white/35 uppercase tracking-wider">Data Testing</span>
                <div class="w-7 h-7 rounded-lg flex items-center justify-center bg-purple-500/15">
                    <i data-lucide="flask-conical" class="w-3.5 h-3.5 text-purple-400"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-white">{{ $totalTesting ?? 0 }}</div>
            <div class="text-xs text-white/25 mt-1">baris data tersimpan</div>
            @if($testingTerbaru?->user)
            <div class="mt-2 pt-2 border-t border-purple-900/20">
                <div class="flex items-center gap-1">
                    <i data-lucide="user" class="w-3 h-3 text-purple-400/60"></i>
                    <span class="text-xs text-white/40">Upload oleh</span>
                    <span class="text-xs font-semibold text-purple-300/80">{{ $testingTerbaru->user->username }}</span>
                </div>
                <div class="text-xs text-white/25 mt-0.5">{{ $testingTerbaru->created_at->format('d M Y, H:i') }}</div>
            </div>
            @endif
        </div>

        <div class="scard">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs text-white/35 uppercase tracking-wider">Total Sesi</span>
                <div class="w-7 h-7 rounded-lg flex items-center justify-center bg-emerald-500/15">
                    <i data-lucide="layers" class="w-3.5 h-3.5 text-emerald-400"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-white">{{ $totalSesi ?? 0 }}</div>
            <div class="text-xs text-white/25 mt-1">proses perhitungan</div>
        </div>

        <div class="scard">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs text-white/35 uppercase tracking-wider">Sesi Terakhir</span>
                <div class="w-7 h-7 rounded-lg flex items-center justify-center bg-amber-500/15">
                    <i data-lucide="clock" class="w-3.5 h-3.5 text-amber-400"></i>
                </div>
            </div>
            <div class="text-lg font-bold text-white">
                {{ $sesiTerakhir ? $sesiTerakhir->created_at->format('d M Y') : '-' }}
            </div>
            <div class="text-xs text-white/25 mt-1">
                {{ $sesiTerakhir ? $sesiTerakhir->created_at->format('H:i') . ' WIB' : 'belum ada sesi' }}
            </div>
        </div>

        {{-- FIX: Card Akurasi Tertinggi — sebelumnya tidak ditampilkan padahal $akurasiTertinggi sudah dikirim controller --}}
        <div class="scard">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs text-white/35 uppercase tracking-wider">Akurasi Tertinggi</span>
                <div class="w-7 h-7 rounded-lg flex items-center justify-center bg-yellow-500/15">
                    <i data-lucide="target" class="w-3.5 h-3.5 text-yellow-400"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-white">
                {{ $akurasiTertinggi !== null ? number_format($akurasiTertinggi, 2) . '%' : '-' }}
            </div>
            <div class="text-xs text-white/25 mt-1">dari semua sesi</div>
            @if($akurasiTertinggi !== null)
            <div class="mt-2 pt-2 border-t border-yellow-900/20">
                <div class="flex items-center gap-1">
                    <i data-lucide="trending-up" class="w-3 h-3 text-yellow-400/60"></i>
                    <span class="text-xs text-white/40">Sesi terbaik</span>
                </div>
            </div>
            @endif
        </div>

    </div>

    {{-- ── BARIS BAWAH ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        {{-- Distribusi Hasil Prediksi --}}
        <div class="inner-card">
            <div class="text-sm font-semibold text-white mb-1">Distribusi hasil prediksi</div>
            <div class="text-xs text-white/35 mb-5">Total seluruh sesi</div>

            @php
                $prediksi = [
                    'Bekerja'           => $totalBekerja ?? 0,
                    'Melanjutkan Study' => $totalMelanjutkan ?? 0,
                    'Menganggur'        => $totalMenganggur ?? 0,
                ];
                $totalPrediksi = array_sum($prediksi);
                $warna = [
                    'Bekerja'           => ['dot' => 'dot-bekerja',     'bar' => 'bar-bekerja',     'val' => 'text-emerald-400'],
                    'Melanjutkan Study' => ['dot' => 'dot-melanjutkan', 'bar' => 'bar-melanjutkan', 'val' => 'text-pink-400'],
                    'Menganggur'        => ['dot' => 'dot-menganggur',  'bar' => 'bar-menganggur',  'val' => 'text-red-400'],
                ];
            @endphp

            @if($totalPrediksi > 0)
                <div class="space-y-4">
                    @foreach($prediksi as $label => $jumlah)
                        @php
                            $pct = $totalPrediksi > 0 ? round(($jumlah / $totalPrediksi) * 100, 1) : 0;
                            $w   = $warna[$label];
                        @endphp
                        <div>
                            <div class="flex justify-between items-center mb-1.5">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full {{ $w['dot'] }}"></span>
                                    <span class="text-xs text-white/65">{{ $label }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold {{ $w['val'] }}">{{ $jumlah }}</span>
                                    <span class="text-xs text-white/25">{{ $pct }}%</span>
                                </div>
                            </div>
                            <div class="bar-track">
                                <div class="bar-fill {{ $w['bar'] }}" data-pct="{{ $pct }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 pt-4 border-t border-pink-900/30 flex justify-between">
                    <span class="text-xs text-white/35">Total prediksi</span>
                    <span class="text-xs font-bold text-white">{{ $totalPrediksi }}</span>
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-10 text-center">
                    <i data-lucide="pie-chart" class="w-10 h-10 text-white/15 mb-2"></i>
                    <p class="text-xs text-white/25">Belum ada hasil prediksi</p>
                </div>
            @endif
        </div>

        {{-- Riwayat Sesi Terbaru --}}
        <div class="lg:col-span-2 inner-card">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <div class="text-sm font-semibold text-white">Riwayat sesi terbaru</div>
                    <div class="text-xs text-white/35">5 sesi perhitungan terakhir</div>
                </div>
                <a href="{{ route('admin.proses_naive_bayes') }}"
                   class="text-xs px-3 py-1.5 rounded-lg border text-pink-400/70 hover:text-pink-400 transition"
                   style="border-color:rgba(157,21,80,0.4);background:rgba(157,21,80,0.15)">
                    Proses baru →
                </a>
            </div>

            @if(isset($riwayatSesi) && $riwayatSesi->count() > 0)
                @foreach($riwayatSesi as $sesi)
                @php
                    $hasilSesi = [
                        'Bekerja'           => $sesi->hasilKlasifikasi->where('nama_hasil', 'Bekerja')->count(),
                        'Melanjutkan Study' => $sesi->hasilKlasifikasi->where('nama_hasil', 'Melanjutkan Study')->count(),
                        'Menganggur'        => $sesi->hasilKlasifikasi->where('nama_hasil', 'Menganggur')->count(),
                    ];
                    $pillClass = [
                        'Bekerja'           => 'pred-pill-bekerja',
                        'Melanjutkan Study' => 'pred-pill-melanjutkan',
                        'Menganggur'        => 'pred-pill-menganggur',
                    ];
                @endphp
                <div class="sesi-row">
                    <div class="flex items-center gap-3">
                        <div class="sesi-num">#{{ $sesi->id }}</div>
                        <div>
                            <div class="text-xs font-medium text-white">
                                {{ $sesi->created_at->format('d M Y, H:i') }}
                            </div>
                            <div class="text-xs text-white/35">
                                Training: {{ $sesi->jumlah_training }}
                                · Testing: {{ $sesi->jumlah_testing }}
                                {{-- FIX: akurasi per sesi sudah tampil di riwayat --}}
                                @if($sesi->akurasi !== null)
                                    · <span style="color:#fbbf24;font-weight:600;">
                                        <i data-lucide="target" style="width:10px;height:10px;display:inline;vertical-align:middle;"></i>
                                        {{ number_format($sesi->akurasi, 2) }}%
                                      </span>
                                @endif
                            </div>
                            @if($sesi->user)
                            <div class="flex items-center gap-1 mt-0.5">
                                <i data-lucide="user" class="w-2.5 h-2.5 text-pink-400/50"></i>
                                <span class="text-xs" style="color:rgba(244,114,182,0.6)">{{ $sesi->user->username }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="flex flex-wrap justify-end gap-1">
                        @foreach($hasilSesi as $label => $jml)
                            @if($jml > 0)
                            <span class="pred-pill {{ $pillClass[$label] }}">
                                {{ $jml }} {{ Str::words($label, 1, '') }}
                            </span>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endforeach
            @else
                <div class="flex flex-col items-center justify-center py-14 text-center">
                    <i data-lucide="inbox" class="w-10 h-10 text-white/15 mb-3"></i>
                    <p class="text-xs text-white/25 mb-3">Belum ada sesi perhitungan</p>
                    <a href="{{ route('admin.proses_naive_bayes') }}"
                       class="text-xs px-4 py-2 rounded-lg transition"
                       style="background:rgba(157,21,80,0.25);color:#f472b6">
                        Mulai proses →
                    </a>
                </div>
            @endif
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/dashboard.js') }}"></script>
@endpush