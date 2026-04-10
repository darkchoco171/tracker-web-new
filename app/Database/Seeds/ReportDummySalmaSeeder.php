<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ReportDummySalmaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'report_id'   => 'RPT20240630-0001',
                'user_id'     => 'FKS-20250627-0001',
                'title'       => 'Laporan Mingguan',
                'content'     => 'Isi laporan mingguan Salma.',
                'created_at'  => '2024-06-28 17:00:00',
                'updated_at'  => '2024-06-28 17:00:00',
            ],
            [
                'report_id'   => 'RPT20240629-0002',
                'user_id'     => 'FKS-20250627-0001',
                'title'       => 'Laporan Proyek',
                'content'     => 'Isi laporan proyek Salma.',
                'created_at'  => '2024-06-27 18:00:00',
                'updated_at'  => '2024-06-27 18:00:00',
            ],
            [
                'report_id'   => 'RPT20240628-0003',
                'user_id'     => 'FKS-20250627-0001',
                'title'       => 'Laporan Review',
                'content'     => 'Isi laporan review Salma.',
                'created_at'  => '2024-06-26 19:00:00',
                'updated_at'  => '2024-06-26 19:00:00',
            ],
        ];
        $this->db->table('tbl_reports')->insertBatch($data);
    }
} 