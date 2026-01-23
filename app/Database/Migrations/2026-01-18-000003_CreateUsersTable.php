<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'microempresa_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true],
            'role_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'name' => ['type'=>'VARCHAR','constraint'=>120],
            'email' => ['type'=>'VARCHAR','constraint'=>150],
            'password_hash' => ['type'=>'VARCHAR','constraint'=>255],
            'is_active' => ['type'=>'TINYINT','constraint'=>1,'default'=>1],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->addKey('microempresa_id');
        $this->forge->addKey('role_id');

        $this->forge->addForeignKey('microempresa_id', 'microempresas', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'RESTRICT', 'CASCADE');

        $this->forge->createTable('users', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('users', true);
    }
}
