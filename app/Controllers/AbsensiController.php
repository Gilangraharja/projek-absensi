<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PegawaiModel;
use App\Models\AbsensiModel;

class AbsensiController extends BaseController
{
    public function process()
    {
        // Terima JSON POST
        $json = $this->request->getJSON(true);
        if (empty($json)) {
            $json = $this->request->getPost();
        }

        if (! $json) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak valid.']);
        }

        $qrKey = $json['qr_key'] ?? null;
        $photoData = $json['photo_data'] ?? null;

        // Require QR key (scan) first
        if (! $qrKey) {
            return $this->response->setJSON(['success' => false, 'message' => 'QR tidak ditemukan. Silakan scan terlebih dahulu.']);
        }

        // Lookup pegawai by qr key (or nip) before saving file
        $pegawaiModel = new PegawaiModel();
        $pegawai = $pegawaiModel->where('qr_code_key', $qrKey)->orWhere('nip', $qrKey)->first();

        if (! $pegawai) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'QR tidak terdaftar.',
            ]);
        }

        if (! $photoData) {
            return $this->response->setJSON(['success' => false, 'message' => 'Foto tidak ditemukan. Silakan ambil foto.']);
        }

        // Decode base64 image (support data URI with png|jpeg|jpg)
        $matches = [];
        $ext = 'jpg';
        if (preg_match('/^data:image\/(png|jpe?g);base64,(.*)$/', $photoData, $matches)) {
            $ext = ($matches[1] === 'png') ? 'png' : 'jpg';
            $raw = base64_decode($matches[2]);
        } else {
            // If not a data URI, try to strip common prefix or treat as raw base64
            $photoData = preg_replace('/^data:.*;base64,/', '', $photoData);
            $raw = base64_decode(str_replace(' ', '+', $photoData));
        }

        if (! $raw) {
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal mendekode gambar.']);
        }

        // Ensure uploads folder exists
        $uploadDir = FCPATH . 'uploads/';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = 'absen_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $filePath = $uploadDir . $fileName;

        if (file_put_contents($filePath, $raw) === false) {
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal menyimpan file.']);
        }

        // Prevent duplicate check-in on the same day
        $absensiModel = new AbsensiModel();
        $today = date('Y-m-d');
        $existing = $absensiModel->where('pegawai_id', $pegawai['id'])->where('tanggal', $today)->first();
        if ($existing) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Absensi sudah dilakukan hari ini.',
                'photo' => base_url('uploads/' . $fileName),
            ]);
        }

        // Insert absensi record (store only path in DB)
        $record = [
            'pegawai_id' => $pegawai['id'],
            'tanggal'    => $today,
            'waktu_masuk'=> date('H:i:s'),
            'status'     => 'Masuk',
            'foto_masuk' => 'uploads/' . $fileName,
        ];

        $absensiModel->insert($record);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Absensi berhasil tercatat',
            'photo' => base_url('uploads/' . $fileName),
        ]);
    }

    public function rekap()
    {
        $absensiModel = new AbsensiModel();

        $qrKey = $this->request->getGet('qr_key');
        $month = (int) ($this->request->getGet('month') ?? date('n'));
        $year  = (int) ($this->request->getGet('year') ?? date('Y'));

        if ($qrKey) {
            // Personal monthly rekap
            $pegawaiModel = new PegawaiModel();
            $pegawai = $pegawaiModel->where('qr_code_key', $qrKey)->orWhere('nip', $qrKey)->first();

            if (! $pegawai) {
                return $this->response->setJSON(['type' => 'personal', 'pegawai' => null, 'items' => []]);
            }

            // Use DB functions to filter by month/year on `tanggal` field
            $builder = $absensiModel->where('pegawai_id', $pegawai['id'])
                ->where('MONTH(tanggal)', $month, false)
                ->where('YEAR(tanggal)', $year, false)
                ->orderBy('tanggal', 'ASC');

            $rows = $builder->findAll();

            // Normalize rows for client
            $items = array_map(function($r) {
                return [
                    'tanggal' => $r['tanggal'] ?? null,
                    'waktu'   => $r['waktu_masuk'] ?? $r['waktu_pulang'] ?? null,
                    'status'  => $r['status'] ?? null,
                    'foto'    => $r['foto_masuk'] ?? $r['foto_pulang'] ?? null,
                ];
            }, $rows);

            return $this->response->setJSON([
                'type' => 'personal',
                'pegawai' => [ 'id' => $pegawai['id'], 'nama' => $pegawai['nama'], 'nip' => $pegawai['nip'] ?? null ],
                'items' => $items,
            ]);
        }

        // Fallback: today's overall rekap (for home panel)
        $rows = $absensiModel->select('pegawai.nama, absensi.status, absensi.waktu_masuk as waktu')
                    ->join('pegawai', 'pegawai.id = absensi.pegawai_id')
                    ->where('tanggal', date('Y-m-d'))
                    ->orderBy('waktu_masuk', 'ASC')
                    ->findAll();

        return $this->response->setJSON($rows);
    }

}
