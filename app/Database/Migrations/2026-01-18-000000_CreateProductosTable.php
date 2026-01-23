<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductosTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'microempresa_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'categoria_id'    => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],

            'nombre'          => ['type' => 'VARCHAR', 'constraint' => 150],
            'imagen'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'sku'             => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'descripcion'     => ['type' => 'TEXT', 'null' => true],

            'precio'          => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'costo'           => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],

            // Stock puede seguir siendo INT UNSIGNED porque son cantidades (no IDs)
            'stock'           => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'stock_minimo'    => ['type' => 'INT', 'unsigned' => true, 'default' => 0],

            'unidad'          => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'is_active'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],

            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('microempresa_id');
        $this->forge->addKey('categoria_id');
        $this->forge->addKey('sku');

        $this->forge->addForeignKey('microempresa_id', 'microempresas', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('productos', true);
    }

    public function down()
    {
        $this->forge->dropTable('productos', true);
    }
}
