<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateVentas extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'microempresa_id'=> ['type' => 'INT', 'unsigned' => true],
            'user_id'        => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'total'          => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('microempresa_id');
        $this->forge->addKey('user_id');

        $this->forge->addForeignKey('microempresa_id', 'microempresas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'SET NULL', 'CASCADE');

        $this->forge->createTable('ventas', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('ventas', true);
    }
}
