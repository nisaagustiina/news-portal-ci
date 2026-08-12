<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'varchar', 'constraint' => 100],
            'username'   => ['type' => 'varchar', 'constraint' => 100],
            'email'      => ['type' => 'varchar', 'constraint' => 100],
            'password'   => ['type' => 'varchar', 'constraint' => 255],
            'role'       => ['type' => 'enum', 'constraint' => ['admin', 'webdev'], 'default' => 'admin', 'null' => false],
            'created_at' => ['type' => 'datetime', 'null' => true],
            'updated_at' => ['type' => 'datetime', 'null' => true]
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');

        $this->forge->createTable('users');
    }

    public function down()
    {
        $this->forge->dropTable('users');
    }
}
