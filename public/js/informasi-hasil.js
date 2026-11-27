/* =====================================================
   informasi-hasil.js
   ===================================================== */

let currentPage  = 1;
let debounceTimer = null;

const sesiIdMeta   = document.querySelector('meta[name="sesi-terpilih-id"]');
const routeDataMeta = document.querySelector('meta[name="route-data"]');

let currentSesiId = sesiIdMeta ? sesiIdMeta.getAttribute('content') : null;
const routeData   = routeDataMeta ? routeDataMeta.getAttribute('content') : '/admin/informasi-hasil/data';

/* ── DROPDOWN SESI ── */
function toggleDrop() {
    const list    = document.getElementById('sesiDropList');
    const chevron = document.getElementById('sesiChevron');
    const isOpen  = list.classList.toggle('open');
    chevron.style.transform = isOpen ? 'rotate(180deg)' : 'rotate(0deg)';
    if (isOpen) {
        const input = document.getElementById('sesiSearch');
        if (input) input.focus();
    }
}

function filterSesi(keyword) {
    const items = document.querySelectorAll('#sesiItems .sesi-item');
    const kw    = keyword.toLowerCase();
    items.forEach(item => {
        const label = (item.dataset.label || '').toLowerCase();
        item.style.display = label.includes(kw) ? '' : 'none';
    });
}

function selectSesi(el) {
    document.querySelectorAll('#sesiItems .sesi-item').forEach(i => i.classList.remove('selected'));
    el.classList.add('selected');

    const id       = el.dataset.id;
    const isNewest = el.dataset.newest === '1';
    const date     = el.querySelector('.sesi-item-date').textContent.trim();
    const count    = el.querySelector('.sesi-item-count').textContent.trim();

    const labelWrap = document.getElementById('sesiDropLabel');
    // ← FIXED: warna teks gelap, bukan putih
    labelWrap.innerHTML = `
        <span class="sesi-badge">#${id}</span>
        <span style="color:#3b0018;font-weight:600;font-size:14px">${date} · ${count}</span>
        ${isNewest ? '<span class="sesi-tag-baru">terbaru</span>' : ''}
    `;

    document.getElementById('sesiDropList').classList.remove('open');
    document.getElementById('sesiChevron').style.transform = 'rotate(0deg)';

    currentSesiId = id;
    loadData(1);
}

document.addEventListener('click', function (e) {
    const wrap = document.getElementById('sesiDropdownWrap');
    if (wrap && !wrap.contains(e.target)) {
        document.getElementById('sesiDropList').classList.remove('open');
        document.getElementById('sesiChevron').style.transform = 'rotate(0deg)';
    }
});

/* ── LOAD DATA (AJAX) ── */
function loadData(page) {
    currentPage = page || 1;

    if (!currentSesiId) {
        renderEmpty('Belum ada sesi perhitungan.');
        return;
    }

    const search = (document.getElementById('filterSearch')?.value || '').trim();
    const kelas  = document.getElementById('filterKelas')?.value  || '';
    const hasil  = document.getElementById('filterHasil')?.value  || '';

    const params = new URLSearchParams({
        sesi_id: currentSesiId,
        page   : currentPage,
        search,
        kelas,
        hasil,
    });

    document.getElementById('tabelBody').innerHTML = `
        <tr>
            <td colspan="5" style="text-align:center;padding:3rem;color:#b07090;font-size:14px">
                Memuat data...
            </td>
        </tr>`;

    fetch(`${routeData}?${params.toString()}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.json();
    })
    .then(json => {
        if (!json.success) { renderEmpty('Gagal memuat data.'); return; }
        renderTable(json.data);
        renderPagination(json);
        renderInfo(json);
    })
    .catch(err => {
        console.error('loadData error:', err);
        renderEmpty('Terjadi kesalahan saat memuat data.');
    });
}

function debounceLoad() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => loadData(1), 400);
}

/* ── RENDER TABEL ── */
function renderTable(rows) {
    const tbody = document.getElementById('tabelBody');
    if (!rows || rows.length === 0) {
        renderEmpty('Tidak ada data yang cocok.');
        return;
    }
    tbody.innerHTML = rows.map(r => `
        <tr>
            <td class="no-col">${r.no}</td>
            <td style="color:#3b0018;font-weight:500">${r.nisn}</td>
            <td style="color:#3b0018">${r.nama_sw}</td>
            <td style="color:#5a1530">${r.kelas}</td>
            <td>${pillHasil(r.nama_hasil)}</td>
        </tr>
    `).join('');
}

function renderEmpty(msg) {
    document.getElementById('tabelBody').innerHTML = `
        <tr>
            <td colspan="5" style="text-align:center;padding:3rem;color:#b07090;font-size:14px">
                ${msg}
            </td>
        </tr>`;
    document.getElementById('paginationInfo').textContent = '-';
    document.getElementById('paginationBtns').innerHTML   = '';
}

function pillHasil(val) {
    if (!val) return '-';
    const map = {
        'bekerja'           : 'pill-bekerja',
        'melanjutkan study' : 'pill-melanjutkan',
        'menganggur'        : 'pill-menganggur',
    };
    const cls = map[val.toLowerCase()] || '';
    return `<span class="pill ${cls}">${val}</span>`;
}

/* ── RENDER PAGINATION ── */
function renderPagination(json) {
    const { current_page, last_page } = json;
    const wrap = document.getElementById('paginationBtns');
    if (last_page <= 1) { wrap.innerHTML = ''; return; }

    let html = `<button class="page-btn" onclick="loadData(${current_page - 1})" ${current_page <= 1 ? 'disabled' : ''}>‹</button>`;

    const start = Math.max(1, current_page - 2);
    const end   = Math.min(last_page, current_page + 2);

    if (start > 1) html += `<button class="page-btn" onclick="loadData(1)">1</button>${start > 2 ? '<span style="color:#b07090;padding:0 4px">…</span>' : ''}`;

    for (let p = start; p <= end; p++) {
        html += `<button class="page-btn ${p === current_page ? 'active' : ''}" onclick="loadData(${p})">${p}</button>`;
    }

    if (end < last_page) html += `${end < last_page - 1 ? '<span style="color:#b07090;padding:0 4px">…</span>' : ''}<button class="page-btn" onclick="loadData(${last_page})">${last_page}</button>`;

    html += `<button class="page-btn" onclick="loadData(${current_page + 1})" ${current_page >= last_page ? 'disabled' : ''}>›</button>`;
    wrap.innerHTML = html;
}

function renderInfo(json) {
    const info = document.getElementById('paginationInfo');
    if (!json.from) { info.textContent = 'Tidak ada data'; return; }
    info.textContent = `Menampilkan ${json.from}–${json.to} dari ${json.total} data`;
}

/* ── INIT ── */
document.addEventListener('DOMContentLoaded', () => {
    loadData(1);
});