<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="flex-grow-1">
  <?= $this->include('layouts/navbar') ?>

  <div class="container-fluid p-4">
    <div class="card shadow-sm text-center">
      <div class="card-body">
        <h4 class="mb-3">QR Karyawan</h4>
        <p class="mb-2 fw-semibold"><?= esc($pegawai['nama']) ?></p>
        <p class="small text-muted mb-3"><?= esc($qrContent) ?></p>

        <div class="qr-box mx-auto mb-3" style="max-width:460px; background:#fff; padding:18px; border-radius:8px; border:1px solid #e6e6e6; box-shadow: 0 6px 18px rgba(0,0,0,0.06);">
          <img id="qrImage" src="<?= esc($qrDataUri ?? $qrUrl) ?>" alt="QR" style="width:380px; height:380px; display:block; margin:0 auto; image-rendering: pixelated;">
        </div>

        <div class="d-flex justify-content-center gap-2">
          <a href="<?= base_url('data-karyawan') ?>" class="btn btn-secondary">Kembali</a>
          <a href="<?= base_url('data-karyawan/qr-download/' . $pegawai['id']) ?>" class="btn btn-primary">Download QR</a>
          <button id="openTab" class="btn btn-outline-primary">Buka di Tab Baru</button>
          <button id="printQr" class="btn btn-outline-success">Print</button>
        </div>

        <script>
        document.getElementById('openTab').addEventListener('click', function() {
            const src = document.getElementById('qrImage').src;
            window.open(src, '_blank');
        });

        document.getElementById('printQr').addEventListener('click', function() {
            const src = document.getElementById('qrImage').src;
            const w = window.open('', '_blank');
            w.document.write('<html><head><title>Print QR</title><style>body{margin:0;display:flex;align-items:center;justify-content:center;height:100vh;background:#fff}img{max-width:100%;height:auto;}</style></head><body><img src="'+src+'" alt="QR"></body></html>');
            w.document.close();
            w.focus();
            w.onload = function(){ setTimeout(function(){ w.print(); }, 300); };
        });
        </script>
      </div>
    </div>
  </div>
</div>
