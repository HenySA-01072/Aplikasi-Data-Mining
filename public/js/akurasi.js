/**
 * public/js/akurasi.js
 * Modul terpisah untuk perhitungan akurasi Naive Bayes.
 * Dipanggil setelah hasil klasifikasi disimpan (savedSesiId tersedia).
 *
 * Variabel global yang dibutuhkan dari Blade view:
 *   - HITUNG_AKURASI_URL  → route('naive-bayes.hitung-akurasi')
 *   - SIMPAN_AKURASI_URL  → route('naive-bayes.simpan-akurasi')
 *   - CSRF               → @csrf (meta token)
 *
 * Fungsi yang di-export ke global:
 *   - hitungAkurasi()
 *   - renderAkurasi(data)
 *   - downloadAkurasi()
 */

'use strict';

// ── Simpan hasil hitung akurasi terakhir agar bisa dipakai ulang saat download ──
let lastAkurasiData = null;

// ── Hitung Akurasi & Simpan ke Database ──────────────────────────────────────
async function hitungAkurasi() {
    // savedSesiId didefinisikan di naive-bayes.js
    if (typeof savedSesiId === 'undefined' || !savedSesiId) {
        alert('⚠️ Simpan hasil terlebih dahulu sebelum menghitung akurasi.');
        return;
    }

    const btn = document.getElementById('btnAkurasi');
    if (!btn) return;

    btn.disabled    = true;
    btn.textContent = '⏳ Menghitung...';

    try {
        // ── Step 1: Hitung akurasi ────────────────────────────────────────────
        const res = await fetch(HITUNG_AKURASI_URL, {
            method : 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN' : CSRF,
            },
            credentials: 'same-origin',
            body: JSON.stringify({ sesi_id: savedSesiId }),
        });

        const data = await res.json();

        if (!data.success) {
            alert('❌ ' + (data.message || 'Gagal menghitung akurasi.'));
            btn.disabled    = false;
            btn.textContent = '📊 Hitung Akurasi';
            return;
        }

        // ── Step 2: Simpan akurasi ke kolom sesi_perhitungan.akurasi ─────────
        try {
            const simpanRes = await fetch(SIMPAN_AKURASI_URL, {
                method : 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN' : CSRF,
                },
                credentials: 'same-origin',
                body: JSON.stringify({
                    sesi_id : savedSesiId,
                    akurasi : data.akurasi,
                }),
            });

            const simpanData = await simpanRes.json();

            if (simpanData.success) {
                console.info('✅ Akurasi ' + simpanData.akurasi + '% berhasil disimpan ke database.');
            } else {
                console.warn('⚠️ Akurasi dihitung tapi gagal disimpan ke DB:', simpanData.message);
            }
        } catch (simpanErr) {
            // Gagal simpan tidak menghentikan tampilan hasil
            console.warn('⚠️ Gagal menyimpan akurasi ke database:', simpanErr.message);
        }

        // ── Step 3: Render hasil ke UI ────────────────────────────────────────
        renderAkurasi(data);

        // Tampilkan section akurasi (sec5)
        const sec5 = document.getElementById('sec5');
        if (sec5) {
            sec5.classList.add('is-visible');
            sec5.scrollIntoView({ behavior: 'smooth' });
        }

        btn.disabled    = false;
        btn.textContent = '📊 Hitung Akurasi';

    } catch (err) {
        alert('❌ Koneksi gagal: ' + err.message);
        btn.disabled    = false;
        btn.textContent = '📊 Hitung Akurasi';
    }
}

