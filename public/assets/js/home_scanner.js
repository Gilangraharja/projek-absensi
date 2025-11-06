// home_scanner.js - logic for scanning QR and capturing photo

const videoElement = document.getElementById('preview');
const captureButton = document.getElementById('capture-button');
const messageArea = document.getElementById('message-area');
const canvasElement = document.getElementById('photo-canvas');
const absensiTitle = document.getElementById('absensi-title');

let codeReader;
let selectedDeviceId;
let scannedKey = null;
// BASE_URL defined in footer.php

function showMessage(text, isError = false) {
    messageArea.textContent = text;
    messageArea.classList.remove('d-none', 'alert-danger', 'text-danger', 'alert-success', 'text-success');
    messageArea.classList.add('py-2', 'rounded');
    if (isError) {
        messageArea.classList.add('alert-danger');
    } else {
        messageArea.classList.add('alert-success');
    }
    messageArea.classList.remove('d-none');
}

function initScanner() {
    try {
        codeReader = new ZXing.BrowserQRCodeReader();

        codeReader.getVideoInputDevices()
            .then((videoInputDevices) => {
                if (videoInputDevices.length > 0) {
                    const labels = ['back', 'rear', 'environment', 'kamera belakang', 'belakang'];
                    let selected = videoInputDevices[0];
                    for (const d of videoInputDevices) {
                        const lbl = (d.label || '').toLowerCase();
                        if (labels.some(k => lbl.includes(k))) {
                            selected = d;
                            break;
                        }
                    }
                    selectedDeviceId = selected.deviceId;
                    startScan(selectedDeviceId);
                } else {
                    showMessage("Kamera tidak ditemukan.", true);
                }
            })
            .catch((err) => {
                console.error('Error saat mendapatkan perangkat video:', err);
                if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                    navigator.mediaDevices.getUserMedia({ video: true })
                        .then(stream => {
                            videoElement.srcObject = stream;
                            videoElement.play();
                            showMessage('Menggunakan kamera default. Arahkan QR ke kamera.', false);
                        })
                        .catch(e => {
                            console.error('getUserMedia fallback error:', e);
                            showMessage("Gagal mengakses kamera. Pastikan izin kamera diberikan dan akses lewat https atau localhost.", true);
                        });
                } else {
                    showMessage("Gagal mengakses kamera. Pastikan izin kamera diberikan.", true);
                }
            });

    } catch (error) {
        console.error('Error saat inisialisasi ZXing:', error);
        if (typeof ZXing === 'undefined') {
            showMessage("Library ZXing tidak ditemukan. Periksa koneksi internet atau path library.", true);
        } else {
            showMessage("Gagal memuat modul scanner. Coba refresh halaman.", true);
        }
    }
}

function startScan(deviceId) {
    if (!codeReader) {
        showMessage('Scanner belum siap.', true);
        return;
    }

    try {
        captureButton.classList.add('d-none');
        messageArea.classList.add('d-none');

        codeReader.decodeFromVideoDevice(deviceId, 'preview', (result, error) => {
            if (result) {
                scannedKey = result.text;
                // expose scanned key globally so filters can use it
                window.currentPersonalQr = scannedKey;
                absensiTitle.textContent = 'QR Code Terdeteksi!';
                captureButton.classList.remove('d-none');
                showMessage("QR Code berhasil dipindai! Silakan Ambil Foto.", false);

                try { codeReader.reset(); } catch(e) { /* ignore */ }

                // Decide: load rekap then open camera only if not checked-in today
                (async () => {
                    const bulan = (new Date()).getMonth() + 1;
                    const tahun = (new Date()).getFullYear();
                    // Fetch personal data
                    try {
                        const url = `${BASE_URL}absensi/rekap?qr_key=${encodeURIComponent(scannedKey)}&month=${bulan}&year=${tahun}`;
                        console.log('[startScan] fetching personal rekap', url);
                        const r = await fetch(url, { headers: {'X-Requested-With':'XMLHttpRequest'} });
                        const data = await r.json();
                        console.log('[startScan] personal rekap', data);

                        if (data && data.type === 'personal') {
                            // render rekap
                            renderPersonalRekap(data);

                            // check if there's an attendance for today
                            const todayStr = new Date().toISOString().slice(0,10); // YYYY-MM-DD
                            const hasToday = Array.isArray(data.items) && data.items.some(it => (it.tanggal && it.tanggal.startsWith(todayStr)) || (it.tanggal === todayStr));

                            if (!hasToday) {
                                // not checked-in yet: open camera modal for capture
                                if (typeof openCameraModal === 'function') {
                                    // small delay so UI updates first
                                    setTimeout(() => openCameraModal(), 300);
                                }
                            } else {
                                // already checked-in: show message and do not open camera
                                showMessage('Pegawai sudah absen hari ini. Menampilkan rekap.', false);
                            }
                        } else {
                            // no personal data, render message
                            const container = document.getElementById('rekap-list');
                            if (container) container.innerHTML = '<p class="text-center text-muted py-3">Data tidak ditemukan untuk pegawai ini.</p>';
                        }
                    } catch (e) {
                        console.error('Gagal mengambil rekap personal pada scan:', e);
                    }
                })();

                // When a QR is scanned, trigger any additional handlers
                try { if (typeof onQrScanned === 'function') onQrScanned(scannedKey); } catch(e){}
            }

            if (error && !(error instanceof ZXing.NotFoundException)) {
                console.warn('Scanner error:', error);
            }
        });
    } catch (e) {
        console.error('Error saat memulai scan:', e);
        showMessage('Gagal memulai pemindaian. Periksa konsol untuk detail dan pastikan situs berjalan di https atau localhost.', true);
    }
}

