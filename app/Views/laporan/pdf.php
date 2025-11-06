<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    h3 { text-align: center; }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { border: 1px solid #000; padding: 6px; text-align: left; }
    th { background-color: #f2f2f2; }
  </style>
</head>
<body>
  <h3><?= esc($judul) ?></h3>
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>NIP</th>
        <th>Nama</th>
        <th>Tanggal</th>
        <th>Kehadiran</th>
        <th>Jam Masuk</th>
        <th>Jam Pulang</th>
        <th>Keterangan</th>
      </tr>
    </thead>
    <tbody>
      <?php if (! empty($items)): ?>
        <?php $i = 1; foreach ($items as $row): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= esc($row['pegawai_nip']) ?></td>
            <td><?= esc($row['pegawai_nama']) ?></td>
            <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
            <td><?= esc($row['status']) ?></td>
            <td><?= esc($row['waktu_masuk']) ?></td>
            <td><?= esc($row['waktu_pulang']) ?></td>
            <td><?= esc($row['keterangan']) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="8" align="center">Tidak ada data absensi.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</body>
</html>
