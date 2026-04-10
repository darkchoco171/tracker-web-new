<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TaskDummySalmaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'task_id'    => 'TASK20240630-0001',
                'user_id'    => 'FKS-20250627-0001',
                'title'      => 'Membuat laporan harian',
                'category'   => 'Laporan',
                'priority'   => 'High',
                'deadline'   => '2024-07-02',
                'created_at' => '2024-06-28 09:00:00',
                'completed'  => 0,
            ],
            [
                'task_id'    => 'TASK20240629-0002',
                'user_id'    => 'FKS-20250627-0001',
                'title'      => 'Rapat tim proyek',
                'category'   => 'Meeting',
                'priority'   => 'Medium',
                'deadline'   => '2024-07-01',
                'created_at' => '2024-06-27 14:30:00',
                'completed'  => 1,
            ],
            [
                'task_id'    => 'TASK20240628-0003',
                'user_id'    => 'FKS-20250627-0001',
                'title'      => 'Review dokumen',
                'category'   => 'Review',
                'priority'   => 'Low',
                'deadline'   => '2024-07-03',
                'created_at' => '2024-06-26 11:15:00',
                'completed'  => 0,
            ],
        ];

        $this->db->table('tbl_tasks')->insertBatch($data);
    }
} 