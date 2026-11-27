@extends('layouts.app')

@section('title', 'Informasi Hasil')
@section('page-title', 'Informasi Hasil')
@section('page-subtitle', 'Data informasi hasil prediksi Naive Bayes per sesi perhitungan.')

@push('styles')
<style>
    /* ── WRAPPER PUTIH ── */
    .layer {
        background: #ffffff;
        border: 0.5px solid rgba(157, 21, 80, 0.15);
        border-radius: 14px;
        padding: 0;
        box-shadow: 0 4px 24px rgba(74, 0, 32, 0.07);
        overflow: hidden;
    }
    .inner-card {
        background: #ffffff;
        border-radius: 0;
        border: none;
        box-shadow: none;
        padding: 0;
    }

    /* ── DROPDOWN SESI ── */
    .sesi-dropdown-btn {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 14px;
        height: 40px;
        border-radius: 8px;
        border: 1.5px solid rgba(157, 21, 80, 0.4);
        background: #fdf0f5;
        color: #3b0018;
        font-size: 14px;
        cursor: pointer;
    }
    .sesi-dropdown-list {
        display: none;
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        background: #ffffff;
        border: 1px solid rgba(157, 21, 80, 0.25);
        border-radius: 10px;
        z-index: 99;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(74, 0, 32, 0.12);
    }
    .sesi-dropdown-list.open { display: block; }
    .sesi-search-wrap {
        padding: 8px 10px;
        border-bottom: 1px solid rgba(157, 21, 80, 0.1);
    }
    .sesi-search-input {
        width: 100%;
        font-size: 13px;
        height: 30px;
        padding: 0 10px;
        border-radius: 7px;
        border: 1px solid rgba(157, 21, 80, 0.25);
        background: #fdf6f9;
        color: #3b0018;
    }
    .sesi-search-input::placeholder { color: #b07090; }
    .sesi-items { max-height: 280px; overflow-y: auto; }
    .sesi-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 14px;
        cursor: pointer;
        border-bottom: 1px solid rgba(157, 21, 80, 0.07);
        transition: background 0.1s;
    }
    .sesi-item:last-child { border-bottom: none; }
    .sesi-item:hover { background: rgba(157, 21, 80, 0.05); }
    .sesi-item.selected {
        background: rgba(157, 21, 80, 0.08);
        border-left: 2px solid #9d1550;
    }
    .sesi-item-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: rgba(157, 21, 80, 0.2);
        flex-shrink: 0;
    }
    .sesi-item.selected .sesi-item-dot { background: #9d1550; }
    .sesi-item-id {
        font-size: 14px;
        font-weight: 600;
        color: #3b0018;
    }
    .sesi-item.selected .sesi-item-id { color: #9d1550; }
    .sesi-item-date {
        font-size: 12px;
        color: #9d5070;
        margin-top: 2px;
    }
    .sesi-item-count {
        font-size: 12px;
        color: #7d3050;
        background: rgba(157, 21, 80, 0.07);
        padding: 3px 9px;
        border-radius: 99px;
        border: 1px solid rgba(157, 21, 80, 0.15);
        font-weight: 500;
    }
    .sesi-item.selected .sesi-item-count {
        background: rgba(157, 21, 80, 0.12);
        color: #9d1550;
        border-color: rgba(157, 21, 80, 0.3);
    }
    .sesi-badge {
        font-size: 12px;
        font-weight: 700;
        padding: 2px 10px;
        border-radius: 99px;
        background: rgba(157, 21, 80, 0.12);
        color: #7d1040;
        border: 1px solid rgba(157, 21, 80, 0.3);
    }
    .sesi-tag-baru {
        font-size: 11px;
        padding: 2px 8px;
        border-radius: 99px;
        background: rgba(157, 21, 80, 0.1);
        color: #9d1550;
        border: 1px solid rgba(157, 21, 80, 0.25);
        font-weight: 600;
    }
    .sesi-tag-terbaru {
        font-size: 10px;
        color: #9d5070;
        font-weight: 500;
    }

    /* ── FILTER ── */
    .filter-label {
        font-size: 13px;
        font-weight: 600;
        color: #5a1530;
        margin-bottom: 6px;
    }
    .filter-input {
        font-size: 14px;
        height: 36px;
        padding: 0 12px;
        border-radius: 7px;
        border: 1px solid rgba(157, 21, 80, 0.25);
        background: #fdf6f9;
        color: #3b0018;
    }
    .filter-input::placeholder { color: #b07090; }

    /* ── SELECT DROPDOWN ── */
    select.filter-input {
        appearance: none;
        -webkit-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24'%3E%3Cpath stroke='%239d1550' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 10px center;
        padding-right: 34px;
        cursor: pointer;
        position: relative;
        z-index: 10;
    }
    select.filter-input option {
        background-color: #ffffff;
        color: #3b0018;
        font-size: 14px;
    }

    /* ── TABEL ── */
    .info-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }
    .info-table th {
        text-align: left;
        font-size: 12px;
        font-weight: 700;
        color: #9d1550;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        padding: 12px 16px;
        border-bottom: 1px solid rgba(157, 21, 80, 0.15);
        background: #fdf0f5;
    }
    .info-table td {
        font-size: 14px;
        padding: 13px 16px;
        border-bottom: 1px solid rgba(157, 21, 80, 0.08);
        color: #3b0018;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .info-table tr:hover td { background: rgba(157, 21, 80, 0.03); }
    .info-table td.no-col   { color: #b07090; font-weight: 500; }

    /* ── PILL HASIL ── */
    .pill {
        display: inline-block;
        font-size: 13px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 99px;
    }
    .pill-bekerja     { background: #d1fae5; color: #065f46; border: 1px solid rgba(5,150,105,0.25); }
    .pill-melanjutkan { background: #fce7f3; color: #831843; border: 1px solid rgba(157,21,80,0.25); }
    .pill-menganggur  { background: #fee2e2; color: #991b1b; border: 1px solid rgba(220,38,38,0.25); }

    /* ── PAGINATION ── */
    .page-btn {
        font-size: 13px;
        padding: 5px 11px;
        border-radius: 7px;
        border: 1px solid rgba(157, 21, 80, 0.25);
        background: #ffffff;
        color: #7d3050;
        cursor: pointer;
        font-weight: 500;
    }
    .page-btn:hover { background: #fdf6f9; color: #9d1550; }
    .page-btn.active {
        background: rgba(157, 21, 80, 0.12);
        color: #7d1040;
        border-color: rgba(157, 21, 80, 0.4);
        font-weight: 700;
    }
    .page-btn:disabled { opacity: 0.3; cursor: default; }

    /* ── SECTION LABELS ── */
    .section-label {
        font-size: 13px;
        font-weight: 600;
        color: #5a1530;
        white-space: nowrap;
    }
    #paginationInfo {
        font-size: 13px;
        color: #9d5070;
        font-weight: 500;
    }

    /* ── LOADING / EMPTY STATE ── */
    .empty-state-text {
        text-align: center;
        padding: 3rem;
        color: #b07090;
        font-size: 14px;
    }
</style>
@endpush

@section('content')

<meta name="sesi-terpilih-id" content="{{ $sesiTerpilih?->id }}">
<meta name="route-data"       content="{{ route('admin.informasi-hasil.data') }}">

<div class="layer">
    <div class="inner-card">

        {{-- ── PILIH SESI ── --}}
        <div class="flex items-center gap-4 p-4 border-b" style="border-color:rgba(157,21,80,0.15)">

            <span class="section-label">Sesi perhitungan</span>

            <div class="relative" id="sesiDropdownWrap" style="max-width:420px;flex:1">

                <button id="sesiDropBtn" onclick="toggleDrop()" class="sesi-dropdown-btn">
                    <div class="flex items-center gap-2" id="sesiDropLabel">
                        @if($sesiTerpilih)
                            <span class="sesi-badge">#{{ $sesiTerpilih->id }}</span>
                            <span style="color:#3b0018;font-weight:600;font-size:14px">
                                {{ $sesiTerpilih->created_at->format('d M Y, H:i') }}
                                · {{ $sesiTerpilih->hasil_klasifikasi_count }} data
                            </span>
                            <span class="sesi-tag-baru">terbaru</span>
                        @else
                            <span style="color:#7d3050;font-weight:500">Belum ada sesi</span>
                        @endif
                    </div>
                    <svg id="sesiChevron" xmlns="http://www.w3.org/2000/svg"
                        width="16" height="16" fill="none" viewBox="0 0 24 24"
                        stroke="#9d1550" stroke-width="2"
                        style="transition:transform 0.2s;flex-shrink:0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="sesiDropList" class="sesi-dropdown-list">
                    <div class="sesi-search-wrap">
                        <input type="text" id="sesiSearch" class="sesi-search-input"
                            placeholder="Cari sesi..."
                            oninput="filterSesi(this.value)">
                    </div>
                    <div id="sesiItems" class="sesi-items">
                        @foreach($sesiList as $i => $sesi)
                            <div class="sesi-item {{ $i === 0 ? 'selected' : '' }}"
                                data-id="{{ $sesi->id }}"
                                data-newest="{{ $i === 0 ? '1' : '0' }}"
                                data-label="#{{ $sesi->id }} · {{ $sesi->created_at->format('d M Y, H:i') }} · {{ $sesi->hasil_klasifikasi_count }} data"
                                onclick="selectSesi(this)">
                                <div class="flex items-center gap-3">
                                    <div class="sesi-item-dot"></div>
                                    <div>
                                        <div class="sesi-item-id">
                                            #{{ $sesi->id }}
                                            @if($i === 0)
                                                <span class="sesi-tag-terbaru">· terbaru</span>
                                            @endif
                                        </div>
                                        <div class="sesi-item-date">
                                            {{ $sesi->created_at->format('d M Y, H:i') }}
                                        </div>
                                    </div>
                                </div>
                                <span class="sesi-item-count">
                                    {{ $sesi->hasil_klasifikasi_count }} data
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>

        {{-- ── FILTER ── --}}
        <div class="flex flex-wrap gap-4 items-end p-4" style="border-bottom:1px solid rgba(157,21,80,0.12);overflow:visible;position:relative;z-index:5">
            <div>
                <div class="filter-label">Cari NISN / nama siswa</div>
                <input type="text" id="filterSearch" class="filter-input"
                    placeholder="Ketik NISN atau nama..."
                    oninput="debounceLoad()"
                    style="width:220px">
            </div>
            <div>
                <div class="filter-label">Kelas</div>
                <select id="filterKelas" class="filter-input" onchange="loadData(1)" style="width:170px">
                    <option value="">Semua kelas</option>
                    @foreach($kelasList as $kelas)
                        <option value="{{ $kelas }}">{{ $kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <div class="filter-label">Hasil prediksi</div>
                <select id="filterHasil" class="filter-input" onchange="loadData(1)" style="width:180px">
                    <option value="">Semua hasil</option>
                    <option value="Bekerja">Bekerja</option>
                    <option value="Melanjutkan Study">Melanjutkan Study</option>
                    <option value="Menganggur">Menganggur</option>
                </select>
            </div>
        </div>

        {{-- ── TABEL ── --}}
        <div style="overflow-x:auto">
            <table class="info-table">
                <thead>
                    <tr>
                        <th style="width:55px">No</th>
                        <th style="width:125px">NISN</th>
                        <th>Nama siswa</th>
                        <th style="width:160px">Kelas</th>
                        <th style="width:175px">Hasil prediksi</th>
                    </tr>
                </thead>
                <tbody id="tabelBody">
                    <tr>
                        <td colspan="5" class="empty-state-text">Memuat data...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- ── PAGINATION ── --}}
        <div class="flex items-center justify-between p-4" style="border-top:1px solid rgba(157,21,80,0.1)">
            <span id="paginationInfo">-</span>
            <div id="paginationBtns" class="flex gap-1"></div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/informasi-hasil.js') }}"></script>
@endpush