<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersPegawaiAbsensi extends Migration
{
    public function up()
    {
        // Table: users
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'username' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => false,
            ],
            'password' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false,
            ],
            'role' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'default' => 'admin',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users', true);

        // Table: pegawai
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'nip' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => false,
            ],
            'nama' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false,
            ],
            'qr_code_key' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('nip', false, true);
        $this->forge->addKey('qr_code_key', false, true);
        $this->forge->createTable('pegawai', true);

        // Table: absensi
        // Use raw field for ENUM status
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'pegawai_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false,
            ],
            'tanggal' => [
                'type' => 'DATE',
                'null' => false,
            ],
            // status as ENUM via raw SQL declaration
        ]);

        // Add ENUM status using addField with string so CI Forge passes it through
        $this->forge->addField("status ENUM('Hadir','Izin','Sakit','Cuti','Alpa') NOT NULL DEFAULT 'Alpa'");

        // Add remaining fields
        $this->forge->addField([
            'waktu_masuk' => [
                'type' => 'TIME',
                'null' => true,
            ],
            'foto_masuk' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'waktu_pulang' => [
                'type' => 'TIME',
                'null' => true,
            ],
            'foto_pulang' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'keterangan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        // Unique composite key (pegawai_id, tanggal)
        $this->forge->addKey(['pegawai_id', 'tanggal'], false, true);

        // Create table and then add FK
        $this->forge->createTable('absensi', true);

        // Add foreign key
        $this->db->query('ALTER TABLE `absensi` ADD CONSTRAINT `fk_absensi_pegawai` FOREIGN KEY (`pegawai_id`) REFERENCES `pegawai` (`id`) ON DELETE CASCADE ON UPDATE CASCADE');
    }

    public function down()
    {
        $this->forge->dropTable('absensi', true);
        $this->forge->dropTable('pegawai', true);
        $this->forge->dropTable('users', true);
    }
}
