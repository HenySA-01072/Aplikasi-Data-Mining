{{-- resources/views/admin/_section_upload.blade.php --}}

<div class="nb-section is-visible" id="sec1">
    <div class="nb-card">
        <div class="nb-card-head">
            <div class="nb-card-icon blue">📂</div>
            <div>
                <div class="nb-card-title">Upload Dataset</div>
                <div class="nb-card-sub">Format CSV / XLSX dengan header. Kolom terakhir = label kelas.</div>
            </div>
        </div>

        <div class="nb-upload-grid">
            {{-- Training --}}
            <div>
                <div class="nb-upload-label">📊 Data Training</div>
                <div class="nb-upload-zone" id="trainZone">
                    <input type="file" id="trainFile" accept=".csv,.xlsx,.xls">
                    <div class="nb-zone-icon">🗄️</div>
                    <div class="nb-zone-label">Klik atau Drag &amp; Drop</div>
                    <div class="nb-zone-hint">CSV / XLSX · Kolom terakhir = Kelas</div>
                    <div class="nb-zone-status" id="trainStatus"></div>
                </div>
                <div id="trainResetWrap" style="display:none; margin-top:8px; text-align:center;">
                    <button class="nb-btn danger" onclick="resetTraining()">🗑️ Hapus & Upload Ulang</button>
                </div>
            </div>

            {{-- Testing --}}
            <div>
                <div class="nb-upload-label">🔍 Data Testing</div>
                <div class="nb-upload-zone" id="testZone">
                    <input type="file" id="testFile" accept=".csv,.xlsx,.xls">
                    <div class="nb-zone-icon">🔬</div>
                    <div class="nb-zone-label">Klik atau Drag &amp; Drop</div>
                    <div class="nb-zone-hint">CSV / XLSX · Tanpa kolom kelas</div>
                    <div class="nb-zone-status" id="testStatus"></div>
                </div>
                <div id="testResetWrap" style="display:none; margin-top:8px; text-align:center;">
                    <button class="nb-btn danger" onclick="resetTesting()">🗑️ Hapus & Upload Ulang</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Preview --}}
    <div id="previewSection" style="display:none">
        <div class="nb-card">
            <div class="nb-card-head">
                <div class="nb-card-icon green">📋</div>
                <div>
                    <div class="nb-card-title">Preview Data Training</div>
                    <div class="nb-card-sub" id="trainInfo"></div>
                </div>
            </div>
            <div class="nb-table-wrap" id="trainPreview"></div>
        </div>

        <div class="nb-card">
            <div class="nb-card-head">
                <div class="nb-card-icon purple">🔍</div>
                <div>
                    <div class="nb-card-title">Preview Data Testing</div>
                    <div class="nb-card-sub" id="testInfo"></div>
                </div>
            </div>
            <div class="nb-table-wrap" id="testPreview"></div>
        </div>

        <div class="nb-btn-center">
            <button class="nb-btn primary" id="btnProcess" onclick="runNaiveBayes()" disabled>
                ⚡ Proses Naive Bayes
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>

    // ── Flag status — menentukan tombol proses aktif atau tidak ──────────
    let trainingReady = false;
    let testingReady  = false;

    // ── Cek kedua data saat halaman dimuat ───────────────────────────────
    document.addEventListener('DOMContentLoaded', async () => {
        await checkTrainingDB();
        await checkTestingDB();
        checkCanProcess();
    });

    // ── Cek data training di DB ───────────────────────────────────────────
    async function checkTrainingDB() {
        try {
            const res  = await fetch(PREVIEW_TRAINING_URL);
            const data = await res.json();

            if (data.count > 0) {
                trainingReady     = true;
                VERSI_TRAINING_ID = data.versi_id ?? null;

                // ✅ Isi variabel JS untuk perhitungan Naive Bayes
                trainData    = data.all_data;
                trainHeaders = data.headers;

                lockTrainingUpload(data.count);
                renderPreview('trainPreview', data.preview);

                document.getElementById('trainInfo').textContent =
                    `${data.count} baris tersimpan di database · Menampilkan 5 data pertama`;
                document.getElementById('previewSection').style.display = 'block';
            }
        } catch (err) {
            console.error('Gagal cek training DB:', err);
        }
    }

    // ── Cek data testing di DB ────────────────────────────────────────────
    async function checkTestingDB() {
        try {
            const res  = await fetch(CHECK_TESTING_URL);
            const data = await res.json();

            if (data.count > 0) {
                testingReady = true;

                // ✅ Isi variabel JS untuk perhitungan Naive Bayes
                testData    = data.all_data;
                testHeaders = data.headers;

                lockTestingUpload(data.count);
                renderPreview('testPreview', data.preview);

                document.getElementById('testInfo').textContent =
                    `${data.count} baris tersimpan di database · Menampilkan 5 data terbaru`;
                document.getElementById('previewSection').style.display = 'block';
            }
        } catch (err) {
            console.error('Gagal cek testing DB:', err);
        }
    }

    // ── Aktifkan tombol proses berdasarkan flag ───────────────────────────
    function checkCanProcess() {
        if (trainingReady && testingReady) {
            document.getElementById('previewSection').style.display = 'block';
            document.getElementById('btnProcess').disabled = false;
        } else {
            document.getElementById('btnProcess').disabled = true;
        }
    }

    // ── Kunci upload training ─────────────────────────────────────────────
    function lockTrainingUpload(count) {
        const statusEl = document.getElementById('trainStatus');
        const input    = document.getElementById('trainFile');
        const zone     = document.getElementById('trainZone');

        setStatus(statusEl, 'success', `✅ Data training sudah ada · ${count} baris di database`);
        input.disabled     = true;
        zone.style.opacity = '0.6';
        zone.style.cursor  = 'not-allowed';
        document.getElementById('trainResetWrap').style.display = 'block';
    }

    // ── Kunci upload testing ──────────────────────────────────────────────
    function lockTestingUpload(count) {
        const statusEl = document.getElementById('testStatus');
        const input    = document.getElementById('testFile');
        const zone     = document.getElementById('testZone');

        setStatus(statusEl, 'success', `✅ Data testing sudah ada · ${count} baris di database`);
        input.disabled     = true;
        zone.style.opacity = '0.6';
        zone.style.cursor  = 'not-allowed';
        document.getElementById('testResetWrap').style.display = 'block';
    }

    // ── Reset data training ───────────────────────────────────────────────
    async function resetTraining() {
        if (!confirm('Yakin ingin menghapus semua data training?')) return;

        try {
            const res  = await fetch(RESET_TRAINING_URL, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': CSRF },
            });
            const data = await res.json();

            if (data.success) {
                trainingReady = false;
                trainData     = [];
                trainHeaders  = [];

                const input = document.getElementById('trainFile');
                const zone  = document.getElementById('trainZone');

                setStatus(document.getElementById('trainStatus'), '', '');
                input.disabled     = false;
                input.value        = '';
                zone.style.opacity = '1';
                zone.style.cursor  = 'pointer';

                document.getElementById('trainResetWrap').style.display = 'none';
                document.getElementById('trainInfo').textContent        = '';
                document.getElementById('trainPreview').innerHTML       = '';

                checkCanProcess();
                alert('✅ Data training berhasil dihapus. Silakan upload ulang.');
            }
        } catch (err) {
            alert('❌ Koneksi gagal.');
        }
    }

    // ── Reset data testing ────────────────────────────────────────────────
    async function resetTesting() {
        if (!confirm('Yakin ingin menghapus semua data testing?')) return;

        try {
            const res  = await fetch(RESET_TESTING_URL, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': CSRF },
            });
            const data = await res.json();

            if (data.success) {
                testingReady = false;
                testData     = [];
                testHeaders  = [];

                const input = document.getElementById('testFile');
                const zone  = document.getElementById('testZone');

                setStatus(document.getElementById('testStatus'), '', '');
                input.disabled     = false;
                input.value        = '';
                zone.style.opacity = '1';
                zone.style.cursor  = 'pointer';

                document.getElementById('testResetWrap').style.display = 'none';
                document.getElementById('testInfo').textContent        = '';
                document.getElementById('testPreview').innerHTML       = '';

                checkCanProcess();
                alert('✅ Data testing berhasil dihapus. Silakan upload ulang.');
            }
        } catch (err) {
            alert('❌ Koneksi gagal.');
        }
    }

    // ── Upload training ───────────────────────────────────────────────────
    document.getElementById('trainFile').addEventListener('change', function () {
        uploadDataset(this, 'training', 'trainStatus', 'trainInfo', 'trainPreview');
    });

    // ── Upload testing ────────────────────────────────────────────────────
    document.getElementById('testFile').addEventListener('change', function () {
        uploadDataset(this, 'testing', 'testStatus', 'testInfo', 'testPreview');
    });

    // ── Drag & Drop ───────────────────────────────────────────────────────
    ['trainZone', 'testZone'].forEach(zoneId => {
        const zone    = document.getElementById(zoneId);
        const inputId = zoneId === 'trainZone' ? 'trainFile' : 'testFile';

        zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('drag-over'); });
        zone.addEventListener('dragleave', () => zone.classList.remove('drag-over'));
        zone.addEventListener('drop', e => {
            e.preventDefault();
            zone.classList.remove('drag-over');
            const input = document.getElementById(inputId);
            if (input.disabled) return;
            input.files = e.dataTransfer.files;
            input.dispatchEvent(new Event('change'));
        });
    });

    // ── Upload dataset → simpan ke database ──────────────────────────────
    async function uploadDataset(input, type, statusId, infoId, previewId) {
        if (!input.files.length) return;

        const file     = input.files[0];
        const statusEl = document.getElementById(statusId);

        setStatus(statusEl, 'loading', '⏳ Mengupload...');

        const formData = new FormData();
        formData.append('file', file);

        const url = type === 'training' ? UPLOAD_TRAINING_URL : UPLOAD_TESTING_URL;

        try {
            const res  = await fetch(url, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF },
                body: formData,
            });

            const data = await res.json();

            if (data.success) {
                setStatus(statusEl, 'success',
                    `✅ ${data.total_rows} baris ditambahkan · Total DB: ${data.total_all_rows} baris`);
                document.getElementById(infoId).textContent =
                    `${data.total_rows} baris · Total di database: ${data.total_all_rows} baris · Menampilkan 5 data pertama`;
                renderPreview(previewId, data.preview);
                document.getElementById('previewSection').style.display = 'block';

                if (type === 'training') {
                    trainingReady    = true;
                    VERSI_TRAINING_ID = data.versi_id ?? null;
                    lockTrainingUpload(data.total_all_rows);
                    await checkTrainingDB();
                } else {
                    testingReady = true;
                    lockTestingUpload(data.total_all_rows);
                    // ✅ Setelah upload, ambil all_data dari DB untuk variabel JS
                    await checkTestingDB();
                }

                checkCanProcess();
            } else {
                if (data.message && data.message.includes('Kolom tidak lengkap')) {
                    setStatus(statusEl, 'error', '❌ Kolom tidak lengkap, cek kembali file Anda.');
                } else {
                    setStatus(statusEl, 'error', '❌ Gagal memproses file, cek kembali.');
                }
                console.error('Detail error:', data.message);
            }
        } catch (err) {
            setStatus(statusEl, 'error', '❌ Gagal memproses file, cek kembali.');
            console.error('Fetch error:', err);
        }
    }

    // ── Render tabel preview dari array objek ─────────────────────────────
    function renderPreview(containerId, rows) {
        if (!rows || !rows.length) return;

        const keys = Object.keys(rows[0]).filter(k => !['created_at', 'updated_at', 'id'].includes(k));
        let html = '<table class="nb-table"><thead><tr>';
        keys.forEach(k => { html += `<th>${k}</th>`; });
        html += '</tr></thead><tbody>';

        rows.forEach(row => {
            html += '<tr>';
            keys.forEach(k => { html += `<td>${row[k] ?? '-'}</td>`; });
            html += '</tr>';
        });

        html += '</tbody></table>';
        document.getElementById(containerId).innerHTML = html;
    }

    // ── Helper status ──────────────────────────────────────────────────────
    function setStatus(el, type, msg) {
        el.className   = 'nb-zone-status ' + type;
        el.textContent = msg;
    }

    // SIMPAN_PRIOR_URL, PROSES_URL, SIMPAN_URL, VERSI_TRAINING_ID
    // didefinisikan di proses_naive_bayes.blade.php agar urutan load terjamin

    // ── Reset tampilan testing setelah simpan berhasil ────────────────────
    function resetTestingUI() {
        testingReady = false;

        const input = document.getElementById('testFile');
        const zone  = document.getElementById('testZone');

        setStatus(document.getElementById('testStatus'), '', '');
        input.disabled     = false;
        input.value        = '';
        zone.style.opacity = '1';
        zone.style.cursor  = 'pointer';

        document.getElementById('testResetWrap').style.display = 'none';
        document.getElementById('testInfo').textContent        = '';
        document.getElementById('testPreview').innerHTML       = '';

        // Sembunyikan preview section dan nonaktifkan tombol proses
        document.getElementById('previewSection').style.display = 'none';
        document.getElementById('btnProcess').disabled = true;

        checkCanProcess();
    }
</script>
@endpush