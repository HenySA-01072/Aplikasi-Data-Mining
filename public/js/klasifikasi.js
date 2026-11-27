/* ============================================================
   klasifikasi.js  —  FIXED VERSION
   Perbaikan:
   1. badgeHTML() mengenali KEDUA varian nama "Melanjutkan Study" & "Melanjutkan Studi"
   2. fetchMetrics() sekarang mengupdate badge akurasi + sesi-info-bar
   3. Badge akurasi ditampilkan/disembunyikan dengan class Tailwind 'hidden'
   ============================================================ */

'use strict';

// ── State ────────────────────────────────────────────────────
let currentPage   = 1;
let searchTimeout = null;

// ── Helpers ──────────────────────────────────────────────────

function debounceSearch() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => fetchData(1), 400);
}

function onSesiChange() {
    fetchMetrics();
    fetchData(1);
}

function changePage(dir) {
    fetchData(currentPage + dir);
}

// ── Metrics ──────────────────────────────────────────────────

function fetchMetrics() {
    const sesiId = document.getElementById('sel-sesi').value;

    fetch(`${METRICS_URL}?sesi_id=${sesiId}`, {
        headers: { 'X-CSRF-TOKEN': CSRF, Accept: 'application/json' },
    })
        .then((r) => r.json())
        .then((res) => {
            if (!res.success) return;
            const m = res.metrics;

            // Update metric cards
            document.getElementById('m-total').textContent          = m.total;
            document.getElementById('m-bekerja').textContent        = m.bekerja;
            document.getElementById('m-studi').textContent          = m.studi;
            document.getElementById('m-menganggur').textContent     = m.menganggur;
            document.getElementById('m-bekerja-pct').textContent    = `${m.pct_bekerja}% dari total`;
            document.getElementById('m-studi-pct').textContent      = `${m.pct_studi}% dari total`;
            document.getElementById('m-menganggur-pct').textContent = `${m.pct_menganggur}% dari total`;
            document.getElementById('badge-training').textContent   = m.training;
            document.getElementById('badge-testing').textContent    = m.total;

            // ── FIX 1: Update badge akurasi ──────────────────
            const akurasiWrap = document.getElementById('badge-akurasi-wrap');
            const akurasiEl   = document.getElementById('badge-akurasi');
            if (akurasiEl) {
                if (m.akurasi !== null && m.akurasi !== undefined) {
                    akurasiEl.textContent = parseFloat(m.akurasi).toFixed(2) + '%';
                    if (akurasiWrap) akurasiWrap.classList.remove('hidden');
                } else {
                    akurasiEl.textContent = '-';
                    if (akurasiWrap) akurasiWrap.classList.add('hidden');
                }
            }

            // ── FIX 2: Update info "dijalankan oleh" ─────────
            if (res.sesi_info && typeof window.onSesiInfoLoaded === 'function') {
                window.onSesiInfoLoaded(res.sesi_info);
            }
        })
        .catch(console.error);
}

// ── Table Data ────────────────────────────────────────────────

function fetchData(page) {
    currentPage = page ?? currentPage;

    const sesiId = document.getElementById('sel-sesi').value;
    const search = document.getElementById('inp-search').value;
    const kelas  = document.getElementById('sel-kelas').value;
    const hasil  = document.getElementById('sel-hasil').value;

    updateDlBar(kelas, hasil);

    const params = new URLSearchParams({
        sesi_id: sesiId,
        page:    currentPage,
        search,
        kelas,
        hasil,
    });

    document.getElementById('tabel-body').innerHTML =
        '<tr><td colspan="5" style="text-align:center;padding:2.5rem;color:#c4a0b4;">Memuat data…</td></tr>';

    fetch(`${BASE_URL}?${params.toString()}`, {
        headers: { 'X-CSRF-TOKEN': CSRF, Accept: 'application/json' },
    })
        .then((r) => r.json())
        .then((res) => {
            if (!res.success) return;
            renderTable(res);
        })
        .catch(console.error);
}

// ── Render ────────────────────────────────────────────────────

function renderTable(res) {
    const tbody = document.getElementById('tabel-body');

    if (!res.data.length) {
        tbody.innerHTML =
            '<tr><td colspan="5" style="text-align:center;padding:2.5rem;color:#c4a0b4;">Tidak ada data ditemukan.</td></tr>';
    } else {
        tbody.innerHTML = res.data
            .map(
                (r) => `
                <tr>
                    <td style="color:#c4a0b4;font-size:11px;">${r.no}</td>
                    <td style="font-family:monospace;font-size:11px;color:#9d1550;">${r.nisn}</td>
                    <td style="color:#4a0020;">${r.nama_sw}</td>
                    <td><span class="tag-kelas">${r.kelas}</span></td>
                    <td>${badgeHTML(r.nama_hasil)}</td>
                </tr>`
            )
            .join('');
    }

    lucide.createIcons();

    const from = res.from ?? 0;
    const to   = res.to   ?? 0;
    document.getElementById('pag-info').textContent =
        `Menampilkan ${from}–${to} dari ${res.total} data`;

    document.getElementById('btn-prev').disabled = currentPage <= 1;
    document.getElementById('btn-next').disabled = currentPage >= res.last_page;

    const numsEl = document.getElementById('pag-nums');
    numsEl.innerHTML = '';
    for (let p = 1; p <= res.last_page; p++) {
        const btn = document.createElement('button');
        btn.className = `page-btn${p === currentPage ? ' active' : ''}`;
        btn.textContent = p;
        btn.onclick = () => fetchData(p);
        numsEl.appendChild(btn);
    }
}