// ── Render Hasil Akurasi ke UI ────────────────────────────────────────────────
function renderAkurasi(data) {
    // Simpan data lengkap (termasuk confusion_matrix & per_kelas) untuk dipakai
    // ulang saat tombol download diklik.
    lastAkurasiData = data;

    const { akurasi, benar, salah, total, classes, confusion_matrix, per_kelas, detail } = data;

    // ── Kartu ringkasan ───────────────────────────────────────────────────────
    const elPct   = document.getElementById('accPct');
    const elBenar = document.getElementById('accBenar');
    const elSalah = document.getElementById('accSalah');
    const elTotal = document.getElementById('accTotal');

    if (elPct)   elPct.textContent   = akurasi.toFixed(2) + '%';
    if (elBenar) elBenar.textContent = benar;
    if (elSalah) elSalah.textContent = salah;
    if (elTotal) elTotal.textContent = total;

    // ── Confusion matrix ──────────────────────────────────────────────────────
    let matHtml = `<table class="acc-matrix-table">
        <thead>
            <tr>
                <th></th>
                <th colspan="${classes.length}" style="color:var(--nb-accent)">Prediksi →</th>
            </tr>
            <tr>
                <th style="text-align:right;color:var(--nb-text-muted)">Aktual ↓</th>`;
    classes.forEach(cls => { matHtml += `<th>${cls}</th>`; });
    matHtml += `</tr></thead><tbody>`;

    classes.forEach(aktual => {
        matHtml += `<tr><th style="text-align:right;padding-right:12px;color:var(--nb-text-dim);font-size:12px">${aktual}</th>`;
        classes.forEach(prediksi => {
            const val      = confusion_matrix[aktual]?.[prediksi] ?? 0;
            const isDiag   = aktual === prediksi;
            const cssClass = isDiag ? 'diagonal' : (val === 0 ? 'off-diagonal zero' : 'off-diagonal');
            matHtml += `<td class="${cssClass}">${val}</td>`;
        });
        matHtml += `</tr>`;
    });
    matHtml += `</tbody></table>`;

    const elMatrix = document.getElementById('confusionMatrix');
    if (elMatrix) elMatrix.innerHTML = matHtml;

    // ── Per kelas (Precision, Recall, F1) ────────────────────────────────────
    // getClassColor() didefinisikan di naive-bayes.js
    let kelasHtml = '';
    classes.forEach(cls => {
        const k = per_kelas[cls] || {};
        const c = typeof getClassColor === 'function' ? getClassColor(cls) : { border: '#666', text: '#ccc' };
        kelasHtml += `<div class="acc-kelas-card" style="border-color:${c.border}">
            <div class="acc-kelas-name" style="color:${c.text}">● ${cls}</div>
            <div class="acc-kelas-row"><span>Precision</span><span>${k.precision ?? 0}%</span></div>
            <div class="acc-kelas-row"><span>Recall</span><span>${k.recall ?? 0}%</span></div>
            <div class="acc-kelas-row"><span>F1-Score</span><span>${k.f1 ?? 0}%</span></div>
            <div class="acc-kelas-row"><span>TP</span><span style="color:#34d399">${k.tp ?? 0}</span></div>
            <div class="acc-kelas-row"><span>FP</span><span style="color:#f87171">${k.fp ?? 0}</span></div>
            <div class="acc-kelas-row"><span>FN</span><span style="color:#fbbf24">${k.fn ?? 0}</span></div>
        </div>`;
    });

    const elPerKelas = document.getElementById('perKelasGrid');
    if (elPerKelas) elPerKelas.innerHTML = kelasHtml;

    // ── Tabel detail ──────────────────────────────────────────────────────────
    let detailHtml = '';
    detail.forEach((row, idx) => {
        const badge = row.benar
            ? `<span class="acc-badge-benar">✅ Benar</span>`
            : `<span class="acc-badge-salah">❌ Salah</span>`;
        detailHtml += `<tr>
            <td>${idx + 1}</td>
            <td>${row.nisn}</td>
            <td>${row.nama_sw}</td>
            <td>${row.kelas}</td>
            <td>${row.aktual}</td>
            <td>${row.prediksi}</td>
            <td>${badge}</td>
        </tr>`;
    });

    const elBody = document.getElementById('accDetailBody');
    if (elBody) elBody.innerHTML = detailHtml;
}

