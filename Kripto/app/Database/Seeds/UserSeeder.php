<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Data user dummy untuk testing
        $data = [
            [
                'username'   => 'admin',
                'email'      => 'admin@example.com',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'moderator',
                'email'      => 'moderator@example.com',
                'password'   => password_hash('moderator123', PASSWORD_DEFAULT),
                'role'       => 'moderator',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'user',
                'email'      => 'user@example.com',
                'password'   => password_hash('user123', PASSWORD_DEFAULT),
                'role'       => 'user',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // Insert data ke tabel users
        $this->db->table('users')->insertBatch($data);
        
        echo "User seeder berhasil dijalankan!" . PHP_EOL;
        echo "Login dengan:" . PHP_EOL;
        echo "Admin: admin@example.com / admin123" . PHP_EOL;
        echo "Moderator: moderator@example.com / moderator123" . PHP_EOL;
        echo "User: user@example.com / user123" . PHP_EOL;
    }
}