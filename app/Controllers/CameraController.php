<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class CameraController extends BaseController
{
    public function index()
    {
        //
    }
     public function upload()
    {
        $data = $this->request->getJSON();
        if (!$data || empty($data->image)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Gambar tidak diterima.']);
        }

        $imageData = str_replace('data:image/jpeg;base64,', '', $data->image);
        $imageData = str_replace(' ', '+', $imageData);
        $decoded = base64_decode($imageData);

        $fileName = 'absen_' . time() . '.jpg';
        $filePath = FCPATH . 'uploads/' . $fileName;

        if (!is_dir(FCPATH . 'uploads')) {
            mkdir(FCPATH . 'uploads', 0777, true);
        }

        file_put_contents($filePath, $decoded);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Foto berhasil disimpan',
            'file_url' => base_url('uploads/' . $fileName)
        ]);
    }
}
