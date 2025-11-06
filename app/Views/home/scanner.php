<div class="col-lg-6">
    <div class="card h-100">
        <div class="card-header bg-dark text-white text-center">
            <h6 id="absensi-title" class="mb-0">ABSENSI MASUK / PULANG</h6>
        </div>
        <div class="card-body d-flex flex-column align-items-center">
            <div id="scanner-container" class="w-100 mb-3 position-relative bg-dark rounded overflow-hidden" style="max-width:560px;">
                <video id="preview" class="w-100" autoplay muted playsinline></video>

                <!-- Overlay scanner -->
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center pointer-events-none">
                    <div class="border border-4 border-white rounded" style="width:70%; height:70%; box-shadow: 0 0 0 9999px rgba(0,0,0,0.6)"></div>
                </div>

                <canvas id="photo-canvas" class="d-none"></canvas>
            </div>

            <button id="capture-button" class="btn btn-success btn-lg d-none mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-camera me-2" viewBox="0 0 16 16">
                    <path d="M3 5a1 1 0 0 1 1-1h.93a1 1 0 0 0 .832-.445l.812-1.22A1 1 0 0 1 7.57 2h.86a1 1 0 0 1 .832.335l.812 1.22A1 1 0 0 0 10.07 5H11a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6z"/>
                    <path d="M8 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                </svg>
                Ambil Foto Validasi
            </button>

            <div id="message-area" class="w-100 text-center mt-2 d-none"></div>
        </div>
    </div>
</div>
