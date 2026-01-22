<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCompraDetalle extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type'=>'BIGINT','unsigned'=>true,'auto_increment'=>true],
            'compra_id'   => ['type'=>'BIGINT','unsigned'=>true],
            'producto_id' => ['type'=>'BIGINT','unsigned'=>true],

            'cantidad'    => ['type'=>'INT','default'=>1],
            'precio'      => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>0.00],
            'subtotal'    => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>0.00],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('compra_id');
        $this->forge->addKey('producto_id');

        $this->forge->addForeignKey('compra_id', 'compras', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('producto_id', 'productos', 'id', 'RESTRICT', 'CASCADE');

        $this->forge->createTable('compra_detalle');
    }

    public function down()
    {
        $this->forge->dropTable('compra_detalle');
    }
}
