<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ReminderDummySalmaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'reminder_id'   => 'REM20240630-0001',
                'title'         => 'Reminder Laporan',
                'message'       => 'Jangan lupa buat laporan harian!',
                'reminder_date' => '2024-07-01',
                'reminder_time' => '08:00:00',
                'user_id'       => 'FKS-20250627-0001',
                'created_at'    => '2024-06-28 07:00:00',
                'updated_at'    => '2024-06-28 07:00:00',
            ],
            [
                'reminder_id'   => 'REM20240629-0002',
                'title'         => 'Reminder Meeting',
                'message'       => 'Rapat tim proyek jam 9 pagi.',
                'reminder_date' => '2024-07-02',
                'reminder_time' => '09:00:00',
                'user_id'       => 'FKS-20250627-0001',
                'created_at'    => '2024-06-27 08:00:00',
                'updated_at'    => '2024-06-27 08:00:00',
            ],
            [
                'reminder_id'   => 'REM20240628-0003',
                'title'         => 'Reminder Review',
                'message'       => 'Review dokumen sebelum jam 10.',
                'reminder_date' => '2024-07-03',
                'reminder_time' => '10:00:00',
                'user_id'       => 'FKS-20250627-0001',
                'created_at'    => '2024-06-26 09:00:00',
                'updated_at'    => '2024-06-26 09:00:00',
            ],
        ];
        $this->db->table('tbl_reminders')->insertBatch($data);
    }
} 