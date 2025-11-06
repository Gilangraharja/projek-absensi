
<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="flex-grow-1">
  <?= $this->include('layouts/navbar') ?>

  <div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="mb-0">Data Karyawan</h4>
      <a href="<?= base_url('data-karyawan/create') ?>" class="btn btn-primary">Tambah Karyawan</a>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
      <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
              <tr>
                <th style="width:40px">No</th>
                <th>NIP</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>No HP</th>
                <th>Alamat</th>
                <th>Jabatan</th>
                <th style="width:180px">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach ($pegawai as $p) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= esc($p['nip']) ?></td>
                  <td><?= esc($p['nama']) ?></td>
                  <td><?= esc($p['jenis_kelamin'] ?? '-') ?></td>
                  <td><?= esc($p['no_hp'] ?? '-') ?></td>
                  <td><?= esc($p['alamat'] ?? '-') ?></td>
                  <td><?= esc($p['jabatan'] ?? '-') ?></td>
                  <td>
                    <a href="<?= base_url('data-karyawan/edit/' . $p['id']) ?>" class="btn btn-sm btn-primary">Edit</a>
                    <a href="<?= base_url('data-karyawan/delete/' . $p['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Delete</a>
                    <a href="<?= base_url('data-karyawan/qr/' . $p['id']) ?>" class="btn btn-sm btn-info text-white">QR</a>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($pegawai)) : ?>
                <tr>
                  <td colspan="8" class="text-center small text-muted py-3">Belum ada data karyawan</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>