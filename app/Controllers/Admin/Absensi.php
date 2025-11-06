<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AbsensiModel;

class Absensi extends BaseController
{
    protected $absensiModel;

    public function __construct()
    {
        $this->absensiModel = new AbsensiModel();
    }

    public function index()
    {
        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 15;

        $items = $this->absensiModel
                      ->select('absensi.*, pegawai.nama AS pegawai_nama, pegawai.nip AS pegawai_nip')
                      ->join('pegawai', 'pegawai.id = absensi.pegawai_id')
                      ->orderBy('absensi.tanggal', 'DESC')
                      ->orderBy('absensi.waktu_masuk', 'DESC')
                      ->paginate($perPage);

        $pager = $this->absensiModel->pager;

        return view('admin/absensi', [
            'items' => $items,
            'pager' => $pager,
            'page'  => $page,
            'perPage' => $perPage,
        ]);
    }

    public function edit($id = null)
    {
        // stub for edit page - implement form as needed
        $record = $this->absensiModel->find($id);
        if (! $record) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        // TODO: render edit form (not implemented)
        return "Edit form for ID: " . $id;
    }

    public function delete($id = null)
    {
        if (! $id) return redirect()->back();
        $this->absensiModel->delete($id);
        return redirect()->to(base_url('admin/absensi'))->with('success', 'Data dihapus');
    }
}
