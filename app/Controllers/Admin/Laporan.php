<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AbsensiModel;
use Dompdf\Dompdf;

class Laporan extends BaseController
{
    protected $absensiModel;

    public function __construct()
    {
        $this->absensiModel = new AbsensiModel();
    }

    public function index()
    {
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        $items = $this->absensiModel
            ->select('absensi.*, pegawai.nama as pegawai_nama, pegawai.nip as pegawai_nip')
            ->join('pegawai', 'pegawai.id = absensi.pegawai_id')
            ->where('MONTH(absensi.tanggal)', $bulan)
            ->where('YEAR(absensi.tanggal)', $tahun)
            ->orderBy('absensi.tanggal', 'ASC')
            ->findAll();

        $data = [
            'title' => 'Laporan Absensi',
            'bulan' => $bulan,
            'tahun' => $tahun,
            'items' => $items,
        ];

        return view('laporan/index', $data);
    }

    public function pdfBulanan($bulan, $tahun)
    {
        $items = $this->absensiModel
            ->select('absensi.*, pegawai.nama as pegawai_nama, pegawai.nip as pegawai_nip')
            ->join('pegawai', 'pegawai.id = absensi.pegawai_id')
            ->where('MONTH(absensi.tanggal)', $bulan)
            ->where('YEAR(absensi.tanggal)', $tahun)
            ->orderBy('absensi.tanggal', 'ASC')
            ->findAll();

        $html = view('laporan/pdf', [
            'judul' => "Laporan Absensi Bulanan - " . date('F Y', mktime(0, 0, 0, $bulan, 1, $tahun)),
            'items' => $items
        ]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("Laporan_Absensi_Bulan_{$bulan}_{$tahun}.pdf", ['Attachment' => 1]);
    }

    public function pdfTahunan($tahun)
    {
        $items = $this->absensiModel
            ->select('absensi.*, pegawai.nama as pegawai_nama, pegawai.nip as pegawai_nip')
            ->join('pegawai', 'pegawai.id = absensi.pegawai_id')
            ->where('YEAR(absensi.tanggal)', $tahun)
            ->orderBy('absensi.tanggal', 'ASC')
            ->findAll();

        $html = view('laporan/pdf', [
            'judul' => "Laporan Absensi Tahunan - {$tahun}",
            'items' => $items
        ]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("Laporan_Absensi_Tahun_{$tahun}.pdf", ['Attachment' => 1]);
    }
}