// ── Download Akurasi ke Excel ─────────────────────────────────────────────────
function downloadAkurasi() {
    if (!lastAkurasiData) {
        alert('⚠️ Belum ada hasil akurasi untuk diunduh. Klik "Hitung Akurasi" terlebih dahulu.');
        return;
    }

    const { akurasi, benar, salah, total, classes, confusion_matrix, per_kelas, detail } = lastAkurasiData;

    // Sheet 1: Ringkasan
    const summaryData = [
        ['Evaluasi Akurasi Model Naive Bayes'],
        [],
        ['Akurasi',        akurasi.toFixed(2) + '%'],
        ['Prediksi Benar', benar],
        ['Prediksi Salah', salah],
        ['Total Data Uji', total],
    ];

    // Sheet 2: Confusion Matrix
    const matrixData = [
        ['Confusion Matrix'],
        [],
        ['Aktual ↓ / Prediksi →', ...classes],
    ];
    classes.forEach(aktual => {
        const row = [aktual];
        classes.forEach(prediksi => {
            row.push(confusion_matrix[aktual]?.[prediksi] ?? 0);
        });
        matrixData.push(row);
    });

    // Sheet 3: Evaluasi Per Kelas
    const kelasData = [
        ['Evaluasi Per Kelas'],
        [],
        ['Kelas', 'Precision (%)', 'Recall (%)', 'F1-Score (%)', 'TP', 'FP', 'FN'],
    ];
    classes.forEach(cls => {
        const k = per_kelas[cls] || {};
        kelasData.push([
            cls,
            k.precision ?? 0,
            k.recall ?? 0,
            k.f1 ?? 0,
            k.tp ?? 0,
            k.fp ?? 0,
            k.fn ?? 0,
        ]);
    });

    // Sheet 4: Detail dari tabel
    const headers = ['#', 'NISN', 'Nama Siswa', 'Kelas', 'Status Asli', 'Prediksi', 'Keterangan'];
    const detailData = [headers];
    detail.forEach((row, idx) => {
        detailData.push([
            idx + 1,
            row.nisn,
            row.nama_sw,
            row.kelas,
            row.aktual,
            row.prediksi,
            row.benar ? '✅ Benar' : '❌ Salah',
        ]);
    });

    const wb          = XLSX.utils.book_new();
    const wsSummary    = XLSX.utils.aoa_to_sheet(summaryData);
    const wsMatrix     = XLSX.utils.aoa_to_sheet(matrixData);
    const wsPerKelas   = XLSX.utils.aoa_to_sheet(kelasData);
    const wsDetail     = XLSX.utils.aoa_to_sheet(detailData);

    wsSummary['!cols']  = [{ wch: 20 }, { wch: 15 }];
    wsMatrix['!cols']   = [{ wch: 24 }, ...classes.map(() => ({ wch: 18 }))];
    wsPerKelas['!cols'] = [{ wch: 20 }, { wch: 14 }, { wch: 12 }, { wch: 14 }, { wch: 8 }, { wch: 8 }, { wch: 8 }];
    wsDetail['!cols']   = [{ wch: 5 }, { wch: 14 }, { wch: 24 }, { wch: 12 }, { wch: 20 }, { wch: 20 }, { wch: 14 }];

    XLSX.utils.book_append_sheet(wb, wsSummary,  'Ringkasan Akurasi');
    XLSX.utils.book_append_sheet(wb, wsMatrix,   'Confusion Matrix');
    XLSX.utils.book_append_sheet(wb, wsPerKelas, 'Evaluasi Per Kelas');
    XLSX.utils.book_append_sheet(wb, wsDetail,   'Detail Data Uji');

    const tgl = new Date().toISOString().slice(0, 10);
    XLSX.writeFile(wb, `akurasi_naive_bayes_${tgl}.xlsx`);
}