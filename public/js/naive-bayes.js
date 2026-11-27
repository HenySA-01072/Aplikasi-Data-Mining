/**
 * public/js/naive-bayes.js
 * Versi baru: kalkulasi dipindah ke PHP.
 * JS hanya mengirim trigger dan menampilkan hasil dari server.
 */
'use strict';

// ── State ─────────────────────────────────────────────────────────────────────
let model = {}, results = [];
let savedSesiId = null;         // sesi_id setelah simpan — untuk hitung akurasi
let adaStatusAktivitas = false; // apakah data testing punya status_aktivitas_asli

// ── Color palette ─────────────────────────────────────────────────────────────
const CLASS_COLORS = [
    { bg:'rgba(0,212,255,.15)',  border:'rgba(0,212,255,.5)',  text:'#00d4ff' },
    { bg:'rgba(124,58,237,.15)', border:'rgba(124,58,237,.5)', text:'#a78bfa' },
    { bg:'rgba(16,185,129,.15)', border:'rgba(16,185,129,.5)', text:'#34d399' },
    { bg:'rgba(245,158,11,.15)', border:'rgba(245,158,11,.5)', text:'#fbbf24' },
    { bg:'rgba(239,68,68,.15)',  border:'rgba(239,68,68,.5)',  text:'#f87171' },
];
const classColorMap = {};
function getClassColor(cls) {
    if (!classColorMap[cls]) {
        classColorMap[cls] = CLASS_COLORS[Object.keys(classColorMap).length % CLASS_COLORS.length];
    }
    return classColorMap[cls];
}

// ── Navigation ────────────────────────────────────────────────────────────────
function goTo(stepNum) {
    for (let i = 1; i <= 4; i++) {
        document.getElementById('sec'  + i).classList.remove('is-visible');
        const step = document.getElementById('step' + i);
        step.classList.remove('is-active', 'is-done');
    }
    for (let i = 1; i < stepNum; i++) {
        const step  = document.getElementById('step' + i);
        const numEl = step.querySelector('.nb-step-num');
        step.classList.add('is-done');
        if (numEl) numEl.textContent = '✓';
    }
    document.getElementById('sec'  + stepNum).classList.add('is-visible');
    document.getElementById('step' + stepNum).classList.add('is-active');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ── Kembali ke Upload (Step 1) ────────────────────────────────────────────────
function kembaliKeUpload() {
    // Reset step bar — semua kembali ke kondisi awal
    for (let i = 1; i <= 4; i++) {
        const step  = document.getElementById('step' + i);
        const numEl = step?.querySelector('.nb-step-num');
        step?.classList.remove('is-active', 'is-done');
        if (numEl) numEl.textContent = i; // kembalikan angka (bukan ✓)
    }
    goTo(1);
}

// ── Kirim ke PHP & tampilkan hasil ───────────────────────────────────────────
async function runNaiveBayes() {
    const btn = document.getElementById('btnProcess');
    btn.disabled    = true;
    btn.textContent = '⏳ Memproses...';

    try {
        const res  = await fetch(PROSES_URL, {
            method : 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN' : CSRF,
            },
            credentials: 'same-origin',
            body: JSON.stringify({
                versi_training_id: typeof VERSI_TRAINING_ID !== 'undefined' ? VERSI_TRAINING_ID : null,
            }),
        });

        const data = await res.json();

        if (!data.success) {
            alert('❌ ' + (data.message || 'Gagal memproses.'));
            btn.disabled    = false;
            btn.textContent = '⚡ Proses Naive Bayes';
            return;
        }

        model = {
            classes      : data.classes,
            priors       : data.priors,
            classCounts  : data.classCounts,
            featureCols  : data.featureCols,
            featureValues: data.featureValues,
            likelihoods  : data.likelihoods,
            featureCounts: data.featureCounts,
            N            : data.jumlah_training,
            versiId      : data.versi_training_id,
        };
        results = data.results;

        renderPrior();
        renderLikelihood();
        renderPosterior();

        // Cek ada_status_aktivitas dari checkTesting (sumber yang benar)
        try {
            const cekRes  = await fetch(CHECK_TESTING_URL, { credentials: 'same-origin' });
            const cekData = await cekRes.json();
            adaStatusAktivitas = cekData.ada_status_aktivitas || false;
        } catch (_) {
            adaStatusAktivitas = false;
        }
        const btnAkurasi = document.getElementById('btnAkurasi');
        if (btnAkurasi) {
            if (adaStatusAktivitas) {
                // Ada label asli — tombol aktif setelah simpan (masih disabled sampai simpanHasil())
                btnAkurasi.style.display = 'inline-flex';
                btnAkurasi.title = 'Simpan hasil dulu sebelum menghitung akurasi';
            } else {
                // Tidak ada label asli — tampilkan tapi tetap disabled dengan pesan jelas
                btnAkurasi.style.display = 'inline-flex';
                btnAkurasi.disabled = true;
                btnAkurasi.title = 'File testing tidak memiliki kolom status_aktivitas';
            }
        }

        goTo(2);

    } catch (err) {
        alert('❌ Koneksi gagal: ' + err.message);
        btn.disabled    = false;
        btn.textContent = '⚡ Proses Naive Bayes';
    }
}

