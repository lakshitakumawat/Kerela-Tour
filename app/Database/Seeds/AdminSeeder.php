<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $admins = [
            [
                'name' => 'Admin',
                'email' => 'admin@kerala.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'mobile' => '1234567890',
                'address' => 'Kerala',
                'role' => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Guddu Admin',
                'email' => 'guddu2747@gmail.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'mobile' => '1234567890',
                'address' => 'Kerala',
                'role' => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        foreach ($admins as $data) {
            $exists = $this->db->table('users')->where('email', $data['email'])->get()->getRow();
            if (!$exists) {
                $this->db->table('users')->insert($data);
            } else {
                $this->db->table('users')->where('email', $data['email'])->update(['role' => 'admin']);
            }
        }
    }
}
