<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'name'       => 'Super Admin',
            'email'      => 'admin@UM MART.com',
            'password'   => password_hash('password', PASSWORD_DEFAULT),
            'phone'      => '081234567890',
            'role'       => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Insert into the users table
        $this->db->table('users')->insert($data);
    }
}
