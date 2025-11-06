<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AbsensiModel;
use App\Models\PegawaiModel;
use CodeIgniter\I18n\Time;

class Dashboard extends BaseController
{
    public function index()
    {
        $absensiModel = new AbsensiModel();
        $pegawaiModel = new PegawaiModel();

        $jumlahPegawai = $pegawaiModel->countAll();

        // Hitung ringkasan hari ini dari DB
        $counts = $absensiModel->countDistinctByStatusToday();

        $summary = [
            'hadir' => $counts['Hadir'] ?? 0,
            'sakit' => $counts['Sakit'] ?? 0,
            'izin'  => $counts['Izin'] ?? 0,
            'cuti'  => $counts['Cuti'] ?? 0,
            'alpa'  => $counts['Alpa'] ?? 0,
            'total' => $jumlahPegawai,
        ];

        // Recent absensi hari ini
        $recentAbsensi = $absensiModel->getRecentToday(10);

        // Grafik 7 hari terakhir
        $now = Time::now();
        $dateRange = [];
        $weekData = [];
        for ($i = 6; $i >= 0; $i--) {
            $dObj = $now->subDays($i);
            $d = $dObj->toDateString();
            $dateRange[] = ($i === 0) ? 'Hari ini' : $dObj->toLocalizedString('d MMM');
            $count = $absensiModel->where("DATE(tanggal) = '{$d}'", null, false)->countAllResults();
            $weekData[] = $count;
        }

        // Top pegawai bulan ini (banyak hadir)
        $currentMonth = date('n');
        $currentYear = date('Y');
        $topPegawai = $absensiModel
            ->select('pegawai.nama, COUNT(*) as count')
            ->join('pegawai', 'pegawai.id = absensi.pegawai_id')
            ->where("MONTH(absensi.tanggal) = {$currentMonth}", null, false)
            ->where("YEAR(absensi.tanggal) = {$currentYear}", null, false)
            ->groupBy('absensi.pegawai_id')
            ->orderBy('count', 'DESC')
            ->limit(5)
            ->findAll();

        $data = [
            'title' => 'Dashboard',
            'dateNow' => Time::now()->toLocalizedString('d MMMM Y'),
            'summary' => $summary,
            'recentAbsensi' => $recentAbsensi,
            'dateRange' => $dateRange,
            'grafikKehadiran' => $weekData,
            'topPegawai' => $topPegawai,
        ];

        return view('dashboard', $data);
    }
}
