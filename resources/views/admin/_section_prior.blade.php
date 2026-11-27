{{-- resources/views/admin/_section_prior.blade.php --}}

<div class="nb-section" id="sec2">
    <div class="nb-card">
        <div class="nb-card-head">
            <div class="nb-card-icon blue">📐</div>
            <div>
                <div class="nb-card-title">Probabilitas Prior</div>
                <div class="nb-card-sub">P(C) = Jumlah data kelas / Total data training</div>
            </div>
        </div>

        <div class="nb-result-section">
            <div class="nb-result-title">Statistik Dataset</div>
            <div class="nb-stats-grid" id="statsGrid"></div>
        </div>

        <div class="nb-result-section">
            <div class="nb-result-title">Prior Per Kelas</div>
            <div class="nb-prior-grid" id="priorGrid"></div>
        </div>
    </div>

    <div class="nb-btn-center">
        <button class="nb-btn outline" onclick="goTo(1)">← Kembali</button>
        <button class="nb-btn primary" onclick="goTo(3)">Lihat Likelihood →</button>
    </div>
</div>