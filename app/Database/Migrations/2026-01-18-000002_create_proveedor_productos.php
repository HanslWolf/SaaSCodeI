<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProveedorProductos extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type'=>'INT','constraint'=>10,'unsigned'=>true,'auto_increment'=>true],
            'proveedor_id'  => ['type'=>'INT','constraint'=>10,'unsigned'=>true],
            'producto_id'   => ['type'=>'BIGINT','unsigned'=>true], // si tus productos.id es BIGINT UNSIGNED

            'precio_compra' => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>0.00,'null'=>true],
            'created_at'    => ['type'=>'DATETIME','null'=>true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey(['proveedor_id','producto_id'], false, true);

        $this->forge->addForeignKey('proveedor_id', 'proveedores', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('producto_id', 'productos', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('proveedor_productos');
    }

    public function down()
    {
        $this->forge->dropTable('proveedor_productos');
    }
}
