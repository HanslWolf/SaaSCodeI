<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProveedorProductos extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'proveedor_id'  => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'producto_id'   => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'precio_compra' => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>0.00,'null'=>true],
            'created_at'    => ['type'=>'DATETIME','null'=>true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey(['proveedor_id','producto_id'], false, true);
        $this->forge->addKey('proveedor_id');
        $this->forge->addKey('producto_id');

        $this->forge->addForeignKey('proveedor_id', 'proveedores', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('producto_id', 'productos', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('proveedor_productos', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('proveedor_productos', true);
    }
}
