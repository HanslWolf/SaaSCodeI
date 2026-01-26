<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCategoriasTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'microempresa_id'=> ['type' => 'INT', 'unsigned' => true],
            'nombre'         => ['type' => 'VARCHAR', 'constraint' => 120],
            'estado'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('microempresa_id');
        $this->forge->addKey(['microempresa_id', 'nombre']);

        $this->forge->addForeignKey('microempresa_id', 'microempresas', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('categorias', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('categorias', true);
    }
}
