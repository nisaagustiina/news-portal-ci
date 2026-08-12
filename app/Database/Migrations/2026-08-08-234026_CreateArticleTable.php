<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateArticleTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'title'             => ['type' => 'varchar', 'constraint' => 255],
            'slug'              => ['type' => 'varchar', 'constraint' => 255],
            'category_id'       => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'intro'             => ['type' => 'text', 'null' => true],
            'content'           => ['type' => 'text'],
            'posted_by_alias'   => ['type' => 'varchar', 'constraint' => 100],
            'cover'             => ['type' => 'varchar', 'constraint' => 255],
            'banner'            => ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'publish'           => ['type' => 'boolean', 'default' => 1],
            'publish_time'      => ['type' => 'date'],
            'created_at'        => ['type' => 'datetime', 'null' => true],
            'updated_at'        => ['type' => 'datetime', 'null' => true]
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('category_id');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'CASCADE', 'RESTRICT');

        $this->forge->createTable('articles');
    }

    public function down()
    {
        $this->forge->dropTable('articles');
    }
}