async function loadPersonalRekap(qrKey, month = (new Date()).getMonth() + 1, year = (new Date()).getFullYear()) {
    try {
        const url = `${BASE_URL}absensi/rekap?qr_key=${encodeURIComponent(qrKey)}&month=${month}&year=${year}`;
        console.log('[loadPersonalRekap] requesting', url);
        const res = await fetch(url, {headers: {'X-Requested-With':'XMLHttpRequest'}});
        const data = await res.json();
        console.log('[loadPersonalRekap] response', data);
        if (data && data.type === 'personal') {
            if (!data.items || data.items.length === 0) {
                const container = document.getElementById('rekap-list');
                if (container) container.innerHTML = '<p class="text-center text-muted py-3">Belum ada absensi untuk bulan ini.</p>';
                return;
            }
            renderPersonalRekap(data);
        } else {
            console.warn('[loadPersonalRekap] server did not return personal object:', data);
            const container = document.getElementById('rekap-list');
            if (container) container.innerHTML = '<p class="text-center text-muted py-3">Tidak ada data untuk pegawai ini pada bulan yang dipilih.</p>';
        }
    } catch (e) {
        console.error('Gagal memuat rekap personal:', e);
        const container = document.getElementById('rekap-list');
        if (container) container.innerHTML = '<p class="text-center text-danger py-3">Gagal memuat data. Cek koneksi atau server.</p>';
    }
}

