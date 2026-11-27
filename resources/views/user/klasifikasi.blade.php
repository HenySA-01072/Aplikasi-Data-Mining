@extends('layouts.bk')

@section('title', 'BK — Informasi Hasil Klasifikasi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/klasifikasi.css') }}">
@endpush

@section('content')

{{-- ── PAGE HEADER ── --}}
<div class="mb-5">
    <div class="flex items-center gap-2 mb-1">
        <i data-lucide="sparkles" style="width:18px;height:18px;color:#9d1550;"></i>
        <h1 class="text-lg font-bold" style="color:#4a0020;">Informasi Hasil Klasifikasi</h1>
    </div>
    <p class="text-sm" style="color:#9d1550;">Naive Bayes — hasil klasifikasi lulusan siswa</p>
</div>

{{-- ── METRIC CARDS ── --}}
<div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-5">

    <div class="metric-card">
        <div class="mc-label">
            <i data-lucide="users" style="width:12px;height:12px;"></i> Total siswa
        </div>
        <div class="mc-val" style="color:#4a0020;" id="m-total">{{ $metrics['total'] }}</div>
        <div class="mc-sub">data diproses</div>
    </div>

    <div class="metric-card">
        <div class="mc-label">
            <i data-lucide="briefcase" style="width:12px;height:12px;"></i> Bekerja
        </div>
        <div class="mc-val" style="color:#15803d;" id="m-bekerja">{{ $metrics['bekerja'] }}</div>
        <div class="mc-sub" id="m-bekerja-pct" style="color:#15803d;">{{ $metrics['pct_bekerja'] }}% dari total</div>
    </div>

    <div class="metric-card">
        <div class="mc-label">
            <i data-lucide="graduation-cap" style="width:12px;height:12px;"></i> Melanjutkan studi
        </div>
        <div class="mc-val" style="color:#1d4ed8;" id="m-studi">{{ $metrics['studi'] }}</div>
        <div class="mc-sub" id="m-studi-pct" style="color:#1d4ed8;">{{ $metrics['pct_studi'] }}% dari total</div>
    </div>

    <div class="metric-card">
        <div class="mc-label">
            <i data-lucide="user-x" style="width:12px;height:12px;"></i> Menganggur
        </div>
        <div class="mc-val" style="color:#a16207;" id="m-menganggur">{{ $metrics['menganggur'] }}</div>
        <div class="mc-sub" id="m-menganggur-pct" style="color:#a16207;">{{ $metrics['pct_menganggur'] }}% dari total</div>
    </div>

    <div class="metric-card">
        <div class="mc-label">
            <i data-lucide="database" style="width:12px;height:12px;"></i> Data training
        </div>
        <div class="mc-val" style="color:#7c3aed;" id="m-training">{{ $metrics['training'] }}</div>
        <div class="mc-sub">sampel latih</div>
    </div>

</div>

