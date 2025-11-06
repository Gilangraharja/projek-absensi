<?php

namespace App\Controllers;

use App\Models\PegawaiModel;
use App\Models\AbsensiModel;

class Home extends BaseController
{
    public function index()
    {
        // Ambil data yang diperlukan untuk view (contoh)
        $pegawaiModel = new PegawaiModel();
        $absensiModel = new AbsensiModel();

        $data = [
            'title' => 'Halaman Utama Absensi',
            // contoh: ambil rekap hari ini, sesuaikan query Anda
            'rekap_absensi' => $absensiModel->select('pegawai.nama, absensi.status, absensi.waktu_masuk as waktu')
                                            ->join('pegawai', 'pegawai.id = absensi.pegawai_id')
                                            ->where('tanggal', date('Y-m-d'))
                                            ->orderBy('waktu_masuk', 'ASC')
                                            ->findAll(),
        ];

        return view('home', $data);
    }
}
