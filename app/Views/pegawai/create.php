<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="flex-grow-1">
  <?= $this->include('layouts/navbar') ?>

  <div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="mb-0">Tambah Karyawan</h4>
      <a href="<?= base_url('data-karyawan') ?>" class="bt  n btn-secondary">Kembali</a>
    </div>

    <?php if (! empty(session()->getFlashdata('errors'))) : ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach (session()->getFlashdata('errors') as $err) : ?>
            <li><?= esc($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="card shadow-sm">
      <div class="card-body">
        <form action="<?= base_url('data-karyawan/store') ?>" method="post">
          <?= csrf_field() ?>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">NIP</label>
              <input type="text" name="nip" class="form-control" value="<?= old('nip') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama</label>
              <input type="text" name="nama" class="form-control" value="<?= old('nama') ?>" required>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Jenis Kelamin</label>
              <select name="jenis_kelamin" class="form-select">
                <option value="">- Pilih -</option>
                <option value="L" <?= old('jenis_kelamin') == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="P" <?= old('jenis_kelamin') == 'P' ? 'selected' : '' ?>>Perempuan</option>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">No HP</label>
              <input type="text" name="no_hp" class="form-control" value="<?= old('no_hp') ?>">
            </div>

            <div class="col-12 mb-3">
              <label class="form-label">Alamat</label>
              <textarea name="alamat" class="form-control" rows="3"><?= old('alamat') ?></textarea>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Jabatan</label>
              <input type="text" name="jabatan" class="form-control" value="<?= old('jabatan') ?>">
            </div>

          </div>

          <div class="d-flex gap-2">
            <button class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('data-karyawan') ?>" class="btn btn-secondary">Batal</a>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>
