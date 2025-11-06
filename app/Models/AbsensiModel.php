<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table            = 'absensi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['pegawai_id', 'tanggal', 'status', 'waktu_masuk', 'foto_masuk', 'waktu_pulang', 'foto_pulang', 'keterangan'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    // Absensi mungkin tidak perlu timestamps created_at/updated_at; keep false
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    // Validasi: batasi nilai status ke enum yang diinginkan
    protected $validationRules      = [
        'status' => 'required|in_list[Hadir,Izin,Sakit,Cuti,Alpa]',
    ];
    protected $validationMessages   = [
        'status' => [
            'required' => 'Kolom status wajib diisi.',
            'in_list'  => 'Nilai status tidak valid. Gunakan salah satu: Hadir, Izin, Sakit, Cuti, Alpa.',
        ],
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Get today's absensi with pegawai info
     * @return array
     */
    public function getTodayWithPegawai(): array
    {
        $today = date('Y-m-d');
       return $this->select('absensi.*, pegawai.nama AS pegawai_nama, pegawai.nip AS pegawai_nip')
                ->join('pegawai', 'pegawai.id = absensi.pegawai_id')
                // Jika kolom 'tanggal' di database berupa DATETIME atau DATE
                ->where('DATE(absensi.tanggal)', $today)
                ->orderBy('absensi.tanggal', 'ASC')
                ->findAll();
    }

    /**
     * Get monthly absensi for a pegawai (or all if $pegawaiId null)
     * @param int $month 1-12
     * @param int $year
     * @param int|null $pegawaiId
     * @return array
     */
    public function getByMonth(int $month, int $year, ?int $pegawaiId = null): array
    {
        // build date range
        $start = sprintf('%04d-%02d-01', $year, $month);
        $lastDay = date('t', strtotime($start));
        $end = sprintf('%04d-%02d-%02d', $year, $month, $lastDay);

        $builder = $this->select('absensi.*, pegawai.nama AS pegawai_nama, pegawai.nip AS pegawai_nip')
                        ->join('pegawai', 'pegawai.id = absensi.pegawai_id')
                        ->where('absensi.tanggal >=', $start)
                        ->where('absensi.tanggal <=', $end)
                        ->orderBy('absensi.tanggal', 'ASC')
                        ->orderBy('absensi.waktu_masuk', 'ASC');

        if ($pegawaiId) {
            $builder->where('absensi.pegawai_id', $pegawaiId);
        }

        return $builder->findAll();
    }

    /**
     * Mark pulang for a record
     */
    public function markPulang(int $id, string $time = null, ?string $fotoPath = null, ?string $keterangan = null): bool
    {
        $data = [];
        $data['waktu_pulang'] = $time ?? date('H:i:s');
        if ($fotoPath) $data['foto_pulang'] = $fotoPath;
        if ($keterangan !== null) $data['keterangan'] = $keterangan;

        return (bool) $this->update($id, $data);
    }

    /**
     * Count distinct pegawai per status for today using DB date function
     * @return array associative ['Hadir' => int, 'Sakit' => int, ...]
     */
    public function countDistinctByStatusToday(): array
    {
        $builder = $this->select('status, COUNT(DISTINCT pegawai_id) as cnt')
                        ->where("DATE(tanggal) = CURDATE()", null, false)
                        ->groupBy('status')
                        ->get();

        $rows = $builder->getResultArray();
        $out = [];
        foreach ($rows as $r) {
            $out[trim($r['status'])] = (int) $r['cnt'];
        }
        return $out;
    }

    /**
     * Get recent absensi records for today (join pegawai)
     */
    public function getRecentToday(int $limit = 10): array
    {
        return $this->select('absensi.*, pegawai.nama AS pegawai_nama, pegawai.nip AS pegawai_nip')
                    ->join('pegawai', 'pegawai.id = absensi.pegawai_id')
                    ->where("DATE(absensi.tanggal) = CURDATE()", null, false)
                    ->orderBy('absensi.tanggal', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}
