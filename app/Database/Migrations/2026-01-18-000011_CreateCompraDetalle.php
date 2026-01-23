<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCompraDetalle extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type'=>'INT','unsigned'=>true,'auto_increment'=>true],
            'compra_id'   => ['type'=>'INT','unsigned'=>true],
            'producto_id' => ['type'=>'INT','unsigned'=>true],
            'cantidad'    => ['type'=>'INT','unsigned'=>true,'default'=>1],
            'precio'      => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>0.00],
            'subtotal'    => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>0.00],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('compra_id');
        $this->forge->addKey('producto_id');

        $this->forge->addForeignKey('compra_id', 'compras', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('producto_id', 'productos', 'id', 'RESTRICT', 'CASCADE');

        $this->forge->createTable('compra_detalle', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('compra_detalle', true);
    }
}