// ── Render Prior ──────────────────────────────────────────────────────────────
function renderPrior() {
    const { classCounts, priors, classes, featureCols, N } = model;

    document.getElementById('statsGrid').innerHTML = `
        <div class="nb-stat-card"><div class="nb-stat-val">${N}</div><div class="nb-stat-lbl">Total Data Training</div></div>
        <div class="nb-stat-card"><div class="nb-stat-val">${results.length}</div><div class="nb-stat-lbl">Data Testing</div></div>
        <div class="nb-stat-card"><div class="nb-stat-val">${classes.length}</div><div class="nb-stat-lbl">Jumlah Kelas</div></div>
        <div class="nb-stat-card"><div class="nb-stat-val">${featureCols.length}</div><div class="nb-stat-lbl">Jumlah Fitur</div></div>`;

    let html = '';
    classes.forEach(cls => {
        const c = getClassColor(cls), pct = (priors[cls] * 100).toFixed(1);
        html += `<div class="nb-prior-card" style="border-color:${c.border}">
            <div class="nb-prior-class" style="color:${c.text}">● ${cls}</div>
            <div style="font-size:12px;color:var(--nb-text-dim)">Jumlah: <strong>${classCounts[cls]}</strong> data</div>
            <div class="nb-prior-prob">P = ${priors[cls].toFixed(4)}</div>
            <div style="font-size:11px;color:var(--nb-text-muted);margin-top:2px">${classCounts[cls]}/${N} = ${pct}%</div>
            <div class="nb-prior-bar"><div class="nb-prior-fill" style="width:${pct}%;background:${c.text}"></div></div>
        </div>`;
    });
    document.getElementById('priorGrid').innerHTML = html;
}

// ── Render Likelihood ─────────────────────────────────────────────────────────
function renderLikelihood() {
    const { featureCols, featureValues, likelihoods, classes, classCounts } = model;
    let html = '';
    featureCols.forEach(feat => {
        const vals = Array.isArray(featureValues[feat])
        ? featureValues[feat].sort()
        : Object.keys(featureValues[feat] || {}).sort();
        html += `<div style="margin-bottom:20px">
            <div style="font-size:12px;font-weight:700;color:var(--nb-accent);margin-bottom:8px;">📌 Fitur: ${feat}</div>
            <div class="nb-table-wrap"><table><thead><tr><th>Nilai</th>`;
        classes.forEach(c => { html += `<th style="color:${getClassColor(c).text}">P(x|${c})</th>`; });
        html += `</tr></thead><tbody>`;

        vals.forEach(val => {
            html += `<tr><td><strong>${val}</strong></td>`;
            classes.forEach(cls => {
                const p = likelihoods[feat]?.[cls]?.[val] ?? '-';
                html += `<td><strong style="color:var(--nb-accent3)">${typeof p === 'number' ? p.toFixed(4) : p}</strong></td>`;
            });
            html += `</tr>`;
        });
        html += `</tbody></table></div></div>`;
    });
    document.getElementById('likelihoodContent').innerHTML = html;
}

// ── Render Posterior ──────────────────────────────────────────────────────────
function renderPosterior() {
    const { classes, featureCols } = model;

    // Tabel rekap — tampilkan semua data sekaligus
    document.getElementById('resultHead').innerHTML = `<tr>
        <th>#</th>${featureCols.map(f => `<th>${f}</th>`).join('')}
        <th>Prediksi</th>
    </tr>`;

    let body = '';
    results.forEach((res, idx) => {
        const c = getClassColor(res.predicted);
        body += `<tr><td>${idx + 1}</td>`;
        featureCols.forEach(f => { body += `<td>${res.data[f] ?? '-'}</td>`; });
        body += `<td><span class="nb-td-cls" style="background:${c.bg};color:${c.text};border:1px solid ${c.border}">${res.predicted}</span></td></tr>`;
    });
    document.getElementById('resultBody').innerHTML = body;

    // Ringkasan prediksi
    const predCounts = {};
    results.forEach(r => { predCounts[r.predicted] = (predCounts[r.predicted] || 0) + 1; });
    let acc = `<div class="nb-stat-card"><div class="nb-stat-val">${results.length}</div><div class="nb-stat-lbl">Total Diklasifikasi</div></div>`;
    classes.forEach(cls => {
        const c = getClassColor(cls);
        acc += `<div class="nb-stat-card" style="border-color:${c.border}">
            <div class="nb-stat-val" style="color:${c.text}">${predCounts[cls] || 0}</div>
            <div class="nb-stat-lbl">Diprediksi: ${cls}</div>
        </div>`;
    });
    document.getElementById('accuracyGrid').innerHTML = acc;
}

