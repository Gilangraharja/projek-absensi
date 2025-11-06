<?= $this->extend('layouts/main'); ?>
<?= $this->section('content'); ?>

<div class="container mt-4">

  <div class="card mb-4">
    <div class="card-body">
      <h5 class="fw-bold mb-3">Laporan Absensi</h5>
      <div class="row">
        <div class="col-md-6 text-center mb-3 mb-md-0">
          <p class="mb-1 fw-semibold">Laporan Perbulan</p>
          <p>Bulan: <?= date('F Y', mktime(0,0,0,$bulan,1,$tahun)) ?></p>
          <a href="<?= base_url("laporan/pdfBulanan/{$bulan}/{$tahun}") ?>" class="btn btn-danger px-4">Generate PDF</a>
        </div>
        <div class="col-md-6 text-center">
          <p class="mb-1 fw-semibold">Laporan Pertahun</p>
          <p>Tahun: <?= $tahun ?></p>
          <a href="<?= base_url("laporan/pdfTahunan/{$tahun}") ?>" class="btn btn-danger px-4">Generate PDF</a>
        </div>
      </div>
    </div>
  </div>

  <div class="card shadow-sm">
    <div class="card-body">
      <h6 class="fw-bold mb-3">Data Absensi</h6>
      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>NIP</th>
              <th>Nama</th>
              <th>Jenis Kelamin</th>
              <th>No HP</th>
              <th>Alamat</th>
            </tr>
          </thead>
          <tbody>
            <?php if (! empty($items)): ?>
              <?php $i = 1; foreach ($items as $row): ?>
                <tr>
                  <td><?= $i++ ?></td>
                  <td><?= esc($row['pegawai_nip']) ?></td>
                  <td><?= esc($row['pegawai_nama']) ?></td>
                  <td><?= esc($row['jenis_kelamin'] ?? '-') ?></td>
                  <td><?= esc($row['no_hp'] ?? '-') ?></td>
                  <td><?= esc($row['alamat'] ?? '-') ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="6" class="text-center py-4">Tidak ada data absensi.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<?= $this->endSection(); ?>
