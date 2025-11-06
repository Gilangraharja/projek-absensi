<!-- MODAL AMBIL GAMBAR -->
<div class="modal fade" id="modalAmbilGambar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-body text-center p-4 position-relative">
        <h4 class="fw-bold text-primary mb-3">Ambil Gambar</h4>

        <!-- FRAME KAMERA -->
        <div class="mx-auto rounded position-relative overflow-hidden" style="width: 320px; height: 240px;">
          <video id="videoCapture" autoplay playsinline muted class="w-100 h-100 rounded"></video>
          <!-- Overlay frame putih -->
          <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
            <div style="border: 3px solid white; width: 80%; height: 80%; border-radius: 8px;"></div>
          </div>
        </div>

        <!-- Pesan -->
        <div class="mt-3 alert alert-primary py-2 mb-3">! Pastikan Wajah Masuk Frame</div>

        <!-- Tombol -->
        <div class="d-flex justify-content-center gap-3">
          <button id="btnTakePhoto" class="btn btn-primary px-4 py-2">
            <i class="bi bi-camera"></i>
          </button>
          <button id="btnRetry" class="btn btn-danger px-4 py-2">
            <i class="bi bi-arrow-counterclockwise"></i>
          </button>
          <button id="btnConfirm" class="btn btn-success px-4 py-2">
            <i class="bi bi-play-fill"></i>
          </button>
          <!-- Kembali/Close button -->
          <button type="button" id="btnCloseModal" class="btn btn-outline-secondary px-4 py-2" data-bs-dismiss="modal">
            Kembali
          </button>
        </div>

        <canvas id="canvasPreview" class="d-none"></canvas>
      </div>
    </div>
  </div>
</div>