{{-- ── CHART ── --}}
<div class="bk-card mb-5">
    <div class="p-4 bk-divider flex items-center gap-2">
        <i data-lucide="bar-chart-2" style="width:15px;height:15px;color:#9d1550;"></i>
        <span class="text-sm font-semibold" style="color:#4a0020;">Distribusi per kelas</span>
    </div>

    <div class="chart-scroll-wrap p-4">
        <div class="flex gap-6 items-end" id="chart-area" style="min-height:120px;">
            @foreach ($chartData as $col)
            <div class="flex flex-col items-center gap-2" style="min-width:72px;">
                <div class="flex gap-1.5 items-end">
                    <div class="flex flex-col items-center gap-1">
                        <span class="text-[10px] font-semibold" style="color:#4a0020;">{{ $col['bekerja'] }}</span>
                        <div class="chart-bar chart-bar--bekerja" data-height="{{ $col['height_bekerja'] }}"></div>
                        <span class="text-[9px]" style="color:#c4a0b4;">BK</span>
                    </div>
                    <div class="flex flex-col items-center gap-1">
                        <span class="text-[10px] font-semibold" style="color:#4a0020;">{{ $col['studi'] }}</span>
                        <div class="chart-bar chart-bar--studi" data-height="{{ $col['height_studi'] }}"></div>
                        <span class="text-[9px]" style="color:#c4a0b4;">MS</span>
                    </div>
                    <div class="flex flex-col items-center gap-1">
                        <span class="text-[10px] font-semibold" style="color:#4a0020;">{{ $col['menganggur'] }}</span>
                        <div class="chart-bar chart-bar--menganggur" data-height="{{ $col['height_nganggur'] }}"></div>
                        <span class="text-[9px]" style="color:#c4a0b4;">MG</span>
                    </div>
                </div>
                <span class="text-[10px] font-medium text-center" style="color:#9d1550;">{{ $col['label'] }}</span>
            </div>
            @endforeach
        </div>

        <div class="flex gap-4 mt-3 flex-wrap">
            <div class="flex items-center gap-1.5 text-xs" style="color:#4a0020;">
                <div style="width:10px;height:10px;background:#15803d;border-radius:2px;"></div> Bekerja
            </div>
            <div class="flex items-center gap-1.5 text-xs" style="color:#4a0020;">
                <div style="width:10px;height:10px;background:#3b82f6;border-radius:2px;"></div> Melanjutkan Studi
            </div>
            <div class="flex items-center gap-1.5 text-xs" style="color:#4a0020;">
                <div style="width:10px;height:10px;background:#eab308;border-radius:2px;"></div> Menganggur
            </div>
        </div>
    </div>
</div>

