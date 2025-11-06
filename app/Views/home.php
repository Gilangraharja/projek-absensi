<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <!-- Bootstrap CSS (lokal: public/assets/boostrap5/) -->
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap5/css/bootstrap.css') ?>">

    <!-- Konfigurasi Font Inter -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }
        /* kecilkan ukuran video container agar sesuai layout bootstrap */
        #preview { width: 100%; height: auto; transform: scaleX(-1); }
    </style>

    <!-- Library ZXing-JS untuk QR Code Scanning -->
    <script src="https://unpkg.com/@zxing/library@latest/umd/index.min.js"></script>
</head>
<body>
    <?= $this->include('home/header') ?>

    <!-- CONTENT AREA -->
    <main class="container my-4">
        <div class="row g-4">
            <?= $this->include('home/petunjuk') ?>
            <?= $this->include('home/scanner') ?>
            <?= $this->include('home/rekap') ?>
        </div>
    </main>

    <?= $this->include('home/modal_capture') ?>

    <?= $this->include('home/footer') ?>

    <!-- Bootstrap JS (lokal) -->
    <script src="<?= base_url('assets/bootstrap5/js/bootstrap.bundle.js') ?>"></script>
    <!-- JAVASCRIPT: LOGIKA SCANNER DAN FOTO -->
    <script>
        const videoElement = document.getElementById('preview');
        const captureButton = document.getElementById('capture-button');
        const messageArea = document.getElementById('message-area');
        const canvasElement = document.getElementById('photo-canvas');
        const absensiTitle = document.getElementById('absensi-title');
        
        let codeReader;
        let selectedDeviceId;
        let scannedKey = null;
        const BASE_URL = '<?= base_url() ?>'; // Mendapatkan base URL CI4

        // Fungsi untuk menampilkan pesan status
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

        // --- 1. INISIALISASI SCANNER ---
        function initScanner() {
            try {
                codeReader = new ZXing.BrowserQRCodeReader();

                codeReader.getVideoInputDevices()
                    .then((videoInputDevices) => {
                        if (videoInputDevices.length > 0) {
                            // Pilih kamera yang kemungkinan adalah kamera belakang (cek beberapa kata kunci)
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
                        // Jika listVideoInputDevices gagal, coba fallback ke navigator.mediaDevices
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

        // --- 2. MULAI SCANNING ---
        function startScan(deviceId) {
            if (!codeReader) {
                showMessage('Scanner belum siap.', true);
                return;
            }

            try {
                // Pastikan tombol dan pesan diatur ulang
                captureButton.classList.add('d-none');
                messageArea.classList.add('d-none');

                codeReader.decodeFromVideoDevice(deviceId, 'preview', (result, error) => {
                    if (result) {
                        // QR Code terdeteksi!
                        scannedKey = result.text;
                        absensiTitle.textContent = 'QR Code Terdeteksi!';
                        captureButton.classList.remove('d-none');
                        showMessage("QR Code berhasil dipindai! Silakan Ambil Foto.", false);

                        // Stop scanning setelah berhasil (penting!)
                        try { codeReader.reset(); } catch(e) { /* ignore */ }

                        // Set global and try to load personal rekap immediately
                        try {
                            window.currentPersonalQr = scannedKey;
                            if (typeof loadPersonalRekap === 'function') {
                                const bulan = document.getElementById('filter-bulan') ? document.getElementById('filter-bulan').value : (new Date()).getMonth()+1;
                                const tahun = document.getElementById('filter-tahun') ? document.getElementById('filter-tahun').value : (new Date()).getFullYear();
                                loadPersonalRekap(scannedKey, bulan, tahun);
                            }
                        } catch (e) {
                            console.warn('Tidak dapat memuat rekap personal otomatis:', e);
                        }
                    }

                    // Non-fatal errors like NotFoundException are expected while scanning
                    if (error && !(error instanceof ZXing.NotFoundException)) {
                        console.warn('Scanner error:', error);
                    }
                });
            } catch (e) {
                console.error('Error saat memulai scan:', e);
                showMessage('Gagal memulai pemindaian. Periksa konsol untuk detail dan pastikan situs berjalan di https atau localhost.', true);
            }
        }

        // --- 3. LOGIKA AMBIL FOTO DAN KIRIM ABSENSI ---
        captureButton.addEventListener('click', () => {
            if (!scannedKey) {
                showMessage("QR Code belum dipindai. Arahkan QR ke kamera.", true);
                return;
            }

            // A. Ambil Foto dari Video Stream
            const video = videoElement;
            canvasElement.width = video.videoWidth;
            canvasElement.height = video.videoHeight;
            const context = canvasElement.getContext('2d');
            
            // Gambar frame video ke canvas (mirroring dihilangkan di canvas)
            context.drawImage(video, 0, 0, video.videoWidth, video.videoHeight);
            
            // Konversi gambar canvas menjadi base64 JPEG
            const photoDataUrl = canvasElement.toDataURL('image/jpeg', 0.8);
            
            // Nonaktifkan tombol saat proses
            captureButton.disabled = true;
            captureButton.textContent = 'Memproses Absensi...';
            showMessage("Mengirim data absensi dan foto...", false);

            // B. Kirim Data ke Controller CI4
            fetch(BASE_URL + 'absensi/process', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest' // Penting untuk CI4
                },
                body: JSON.stringify({
                    qr_key: scannedKey,
                    photo_data: photoDataUrl
                })
            })
            .then(response => response.json())
            .then(data => {
                captureButton.disabled = false;
                captureButton.textContent = 'Ambil Foto Validasi';
                
                if (data.success) {
                    showMessage(data.message + ". Refreshing...", false);
                    setTimeout(() => window.location.reload(), 2000); // Reload untuk update rekap
                } else {
                    showMessage("Gagal Absensi: " + data.message, true);
                    // Setelah gagal, biarkan user coba lagi
                    scannedKey = null; 
                    captureButton.classList.add('d-none');
                    absensiTitle.textContent = 'ABSENSI GAGAL. SCAN ULANG!';
                    startScan(selectedDeviceId); // Mulai scan lagi
                }
            })
            .catch(error => {
                console.error('Error saat kirim data:', error);
                captureButton.disabled = false;
                captureButton.textContent = 'Ambil Foto Validasi';
                showMessage("Terjadi kesalahan jaringan/server. Cek konsol.", true);
            });
        });

        // Event listener untuk memulai scanner saat halaman dimuat
        window.addEventListener('load', initScanner);

        // Event listener untuk filter rekap (simulasi reload data)
        document.getElementById('filter-bulan').addEventListener('change', () => {
             showMessage("Fitur Filter Belum Terimplementasi. Gunakan Admin Dashboard untuk Laporan.", false);
        });
        document.getElementById('filter-tahun').addEventListener('change', () => {
             showMessage("Fitur Filter Belum Terimplementasi. Gunakan Admin Dashboard untuk Laporan.", false);
        });

    </script>

</body>
</html>
