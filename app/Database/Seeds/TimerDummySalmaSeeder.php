<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TimerDummySalmaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'timer_id'    => 'TMR20240630-0001',
                'user_id'     => 'FKS-20250627-0001',
                'title'       => 'Timer Laporan',
                'duration'    => 30,
                'status'      => 'completed',
                'created_at'  => '2024-06-28 10:00:00',
                'updated_at'  => '2024-06-28 10:30:00',
            ],
            [
                'timer_id'    => 'TMR20240629-0002',
                'user_id'     => 'FKS-20250627-0001',
                'title'       => 'Timer Meeting',
                'duration'    => 45,
                'status'      => 'running',
                'created_at'  => '2024-06-27 16:00:00',
                'updated_at'  => '2024-06-27 16:45:00',
            ],
            [
                'timer_id'    => 'TMR20240628-0003',
                'user_id'     => 'FKS-20250627-0001',
                'title'       => 'Timer Review',
                'duration'    => 20,
                'status'      => 'paused',
                'created_at'  => '2024-06-26 13:00:00',
                'updated_at'  => '2024-06-26 13:20:00',
            ],
        ];
        $this->db->table('tbl_timers')->insertBatch($data);
    }
} 