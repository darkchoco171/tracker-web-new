<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PomodoroDummySalmaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'pomodoro_id' => 'POM20240630-0001',
                'user_id'     => 'FKS-20250627-0001',
                'title'       => 'Pomodoro Laporan',
                'duration'    => 25,
                'status'      => 'completed',
                'created_at'  => '2024-06-28 09:10:00',
                'updated_at'  => '2024-06-28 09:40:00',
            ],
            [
                'pomodoro_id' => 'POM20240629-0002',
                'user_id'     => 'FKS-20250627-0001',
                'title'       => 'Pomodoro Meeting',
                'duration'    => 25,
                'status'      => 'running',
                'created_at'  => '2024-06-27 15:00:00',
                'updated_at'  => '2024-06-27 15:25:00',
            ],
            [
                'pomodoro_id' => 'POM20240628-0003',
                'user_id'     => 'FKS-20250627-0001',
                'title'       => 'Pomodoro Review',
                'duration'    => 15,
                'status'      => 'paused',
                'created_at'  => '2024-06-26 12:00:00',
                'updated_at'  => '2024-06-26 12:10:00',
            ],
        ];
        $this->db->table('tbl_pomodoro_sessions')->insertBatch($data);
    }
} 