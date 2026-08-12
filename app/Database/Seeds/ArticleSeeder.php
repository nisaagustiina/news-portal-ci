<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class ArticleSeeder extends Seeder
{
    public function run()
    {
        $categoryIds = $this->db->table('categories')->select('id')->get()->getResultArray();

        if (empty($categoryIds)) {
            echo "No categories.\n";
            return;
        }

        $categoryIds = array_column($categoryIds, 'id');

        $faker = Factory::create('id_ID');

        $aliases = ['redaksi', 'admin', 'kontributor'];
        $now     = date('Y-m-d H:i:s');

        $articles      = [];
        $usedSlugs     = [];
        $totalArticles = 20;

        for ($i = 0; $i < $totalArticles; $i++) {
            $title = rtrim($faker->sentence(rand(4, 8)), '.');
            $slug  = url_title($title, '-', true);

            $originalSlug = $slug;
            $suffix       = 1;
            while (in_array($slug, $usedSlugs, true)) {
                $slug = $originalSlug . '-' . $suffix++;
            }
            $usedSlugs[] = $slug;

            $articles[] = [
                'title'           => $title,
                'slug'            => $slug,
                'category_id'     => $categoryIds[array_rand($categoryIds)],
                'intro'           => $faker->sentence(rand(10, 16)),
                'content'         => implode("\n\n", $faker->paragraphs(rand(3, 6))),
                'posted_by_alias' => $aliases[array_rand($aliases)],
                'cover'           => null,
                'banner'          => null,
                'publish'         => $faker->boolean(85),
                'publish_time'    => $faker->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
                'created_at'      => $now,
                'updated_at'      => $now,
            ];
        }

        $this->db->table('articles')->insertBatch($articles);
    }
}
