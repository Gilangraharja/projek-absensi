<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>
<div class="container mt-4">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Absensi Karyawan</h5>
      <div>
        <a href="<?= base_url('admin/absensi/create') ?>" class="btn btn-sm btn-primary">Tambah Absensi</a>
      </div>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-striped mb-0">
          <thead class="table-light">
            <tr>
              <th style="width:40px">No</th>
              <th>Nama</th>
              <th>NIP</th>
              <th>Tanggal</th>
              <th>Kehadiran</th>
              <th>Jam Masuk</th>
              <th>Jam Pulang</th>
              <th>Keterangan</th>
              <th style="width:120px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (! empty($items) && is_array($items)): ?>
              <?php $i = 1 + (isset($page) ? ($page - 1) * $perPage : 0); ?>
              <?php foreach ($items as $row): ?>
                <tr>
                  <td><?= $i++; ?></td>
                  <td><?= esc($row['pegawai_nama'] ?? '') ?></td>
                  <td><?= esc($row['pegawai_nip'] ?? '') ?></td>
                  <td><?= isset($row['tanggal']) ? date('d/m/Y', strtotime($row['tanggal'])) : '-' ?></td>
                  <td>
                    <?php $st = strtolower(trim($row['status'] ?? '')) ?>
                    <?php if ($st === 'hadir' || $st === 'hadir'): ?>
                      <span class="badge bg-success">Hadir</span>
                    <?php elseif ($st === 'sakit'): ?>
                      <span class="badge bg-danger">Sakit</span>
                    <?php elseif ($st === 'izin'): ?>
                      <span class="badge bg-warning text-dark">Izin</span>
                    <?php else: ?>
                      <span class="badge bg-secondary"><?= esc($row['status'] ?? '-') ?></span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?= esc($row['waktu_masuk'] ?? '-') ?>
                    <?php if (! empty($row['foto_masuk'])): ?>
                      <div class="mt-1">
                        <a href="<?= base_url('uploads/' . $row['foto_masuk']) ?>" target="_blank">
                          <img src="<?= base_url('uploads/' . $row['foto_masuk']) ?>" alt="foto_masuk" style="height:40px;border-radius:4px">
                        </a>
                      </div>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?= esc($row['waktu_pulang'] ?? '-') ?>
                    <?php if (! empty($row['foto_pulang'])): ?>
                      <div class="mt-1">
                        <a href="<?= base_url('uploads/' . $row['foto_pulang']) ?>" target="_blank">
                          <img src="<?= base_url('uploads/' . $row['foto_pulang']) ?>" alt="foto_pulang" style="height:40px;border-radius:4px">
                        </a>
                      </div>
                    <?php endif; ?>
                  </td>
                  <td><?= esc($row['keterangan'] ?? '-') ?></td>
                  <td>
                    <a href="<?= base_url('admin/absensi/edit/' . $row['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="<?= base_url('admin/absensi/delete/' . $row['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="9" class="text-center py-4">Tidak ada data absensi.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div class="card-footer">
      <?php if (isset($pager) && $pager): ?>
        <?= $pager->links() ?>
      <?php endif; ?>
    </div>
  </div>
</div>
<?= $this->endSection(); ?>
