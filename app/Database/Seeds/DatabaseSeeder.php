<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $users = [
            [
                'name'     => 'Web Developer',
                'username' => 'webdev',
                'email'    => 'webdev@gmail.com',
                'password' => password_hash('W3bd3v#2026', PASSWORD_DEFAULT),
                'role'     => 'webdev',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name'     => 'Administrator',
                'username' => 'admin',
                'email'    => 'admin@gmail.com',
                'password' => password_hash('Ur4dm1in#', PASSWORD_DEFAULT),
                'role'     => 'admin',
                'created_at' => $now,
                'updated_at' => $now
            ]
        ];

        $this->db->table('users')->insertBatch($users);

        $this->call('CategorySeeder');
        $this->call('ArticleSeeder');
    }
}