function renderPersonalRekap(data) {
    const container = document.getElementById('rekap-list');
    if (!container) return;

    const itemsRaw = (data && data.items) ? data.items : [];
    if (!itemsRaw || itemsRaw.length === 0) {
        container.innerHTML = '<p class="text-center text-muted py-3">Belum ada absensi untuk bulan ini.</p>';
        return;
    }

    // Sort by tanggal desc, then waktu desc to get latest first
    const items = itemsRaw.slice().sort((a, b) => {
        const ta = a.tanggal || '';
        const tb = b.tanggal || '';
        if (ta === tb) return (b.waktu || '').localeCompare(a.waktu || '');
        return tb.localeCompare(ta);
    });

    // Limit to most recent entries (show top 10)
    const recent = items.slice(0, 10);

    // Header with Close button
    let html = `<div class="d-flex justify-content-between align-items-center mb-2">`;
    html += `<div class="small">Rekap Bulan Ini untuk <strong>${escapeHtml(data.pegawai.nama)}</strong></div>`;
    html += `<div><button id="btnCloseRekap" class="btn btn-sm btn-outline-secondary">Tutup</button></div>`;
    html += `</div>`;

    html += '<div style="max-height:300px; overflow:auto;">';
    recent.forEach(i => {
        const cls = (i.status === 'Masuk') ? 'bg-success bg-opacity-10' : (i.status === 'Pulang' ? 'bg-warning bg-opacity-10' : 'bg-light');
        const textClass = (i.status === 'Masuk') ? 'text-success' : 'text-warning';
        const tanggal = i.tanggal ? i.tanggal : '';
        html += `<div class="d-flex justify-content-between align-items-center py-2 border-bottom ${cls}">`;
        html += `<div><div class="fw-semibold">${escapeHtml(tanggal)}</div><div class="small text-muted"><span class="fw-bold ${textClass}">${escapeHtml(i.status)}</span> | ${escapeHtml(i.waktu || '')}</div></div>`;
        if (i.foto) {
            const photoUrl = i.foto.startsWith('http') ? i.foto : (BASE_URL + i.foto.replace(/^\//, ''));
            html += `<div><a href="${photoUrl}" target="_blank" class="small text-decoration-none">Lihat</a></div>`;
        }
        html += `</div>`;
    });
    html += '</div>';

    container.innerHTML = html;

    // Wire Close button
    const btn = document.getElementById('btnCloseRekap');
    if (btn) {
        btn.addEventListener('click', () => {
            window.currentPersonalQr = null;
            loadRekap();
        });
    }
}

// Ensure loadPersonalRekap is callable from other scripts
if (typeof window !== 'undefined') {
    window.loadPersonalRekap = loadPersonalRekap;
}

// Capture flow (modal is in DOM)
const modalEl = document.getElementById('modalAmbilGambar');
let modalInstance = null;
if (modalEl) modalInstance = new bootstrap.Modal(modalEl);
const videoCap = document.getElementById('videoCapture');
const canvasPrev = document.getElementById('canvasPreview');
const btnTakePhoto = document.getElementById('btnTakePhoto');
const btnRetry = document.getElementById('btnRetry');
const btnConfirm = document.getElementById('btnConfirm');
let stream;

function openCameraModal() {
    if (modalInstance) modalInstance.show();
    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
      .then(s => {
        stream = s; videoCap.srcObject = s; videoCap.play();
      })
      .catch(err => { alert('Gagal membuka kamera: ' + err); });
}

if (btnTakePhoto) btnTakePhoto.addEventListener('click', () => {
    if (!videoCap.videoWidth) return alert('Kamera belum siap');
    canvasPrev.width = videoCap.videoWidth; canvasPrev.height = videoCap.videoHeight;
    const ctx = canvasPrev.getContext('2d'); ctx.drawImage(videoCap, 0, 0, canvasPrev.width, canvasPrev.height);
    videoCap.classList.add('d-none'); canvasPrev.classList.remove('d-none'); btnTakePhoto.classList.add('d-none'); btnRetry.classList.remove('d-none'); btnConfirm.classList.remove('d-none');
});

if (btnRetry) btnRetry.addEventListener('click', () => {
    canvasPrev.classList.add('d-none'); videoCap.classList.remove('d-none'); btnTakePhoto.classList.remove('d-none'); btnRetry.classList.add('d-none'); btnConfirm.classList.add('d-none');
});

if (btnConfirm) btnConfirm.addEventListener('click', () => {
    if (!scannedKey) { alert('QR belum tersedia. Lakukan scan terlebih dahulu.'); console.warn('Attempt to send but scannedKey is empty'); return; }

    let photoData = null;
    if (!canvasPrev.classList.contains('d-none')) { photoData = canvasPrev.toDataURL('image/jpeg', 0.9); }
    else {
      try {
        const vp = videoCap; const tmpCanvas = document.createElement('canvas'); tmpCanvas.width = vp.videoWidth || 640; tmpCanvas.height = vp.videoHeight || 480; tmpCanvas.getContext('2d').drawImage(vp, 0, 0, tmpCanvas.width, tmpCanvas.height); photoData = tmpCanvas.toDataURL('image/jpeg', 0.9);
      } catch (e) { console.error('Fallback capture failed', e); }
    }

    if (!photoData || photoData.length < 1000) { alert('Foto tidak tersedia atau terlalu kecil. Ambil ulang foto.'); console.warn('photoData too small or empty', photoData); return; }

    const payload = { qr_key: scannedKey, photo_data: photoData };
    console.log('Sending absensi payload:', payload);

    fetch(BASE_URL + 'absensi/process', { method: 'POST', headers: {'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}, body: JSON.stringify(payload) })
    .then(r => r.json())
    .then(res => {
      alert(res.message || 'Upload selesai');
      if (modalInstance) modalInstance.hide();
      if (stream) stream.getTracks().forEach(t => t.stop());
      canvasPrev.classList.add('d-none'); videoCap.classList.remove('d-none'); btnTakePhoto.classList.remove('d-none'); btnRetry.classList.add('d-none'); btnConfirm.classList.add('d-none');
      scannedKey = null;
      // Optionally reload to update rekap
      setTimeout(() => location.reload(), 1200);
    })
    .catch(e => { alert('Gagal mengirim foto: ' + e); console.error('Send error', e); });
});

if (modalEl) modalEl.addEventListener('hidden.bs.modal', () => { if (stream) stream.getTracks().forEach(t => t.stop()); });

// Capture button opens modal
if (captureButton) captureButton.addEventListener('click', e => { e.preventDefault(); if (!scannedKey) { alert('QR belum dipindai. Scan terlebih dahulu.'); return; } openCameraModal(); });

window.addEventListener('load', initScanner);

// Filters listeners
const filterBulan = document.getElementById('filter-bulan');
const filterTahun = document.getElementById('filter-tahun');
if (filterBulan) filterBulan.addEventListener('change', () => { if (typeof handleFilterChange === 'function') handleFilterChange(); });
if (filterTahun) filterTahun.addEventListener('change', () => { if (typeof handleFilterChange === 'function') handleFilterChange(); });

// Hook filters to reload either global rekap or personal rekap
const fb = document.getElementById('filter-bulan');
const ft = document.getElementById('filter-tahun');
if (fb) fb.addEventListener('change', () => {
    if (window.currentPersonalQr) loadPersonalRekap(window.currentPersonalQr, fb.value, ft ? ft.value : (new Date()).getFullYear());
    else loadRekap();
});
if (ft) ft.addEventListener('change', () => {
    if (window.currentPersonalQr) loadPersonalRekap(window.currentPersonalQr, fb ? fb.value : (new Date()).getMonth()+1, ft.value);
    else loadRekap();
});