/**
 * FIX 3: Mengenali KEDUA varian nama hasil dari DB:
 *   - "Melanjutkan Study"  (nama di DB / controller)
 *   - "Melanjutkan Studi"  (nama di filter dropdown blade)
 * Sebelumnya hanya "Melanjutkan Studi" yang dikenali, sehingga
 * semua baris "Melanjutkan Study" jatuh ke badge Menganggur (default).
 */
function badgeHTML(hasil) {
    if (!hasil) return '-';

    const lower = hasil.toLowerCase().trim();

    if (lower === 'bekerja') {
        return `<span class="badge-bekerja">
                    <i data-lucide="briefcase" style="width:11px;height:11px;"></i> Bekerja
                </span>`;
    }

    // Cocokkan kedua varian: "melanjutkan study" & "melanjutkan studi"
    if (lower === 'melanjutkan study' || lower === 'melanjutkan studi') {
        return `<span class="badge-studi">
                    <i data-lucide="graduation-cap" style="width:11px;height:11px;"></i> Melanjutkan Studi
                </span>`;
    }

    // Default: Menganggur
    return `<span class="badge-menganggur">
                <i data-lucide="user-x" style="width:11px;height:11px;"></i> Menganggur
            </span>`;
}

// ── Download Bar ──────────────────────────────────────────────

function updateDlBar(kelas, hasil) {
    const bar  = document.getElementById('dl-bar');
    const info = document.getElementById('dl-bar-info');

    bar.classList.remove('hidden');

    if (kelas || hasil) {
        info.innerHTML =
            'Filter aktif: ' +
            (kelas ? `kelas <strong>${kelas}</strong>` : 'semua kelas') +
            (hasil ? `, hasil <strong>${hasil}</strong>` : ', semua hasil');
    } else {
        info.innerHTML = 'Mengunduh <strong>semua data</strong> pada sesi ini';
    }
}

// ── Download Excel ────────────────────────────────────────────

function doDownload() {
    const sesiId = document.getElementById('sel-sesi').value;
    const search = document.getElementById('inp-search').value;
    const kelas  = document.getElementById('sel-kelas').value;
    const hasil  = document.getElementById('sel-hasil').value;

    const params = new URLSearchParams({
        sesi_id:  sesiId,
        page:     1,
        per_page: 9999,
        search,
        kelas,
        hasil,
    });

    const btnUnduh  = document.querySelector('#dl-bar .dl-btn');
    const labelAsli = btnUnduh ? btnUnduh.innerHTML : null;
    if (btnUnduh) btnUnduh.innerHTML = '<i data-lucide="loader" style="width:14px;height:14px;"></i> Menyiapkan…';

    fetch(`${BASE_URL}?${params.toString()}`, {
        headers: { 'X-CSRF-TOKEN': CSRF, Accept: 'application/json' },
    })
        .then((r) => r.json())
        .then((res) => {
            if (btnUnduh && labelAsli) btnUnduh.innerHTML = labelAsli;
            if (!res.success || !res.data.length) return;

            const rows = res.data.map((r) => ({
                'No'               : r.no,
                'NISN'             : r.nisn,
                'Nama Siswa'       : r.nama_sw,
                'Kelas'            : r.kelas,
                'Hasil Klasifikasi': r.nama_hasil,
            }));

            const ws = XLSX.utils.json_to_sheet(rows);
            ws['!cols'] = [
                { wch: 5  },
                { wch: 14 },
                { wch: 35 },
                { wch: 14 },
                { wch: 22 },
            ];

            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Hasil Klasifikasi');

            const k = kelas || 'semua-kelas';
            const h = hasil || 'semua-hasil';
            XLSX.writeFile(wb, `hasil_klasifikasi_sesi${sesiId}_${k}_${h}.xlsx`);
        })
        .catch((err) => {
            if (btnUnduh && labelAsli) btnUnduh.innerHTML = labelAsli;
            console.error(err);
        });
}

// ── Chart Bar Heights ─────────────────────────────────────────

function initChartBars() {
    document.querySelectorAll('.chart-bar[data-height]').forEach((el) => {
        el.style.height = el.dataset.height + 'px';
    });
}

// ── Init ──────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    lucide.createIcons();
    initChartBars();
    // Tampilkan download bar sejak awal
    const kelas = document.getElementById('sel-kelas').value;
    const hasil = document.getElementById('sel-hasil').value;
    updateDlBar(kelas, hasil);
    fetchData(1);
});