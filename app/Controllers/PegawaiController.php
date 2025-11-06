<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PegawaiModel;

class PegawaiController extends BaseController
{
    public function index()
    {
        $model = new PegawaiModel();
        $data = [
            'title'   => 'Data Karyawan',
            'pegawai' => $model->orderBy('nama', 'ASC')->findAll(),
        ];

        return view('pegawai/index', $data);
    }

    public function create()
    {
        helper('form');
        $data = [
            'title' => 'Tambah Karyawan',
        ];
        return view('pegawai/create', $data);
    }

    public function store()
    {
        $model = new PegawaiModel();

        $rules = [
            'nip'  => 'required|alpha_numeric_punct|min_length[3]|max_length[50]',
            'nama' => 'required|min_length[2]|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $post = $this->request->getPost();

        $data = [
            'nip' => $post['nip'],
            'nama' => $post['nama'],
            'jenis_kelamin' => $post['jenis_kelamin'] ?? null,
            'no_hp' => $post['no_hp'] ?? null,
            'alamat' => $post['alamat'] ?? null,
            'jabatan' => $post['jabatan'] ?? null,
            'qr_code_key' => bin2hex(random_bytes(8)),
        ];

        $model->insert($data);

        return redirect()->to(base_url('data-karyawan'))->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function qr($id = null)
    {
        $model = new PegawaiModel();
        $pegawai = $model->find($id);
        if (! $pegawai) {
            return redirect()->to(base_url('data-karyawan'))->with('error', 'Data karyawan tidak ditemukan.');
        }

        // Data encoded in QR (use qr_code_key if available, otherwise NIP)
        $payload = $pegawai['qr_code_key'] ?? $pegawai['nip'] ?? $pegawai['id'];
        // Use a short payload to keep QR density low (store key only, not long URLs)
        $qrContent = $payload; // keep payload short for better scan reliability

        // External QR API URL with stronger error correction and margin
        $qrApi = 'https://api.qrserver.com/v1/create-qr-code/?size=600x600&format=png&ecc=H&margin=8&color=000000&bgcolor=ffffff&data=' . urlencode($qrContent);

        // Try to fetch the image and embed as data URI to avoid scaling/remote loading issues
        $qrDataUri = null;
        try {
            $ch = curl_init($qrApi);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            $image = curl_exec($ch);
            $info = curl_getinfo($ch);
            curl_close($ch);

            if ($image && ($info['http_code'] ?? 0) === 200) {
                $qrDataUri = 'data:image/png;base64,' . base64_encode($image);
            } else {
                // fallback to direct API URL if fetch failed
                $qrDataUri = $qrApi;
            }
        } catch (\Exception $e) {
            $qrDataUri = $qrApi;
        }

        return view('pegawai/qr', [
            'title' => 'QR Karyawan',
            'pegawai' => $pegawai,
            'qrUrl' => $qrApi,
            'qrContent' => $qrContent,
            'qrDataUri' => $qrDataUri,
        ]);
    }

    public function qrDownload($id = null)
    {
        $model = new PegawaiModel();
        $pegawai = $model->find($id);
        if (! $pegawai) {
            return redirect()->to(base_url('data-karyawan'))->with('error', 'Data karyawan tidak ditemukan.');
        }

        $payload = $pegawai['qr_code_key'] ?? $pegawai['nip'] ?? $pegawai['id'];
        $qrContent = base_url('scan?key=' . urlencode($payload));
        $qrApi = 'https://api.qrserver.com/v1/create-qr-code/?size=600x600&data=' . urlencode($qrContent);

        // Fetch image from external API
        try {
            $ch = curl_init($qrApi);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            $image = curl_exec($ch);
            $info = curl_getinfo($ch);
            curl_close($ch);

            if (! $image || ($info['http_code'] ?? 0) !== 200) {
                return redirect()->back()->with('error', 'Gagal mengunduh QR.');
            }

            return $this->response->setHeader('Content-Type', 'image/png')
                                  ->setHeader('Content-Disposition', 'attachment; filename="qr_' . ($pegawai['nip'] ?? $pegawai['id']) . '.png"')
                                  ->setBody($image);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membuat QR.');
        }
    }
}