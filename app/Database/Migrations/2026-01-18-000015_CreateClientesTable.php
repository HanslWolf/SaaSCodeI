<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateClientesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'microempresa_id'=> ['type' => 'INT', 'unsigned' => true],
            'nombre'         => ['type' => 'VARCHAR', 'constraint' => 120],
            'nit_ci'         => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'telefono'       => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'email'          => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'direccion'      => ['type' => 'VARCHAR', 'constraint' => 180, 'null' => true],
            'is_active'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'is_generico'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('microempresa_id');
        $this->forge->addKey(['microempresa_id', 'telefono']);
        $this->forge->addKey(['microempresa_id', 'email']);
        $this->forge->addKey(['microempresa_id', 'nit_ci']);

        $this->forge->addForeignKey('microempresa_id', 'microempresas', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('clientes', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('clientes', true);
    }
}
