<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        // Tampilkan halaman login Admin
        helper('form');
        $data = [
            'title' => 'Login Admin Absensi'
        ];
        return view('auth/login', $data);
    }

    public function loginProcess()
    {
        // 1. Ambil data dari form login
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Jika username kosong/null, tampilkan error dan kembalikan input
        if (is_null($username) || trim((string)$username) === '') {
            return redirect()->back()->withInput()->with('error', 'Username tidak boleh kosong.');
        }

        // 2. Load Model
        $userModel = new UserModel();
        $user = $userModel->getUserByUsername((string) $username);

        // 3. Cek Username
        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Username tidak ditemukan.');
        }

        // 4. Cek Password (menggunakan hash)
        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Password salah.');
        }

        // 5. Jika sukses: Buat session dan arahkan ke Dashboard Admin
        $ses_data = [
            'user_id' => $user['id'],
            'username' => $user['username'],
            'isLoggedIn' => TRUE,
            'role' => $user['role'],
        ];
        session()->set($ses_data);

        return redirect()->to(base_url('admin/dashboard'));
    }

    public function logout()
    {
        // Hapus session dan redirect ke halaman utama/login
        session()->destroy();
        return redirect()->to(base_url('auth/login'));
    }
}
