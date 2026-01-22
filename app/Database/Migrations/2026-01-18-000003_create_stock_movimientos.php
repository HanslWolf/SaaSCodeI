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
            'tipo'           => ['type' => 'VARCHAR', 'constraint' => 10], // IN | OUT | AJUSTE
            'motivo'         => ['type' => 'VARCHAR', 'constraint' => 30], // COMPRA | VENTA | AJUSTE
            'ref_id'         => ['type' => 'INT', 'unsigned' => true, 'null' => true], // compra_id / venta_id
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

        $this->forge->createTable('stock_movimientos', true);
    }

    public function down()
    {
        $this->forge->dropTable('stock_movimientos', true);
    }
}
