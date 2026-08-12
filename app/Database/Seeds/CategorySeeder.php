<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{

    public function run()
    {
        $categories = [
            ['name' => 'Gadget', 'slug' => 'gadget'],
            ['name' => 'AI', 'slug' => 'ai'],
            ['name' => 'Sains', 'slug' => 'sains'],
            ['name' => 'Internet', 'slug' => 'internet'],
            ['name' => 'Media Sosial', 'slug' => 'media-sosial'],
            ['name' => 'Telekomunikasi', 'slug' => 'telekomunikasi'],
            ['name' => 'Startup', 'slug' => 'startup'],
            ['name' => 'Game', 'slug' => 'game'],
            ['name' => 'Bisnis Teknologi', 'slug' => 'bisnis-teknologi'],
            ['name' => 'Otomotif', 'slug' => 'otomotif'],
        ];

        $now = date('Y-m-d H:i:s');

        foreach ($categories as &$category) {
            $category['created_at'] = $now;
            $category['updated_at'] = $now;
        }

        $this->db->table('categories')->insertBatch($categories);
    }
}