{{-- ── TABLE CARD ── --}}
<div class="bk-card">

    <div class="p-4 bk-divider flex items-center gap-2">
        <i data-lucide="table-2" style="width:15px;height:15px;color:#9d1550;"></i>
        <span class="text-sm font-semibold" style="color:#4a0020;">Data hasil klasifikasi</span>
    </div>

    {{-- Pilih Sesi + Badge --}}
    <div class="flex items-end gap-3 flex-wrap p-4 bk-divider">
        <div class="flex flex-col" style="flex:1;min-width:210px;">
            <div class="filter-label">
                <i data-lucide="history" style="width:12px;height:12px;"></i> Pilih sesi perhitungan
            </div>
            <select id="sel-sesi" class="filter-input" onchange="onSesiChange()">
                @foreach ($sesiFormatted as $s)
                    <option value="{{ $s['id'] }}"
                            data-oleh="{{ $s['dijalankan_oleh'] }}"
                            {{ $s['selected'] ? 'selected' : '' }}>
                        {{ $s['label'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <span class="sesi-badge">
            Training: <span id="badge-training">{{ $metrics['training'] }}</span>
        </span>
        <span class="sesi-badge">
            Testing: <span id="badge-testing">{{ $metrics['total'] }}</span>
        </span>

        {{-- FIX: pakai 'hidden' (Tailwind) bukan 'd-none' (Bootstrap) --}}
        <span class="sesi-badge {{ ($metrics['akurasi'] ?? null) === null ? 'hidden' : '' }}"
              id="badge-akurasi-wrap">
            Akurasi:&nbsp;<span id="badge-akurasi" style="color:#9d1550;font-weight:700;">
                {{ isset($metrics['akurasi']) && $metrics['akurasi'] !== null
                    ? number_format($metrics['akurasi'], 2) . '%'
                    : '-' }}
            </span>
        </span>
    </div>

    {{-- Info sesi --}}
    <div id="sesi-info-bar" class="flex items-center gap-2 px-4 py-2"
         style="background:rgba(157,21,80,0.04);border-bottom:1px solid #fce7f3;">
        <i data-lucide="user-check" style="width:13px;height:13px;color:#9d1550;flex-shrink:0;"></i>
        <span style="font-size:12px;color:#5a1530;">
            Dijalankan oleh:
            <strong id="info-oleh">
                {{ ($sesiFormatted->firstWhere('selected', true))['dijalankan_oleh'] ?? '-' }}
            </strong>
        </span>
    </div>

    {{-- Filter --}}
    <div class="flex items-end gap-3 flex-wrap p-4 bk-divider">
        <div class="flex flex-col" style="flex:1;min-width:150px;">
            <div class="filter-label">
                <i data-lucide="search" style="width:12px;height:12px;"></i> Cari siswa
            </div>
            <input type="text" id="inp-search" placeholder="Nama atau NISN…"
                   oninput="debounceSearch()" class="filter-input" />
        </div>
        <div class="flex flex-col" style="min-width:120px;">
            <div class="filter-label">
                <i data-lucide="school" style="width:12px;height:12px;"></i> Filter kelas
            </div>
            <select id="sel-kelas" onchange="fetchData(1)" class="filter-input">
                <option value="">Semua kelas</option>
                @foreach ($kelasList as $kelas)
                    <option value="{{ $kelas }}">{{ $kelas }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex flex-col" style="min-width:155px;">
            <div class="filter-label">
                <i data-lucide="tag" style="width:12px;height:12px;"></i> Filter hasil
            </div>
            {{-- FIX: value dropdown disesuaikan dengan nama di DB ("Melanjutkan Study") --}}
            <select id="sel-hasil" onchange="fetchData(1)" class="filter-input">
                <option value="">Semua hasil</option>
                <option value="Bekerja">Bekerja</option>
                <option value="Melanjutkan Study">Melanjutkan Studi</option>
                <option value="Menganggur">Menganggur</option>
            </select>
        </div>
    </div>

    {{-- Download Bar --}}
    <div class="dl-bar" id="dl-bar">
        <i data-lucide="filter" style="width:15px;height:15px;color:#9d1550;flex-shrink:0;"></i>
        <div class="text-xs flex-1" style="color:#9d1550;" id="dl-bar-info">Mengunduh <strong>semua data</strong> pada sesi ini</div>
        <button class="dl-btn" onclick="doDownload()">
            <i data-lucide="file-spreadsheet" style="width:14px;height:14px;"></i> Unduh Excel
        </button>
    </div>

    {{-- Table --}}
    <div style="overflow-x:auto;">
        <table class="info-table">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th style="width:115px;">NISN</th>
                    <th>Nama siswa</th>
                    <th style="width:115px;">Kelas</th>
                    <th style="width:155px;">Hasil klasifikasi</th>
                </tr>
            </thead>
            <tbody id="tabel-body">
                <tr>
                    <td colspan="5" style="text-align:center;padding:2.5rem;color:#c4a0b4;">Memuat data…</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="flex items-center justify-between p-4" style="border-top:1px solid #fce7f3;">
        <span id="pag-info" style="font-size:11px;color:#c4a0b4;">-</span>
        <div class="flex gap-1">
            <button class="page-btn" id="btn-prev" onclick="changePage(-1)">
                <i data-lucide="chevron-left" style="width:12px;height:12px;display:inline-block;vertical-align:middle;"></i>
            </button>
            <span id="pag-nums" class="flex gap-1"></span>
            <button class="page-btn" id="btn-next" onclick="changePage(1)">
                <i data-lucide="chevron-right" style="width:12px;height:12px;display:inline-block;vertical-align:middle;"></i>
            </button>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    window.BASE_URL    = '{{ route("bk.klasifikasi.data") }}';
    window.METRICS_URL = '{{ route("bk.klasifikasi.metrics") }}';
    window.CSRF        = document.querySelector('meta[name="csrf-token"]').content;

    window.onSesiInfoLoaded = function(sesiInfo) {
        if (!sesiInfo) return;
        const el = document.getElementById('info-oleh');
        if (el) el.textContent = sesiInfo.dijalankan_oleh ?? '-';
    };

    document.addEventListener('DOMContentLoaded', function () {
        const sel = document.getElementById('sel-sesi');
        if (!sel) return;
        sel.addEventListener('change', function () {
            const opt  = sel.options[sel.selectedIndex];
            const oleh = opt ? opt.getAttribute('data-oleh') : '-';
            const el   = document.getElementById('info-oleh');
            if (el) el.textContent = oleh || '-';
        });
    });
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="{{ asset('js/klasifikasi.js') }}"></script>
@endpush