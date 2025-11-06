<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="flex-grow-1">
  <?= $this->include('layouts/navbar') ?>

  <div class="container-fluid p-4">

    <!-- Header -->
    <div class="card border-0 shadow-sm mb-4" style="background-color:#002B6B;color:white;">
      <div class="card-body">
        <h5>Absensi Karyawan Hari ini</h5>
        <small><?= esc($dateNow ?? date('j F Y')) ?></small>
        <h4 class="mt-2 text-success"><?= esc($summary['hadir'] ?? ($jumlahHadir ?? 0)) ?> / <?= esc($summary['total'] ?? ($jumlahTotal ?? '0')) ?></h4>
      </div>
    </div>

    <!-- Statistik cards -->
    <div class="row mb-4">
      <div class="col-md-4">
        <div class="card shadow-sm border-0 text-center p-3">
          <i class="bi bi-person-check text-primary fs-3 mb-2"></i>
          <h5><?= esc($summary['hadir'] ?? ($jumlahHadir ?? 0)) ?></h5>
          <p class="mb-0 text-muted">Hadir</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm border-0 text-center p-3">
          <i class="bi bi-emoji-frown text-danger fs-3 mb-2"></i>
          <h5><?= esc($summary['sakit'] ?? ($jumlahSakit ?? 0)) ?></h5>
          <p class="mb-0 text-muted">Sakit</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm border-0 text-center p-3">
          <i class="bi bi-calendar-x text-warning fs-3 mb-2"></i>
          <h5><?= esc($summary['izin'] ?? ($jumlahIzin ?? 0)) ?></h5>
          <p class="mb-0 text-muted">Izin</p>
        </div>
      </div>
    </div>

    <!-- Chart dan Tabel -->
    <div class="row">
      <div class="col-lg-8 mb-4">
        <div class="card shadow-sm border-0 p-3">
          <h6 class="fw-bold">Grafik Kehadiran Mingguan</h6>
          <canvas id="myChart" height="120"></canvas>
        </div>
      </div>

      <div class="col-lg-4 mb-4">
        <div class="card shadow-sm border-0 p-3">
          <h6 class="fw-bold">Karyawan dengan Kehadiran Tertinggi</h6>
          <ul class="list-group list-group-flush">
            <?php if (! empty($topPegawai) && is_array($topPegawai)): ?>
              <?php foreach ($topPegawai as $p): ?>
                <li class="list-group-item"><?= esc($p['nama']) ?> <span class="float-end fw-bold"><?= esc($p['count']) ?></span></li>
              <?php endforeach; ?>
            <?php else: ?>
              <li class="list-group-item small text-muted">Belum ada data</li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </div>

    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Data Absensi Terakhir</h6>
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Status</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
              </tr>
            </thead>
            <tbody>
              <?php if (! empty($recentAbsensi) && is_array($recentAbsensi)): ?>
                <?php $no=1; foreach ($recentAbsensi as $r): ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($r['pegawai_nama'] ?? $r['nama'] ?? '-') ?></td>
                    <td><?= esc($r['status'] ?? '-') ?></td>
                    <td><?= esc($r['waktu_masuk'] ?? '-') ?></td>
                    <td><?= esc($r['waktu_pulang'] ?? '-') ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="5" class="text-center small text-muted">Belum ada data absensi</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>

<script>
const ctx = document.getElementById('myChart');
const labels = <?= json_encode($dateRange ?? ['Sen','Sel','Rab','Kam','Jum','Sab','Min']) ?>;
const dataValues = <?= json_encode($grafikKehadiran ?? ($grafikKehadiranSiswa ?? [0,0,0,0,0,0,0])) ?>;
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: labels,
    datasets: [{
      label: 'Kehadiran',
      data: dataValues,
      backgroundColor: '#002B6B'
    }]
  },
  options: { responsive: true, plugins: { legend: { display: false } } }
});
</script>

<?= $this->include('layouts/footer') ?>
