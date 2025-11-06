<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        // Insert admin user (password hashed)
        $password = password_hash('admin123', PASSWORD_DEFAULT);

        $this->db->table('users')->insert([
            'username' => 'admin_dinas',
            'password' => $password,
            'role'     => 'admin',
        ]);

        // Insert sample pegawai
        $now = date('Y-m-d H:i:s');

        $data = [
            [
                'nip' => '19901001',
                'nama' => 'Budi Santoso',
                'qr_code_key' => 'BUDI-S-001',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nip' => '19920515',
                'nama' => 'Ani Kusuma',
                'qr_code_key' => 'ANI-K-002',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        $this->db->table('pegawai')->insertBatch($data);
    }
}
