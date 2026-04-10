<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MemberDummySeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'user_id'     => 'FKS20240630-0002',
                'fullname'    => 'Rian Pratama',
                'username'    => 'rianp',
                'password'    => password_hash('password1', PASSWORD_DEFAULT),
                'email'       => 'rian@mail.com',
                'role'        => 'member',
                'created_at'  => '2024-06-30 10:00:00',
                'updated_at'  => '2024-06-30 10:00:00',
            ],
            [
                'user_id'     => 'FKS20240630-0003',
                'fullname'    => 'Siti Nurhaliza',
                'username'    => 'sitinur',
                'password'    => password_hash('password2', PASSWORD_DEFAULT),
                'email'       => 'siti@mail.com',
                'role'        => 'member',
                'created_at'  => '2024-06-30 10:01:00',
                'updated_at'  => '2024-06-30 10:01:00',
            ],
            [
                'user_id'     => 'FKS20240630-0004',
                'fullname'    => 'Dimas Saputra',
                'username'    => 'dimas',
                'password'    => password_hash('password3', PASSWORD_DEFAULT),
                'email'       => 'dimas@mail.com',
                'role'        => 'member',
                'created_at'  => '2024-06-30 10:02:00',
                'updated_at'  => '2024-06-30 10:02:00',
            ],
            [
                'user_id'     => 'FKS20240630-0005',
                'fullname'    => 'Ayu Lestari',
                'username'    => 'ayul',
                'password'    => password_hash('password4', PASSWORD_DEFAULT),
                'email'       => 'ayu@mail.com',
                'role'        => 'member',
                'created_at'  => '2024-06-30 10:03:00',
                'updated_at'  => '2024-06-30 10:03:00',
            ],
            [
                'user_id'     => 'FKS20240630-0006',
                'fullname'    => 'Budi Santoso',
                'username'    => 'budis',
                'password'    => password_hash('password5', PASSWORD_DEFAULT),
                'email'       => 'budi@mail.com',
                'role'        => 'member',
                'created_at'  => '2024-06-30 10:04:00',
                'updated_at'  => '2024-06-30 10:04:00',
            ],
        ];

        // Insert batch ke tabel 'tbl_members'
        $this->db->table('tbl_members')->insertBatch($data);
    }
} 