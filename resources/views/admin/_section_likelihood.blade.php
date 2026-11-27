{{-- resources/views/admin/_section_likelihood.blade.php --}}

<div class="nb-section" id="sec3">
    <div class="nb-card">
        <div class="nb-card-head">
            <div class="nb-card-icon yellow">🔗</div>
            <div>
                <div class="nb-card-title">Tabel Likelihood</div>
                <div class="nb-card-sub">P(x|C) dengan Laplace Smoothing</div>
            </div>
        </div>

        <div id="likelihoodContent"></div>
    </div>

    <div class="nb-btn-center">
        <button class="nb-btn outline" onclick="goTo(2)">← Kembali</button>
        <button class="nb-btn primary" onclick="goTo(4)">Lihat Hasil Klasifikasi →</button>
    </div>
</div>