// ── Simpan Hasil ke Database ──────────────────────────────────────────────────
async function simpanHasil() {
    const btn = document.getElementById('btnSimpan');
    btn.disabled    = true;
    btn.textContent = '⏳ Menyimpan...';

    try {
        const res = await fetch(SIMPAN_URL, {
            method : 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN' : CSRF,
            },
            credentials: 'same-origin',
            body: JSON.stringify({
                results      : results,
                versi_id     : model.versiId,
                N            : model.N,
                classes      : model.classes,
                priors       : model.priors,
                classCounts  : model.classCounts,
                featureCols  : model.featureCols,
                featureValues: model.featureValues,
                likelihoods  : model.likelihoods,
                featureCounts: model.featureCounts,
            }),
        });

        const data = await res.json();

        if (!data.success) {
            alert('❌ ' + (data.message || 'Gagal menyimpan.'));
            btn.disabled    = false;
            btn.textContent = '💾 Simpan Hasil';
            return;
        }

        savedSesiId = data.sesi_id; // simpan sesi_id untuk hitung akurasi

        btn.textContent      = '✅ Tersimpan';
        btn.style.background = 'rgba(52,211,153,0.2)';
        btn.style.color      = '#34d399';

        // Gunakan adaStatusAktivitas yang sudah didapat saat runNaiveBayes()
        // Jangan fetch ulang CHECK_TESTING_URL — session testing akan di-reset setelahnya
        const btnAkurasi = document.getElementById('btnAkurasi');
        if (btnAkurasi) {
            if (adaStatusAktivitas) {
                btnAkurasi.disabled      = false;
                btnAkurasi.style.display = 'inline-flex';
                btnAkurasi.title         = 'Klik untuk menghitung akurasi prediksi';
            } else {
                btnAkurasi.disabled      = true;
                btnAkurasi.style.display = 'none';
                btnAkurasi.title         = 'File testing tidak memiliki kolom status_aktivitas';
            }
        }

        alert('✅ Hasil berhasil disimpan! Sesi #' + data.sesi_id + '\nSilakan upload data testing baru untuk sesi berikutnya.');

        if (typeof resetTestingUI === 'function') resetTestingUI();

    } catch (err) {
        alert('❌ Koneksi gagal: ' + err.message);
        btn.disabled    = false;
        btn.textContent = '💾 Simpan Hasil';
    }
}

// ── Bind event saat DOM siap ──────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    // Bind semua tombol yang teksnya mengandung "Kembali" di section posterior (sec4)
    const sec4 = document.getElementById('sec4');
    if (sec4) {
        sec4.querySelectorAll('button, a').forEach(el => {
            if (el.textContent.includes('Kembali')) {
                el.addEventListener('click', (e) => {
                    e.preventDefault();
                    kembaliKeUpload();
                });
            }
        });
    }
});

// ── Download Hasil ke Excel ───────────────────────────────────────────────────
function downloadResult() {
    const { featureCols, classes } = model;

    const header = ['#', ...featureCols, 'Prediksi'];
    const rows   = results.map((res, idx) => [
        idx + 1,
        ...featureCols.map(f => res.data[f] ?? ''),
        res.predicted,
    ]);

    const wb = XLSX.utils.book_new();
    const ws = XLSX.utils.aoa_to_sheet([header, ...rows]);

    ws['!cols'] = header.map((h, i) => {
        const maxLen = Math.max(String(h).length, ...rows.map(r => String(r[i] ?? '').length));
        return { wch: Math.min(maxLen + 4, 30) };
    });

    header.forEach((_, i) => {
        const cellRef = XLSX.utils.encode_cell({ r: 0, c: i });
        if (!ws[cellRef]) return;
        ws[cellRef].s = {
            font     : { bold: true, color: { rgb: 'FFFFFF' } },
            fill     : { fgColor: { rgb: '1D4ED8' } },
            alignment: { horizontal: 'center' },
        };
    });

    XLSX.utils.book_append_sheet(wb, ws, 'Hasil Klasifikasi');

    const predCounts  = {};
    results.forEach(r => { predCounts[r.predicted] = (predCounts[r.predicted] || 0) + 1; });

    const summaryHeader = ['Kelas', 'Jumlah Diprediksi', 'Persentase (%)'];
    const summaryRows   = classes.map(cls => [
        cls, predCounts[cls] || 0,
        parseFloat(((predCounts[cls] || 0) / results.length * 100).toFixed(2)),
    ]);
    summaryRows.push(['Total', results.length, 100]);

    const wsSummary   = XLSX.utils.aoa_to_sheet([summaryHeader, ...summaryRows]);
    wsSummary['!cols'] = [{ wch: 20 }, { wch: 20 }, { wch: 18 }];
    XLSX.utils.book_append_sheet(wb, wsSummary, 'Ringkasan');

    const tgl = new Date().toISOString().slice(0, 10);
    XLSX.writeFile(wb, `hasil_naive_bayes_${tgl}.xlsx`);
}