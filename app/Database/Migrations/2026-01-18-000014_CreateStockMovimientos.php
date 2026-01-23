<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStockMovimientos extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'microempresa_id'=> ['type' => 'INT', 'unsigned' => true],
            'producto_id'    => ['type' => 'INT', 'unsigned' => true],
            'tipo'           => ['type' => 'VARCHAR', 'constraint' => 10],
            'motivo'         => ['type' => 'VARCHAR', 'constraint' => 30],
            'ref_id'         => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'cantidad'       => ['type' => 'INT', 'default' => 0],
            'stock_antes'    => ['type' => 'INT', 'default' => 0],
            'stock_despues'  => ['type' => 'INT', 'default' => 0],
            'nota'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('microempresa_id');
        $this->forge->addKey('producto_id');
        $this->forge->addKey('ref_id');

        $this->forge->addForeignKey('microempresa_id', 'microempresas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('producto_id', 'productos', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('stock_movimientos', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('stock_movimientos', true);
    }
}
