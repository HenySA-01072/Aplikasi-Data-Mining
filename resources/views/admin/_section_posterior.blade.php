{{-- resources/views/admin/_section_posterior.blade.php --}}

@push('styles')
<style>
    .nb-btn.success {
        background: linear-gradient(135deg, rgba(52,211,153,0.25), rgba(16,185,129,0.35));
        border: 1px solid rgba(52, 211, 153, 0.5);
        color: #34d399;
    }
    .nb-btn.success:hover {
        background: linear-gradient(135deg, rgba(52,211,153,0.35), rgba(16,185,129,0.45));
    }
    .nb-btn.accuracy {
        background: linear-gradient(135deg, rgba(251,191,36,0.2), rgba(245,158,11,0.3));
        border: 1px solid rgba(251,191,36,0.5);
        color: #fbbf24;
    }
    .nb-btn.accuracy:hover {
        background: linear-gradient(135deg, rgba(251,191,36,0.3), rgba(245,158,11,0.4));
    }
    .nb-btn.accuracy:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* ── Section Akurasi ── */
    #sec5 { display: none; }
    #sec5.is-visible { display: block; }

    .acc-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }
    .acc-icon { font-size: 28px; }
    .acc-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--nb-text);
    }
    .acc-sub {
        font-size: 12px;
        color: var(--nb-text-muted);
        margin-top: 2px;
    }
    .acc-main-card {
        text-align: center;
        padding: 32px 24px;
        border-radius: 12px;
        border: 1px solid rgba(251,191,36,0.4);
        background: linear-gradient(135deg, rgba(251,191,36,0.08), rgba(245,158,11,0.12));
        margin-bottom: 20px;
    }
    .acc-pct {
        font-size: 56px;
        font-weight: 800;
        color: #fbbf24;
        line-height: 1;
        margin-bottom: 8px;
    }
    .acc-pct-label {
        font-size: 14px;
        color: var(--nb-text-dim);
        margin-bottom: 16px;
    }
    .acc-stats-row {
        display: flex;
        justify-content: center;
        gap: 24px;
        flex-wrap: wrap;
    }
    .acc-stat-item { text-align: center; }
    .acc-stat-val { font-size: 22px; font-weight: 700; }
    .acc-stat-lbl { font-size: 11px; color: var(--nb-text-muted); margin-top: 2px; }
    .acc-stat-item.benar .acc-stat-val { color: #34d399; }
    .acc-stat-item.salah .acc-stat-val { color: #f87171; }
    .acc-stat-item.total .acc-stat-val { color: var(--nb-text-dim); }
    .acc-matrix-wrap { overflow-x: auto; margin-bottom: 20px; }
    .acc-matrix-table {
        width: auto;
        border-collapse: separate;
        border-spacing: 4px;
        margin: 0 auto;
    }
    .acc-matrix-table th {
        font-size: 11px;
        font-weight: 600;
        color: var(--nb-text-muted);
        padding: 6px 12px;
        text-align: center;
    }
    .acc-matrix-table td {
        padding: 10px 16px;
        text-align: center;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        min-width: 60px;
    }
    .acc-matrix-table td.diagonal {
        background: rgba(52,211,153,0.2);
        color: #34d399;
        border: 1px solid rgba(52,211,153,0.4);
    }
    .acc-matrix-table td.off-diagonal {
        background: rgba(239,68,68,0.1);
        color: #f87171;
        border: 1px solid rgba(239,68,68,0.2);
    }
    .acc-matrix-table td.off-diagonal.zero {
        background: rgba(255,255,255,0.03);
        color: var(--nb-text-muted);
        border: 1px solid rgba(255,255,255,0.07);
    }
    .acc-per-kelas-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }
    .acc-kelas-card {
        border-radius: 10px;
        padding: 14px 16px;
        border: 1px solid rgba(255,255,255,0.08);
        background: rgba(255,255,255,0.03);
    }
    .acc-kelas-name { font-size: 12px; font-weight: 700; margin-bottom: 10px; }
    .acc-kelas-row {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        margin-bottom: 4px;
    }
    .acc-kelas-row span:first-child { color: var(--nb-text-muted); }
    .acc-kelas-row span:last-child  { font-weight: 600; color: var(--nb-text); }
    .acc-detail-table { width: 100%; border-collapse: collapse; }
    .acc-detail-table th {
        font-size: 11px;
        font-weight: 700;
        color: var(--nb-accent);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 8px 12px;
        border-bottom: 1px solid rgba(255,255,255,0.08);
        text-align: left;
    }
    .acc-detail-table td {
        font-size: 13px;
        padding: 9px 12px;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        color: var(--nb-text-dim);
    }
    .acc-detail-table tr:hover td { background: rgba(255,255,255,0.02); }
    .acc-badge-benar {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 99px;
        font-size: 11px;
        font-weight: 700;
        background: rgba(52,211,153,0.15);
        color: #34d399;
        border: 1px solid rgba(52,211,153,0.3);
    }
    .acc-badge-salah {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 99px;
        font-size: 11px;
        font-weight: 700;
        background: rgba(239,68,68,0.15);
        color: #f87171;
        border: 1px solid rgba(239,68,68,0.3);
    }
</style>
@endpush

{{-- ══ SECTION 4: POSTERIOR ══ --}}
<div class="nb-section" id="sec4">
    <div class="nb-card">
        <div class="nb-card-head">
            <div class="nb-card-icon green">🎯</div>
            <div>
                <div class="nb-card-title">Hasil Klasifikasi</div>
                <div class="nb-card-sub">P(C|x) ∝ P(C) × Π P(xi|C) — kelas log-posterior tertinggi dipilih</div>
            </div>
        </div>

        <div class="nb-result-section">
            <div class="nb-result-title">Ringkasan Prediksi</div>
            <div class="nb-stats-grid" id="accuracyGrid"></div>
        </div>

        <div class="nb-result-section">
            <div class="nb-result-title">Tabel Rekap Hasil</div>
            <div class="nb-table-wrap">
                <table id="resultTable">
                    <thead id="resultHead"></thead>
                    <tbody id="resultBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Tombol Kembali --}}
    <div class="nb-btn-center" style="margin-bottom:8px;">
        <button class="nb-btn outline" style="min-width:180px;" onclick="(function(){ if(typeof kembaliKeUpload==='function'){ kembaliKeUpload(); } else { for(var i=1;i<=4;i++){ document.getElementById('sec'+i).classList.remove('is-visible'); var s=document.getElementById('step'+i); s.classList.remove('is-active','is-done'); var n=s.querySelector('.nb-step-num'); if(n) n.textContent=i; } document.getElementById('sec1').classList.add('is-visible'); document.getElementById('step1').classList.add('is-active'); window.scrollTo({top:0,behavior:'smooth'}); } })()">
            ← Kembali ke Upload
        </button>
    </div>
    {{-- Tombol aksi --}}
    <div class="nb-btn-center">
        <button class="nb-btn success" id="btnSimpan" onclick="simpanHasil()">💾 Simpan Hasil</button>
        <button class="nb-btn primary" onclick="downloadResult()">⬇ Download Excel</button>
        <button class="nb-btn accuracy" id="btnAkurasi" onclick="hitungAkurasi()" disabled
            title="Simpan hasil dulu, dan pastikan file testing memiliki kolom status_aktivitas">
            📊 Hitung Akurasi
        </button>
    </div>
</div>

{{-- ══ SECTION 5: AKURASI ══ --}}
<div class="nb-section" id="sec5">
    <div class="nb-card">
        <div class="acc-header">
            <div class="acc-icon">📊</div>
            <div>
                <div class="acc-title">Evaluasi Akurasi Model</div>
                <div class="acc-sub">Perbandingan hasil prediksi vs status aktivitas asli dari data testing</div>
            </div>
        </div>

        <div class="acc-main-card">
            <div class="acc-pct" id="accPct">-</div>
            <div class="acc-pct-label">Akurasi Model Naive Bayes</div>
            <div class="acc-stats-row">
                <div class="acc-stat-item benar">
                    <div class="acc-stat-val" id="accBenar">-</div>
                    <div class="acc-stat-lbl">✅ Prediksi Benar</div>
                </div>
                <div class="acc-stat-item salah">
                    <div class="acc-stat-val" id="accSalah">-</div>
                    <div class="acc-stat-lbl">❌ Prediksi Salah</div>
                </div>
                <div class="acc-stat-item total">
                    <div class="acc-stat-val" id="accTotal">-</div>
                    <div class="acc-stat-lbl">📋 Total Data Uji</div>
                </div>
            </div>
        </div>

        <div class="nb-result-section">
            <div class="nb-result-title">Confusion Matrix</div>
            <div class="acc-matrix-wrap">
                <div id="confusionMatrix"></div>
            </div>
        </div>

        <div class="nb-result-section">
            <div class="nb-result-title">Evaluasi Per Kelas</div>
            <div class="acc-per-kelas-grid" id="perKelasGrid"></div>
        </div>

        <div class="nb-result-section">
            <div class="nb-result-title">Detail Data Uji</div>
            <div class="nb-table-wrap">
                <table class="acc-detail-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>NISN</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Status Asli</th>
                            <th>Prediksi</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody id="accDetailBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="nb-btn-center">
        <button class="nb-btn outline" onclick="document.getElementById('sec5').classList.remove('is-visible')">
            ← Kembali ke Hasil
        </button>
        <button class="nb-btn primary" onclick="downloadAkurasi()">⬇ Download Akurasi</button>
    </div>
</div>