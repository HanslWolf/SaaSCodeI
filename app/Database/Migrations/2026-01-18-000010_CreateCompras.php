<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCompras extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type'=>'INT','unsigned'=>true,'auto_increment'=>true],
            'microempresa_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'proveedor_id'    => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'fecha'           => ['type'=>'DATE'],
            'total'           => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>0.00],
            'estado'          => ['type'=>'VARCHAR','constraint'=>20,'default'=>'pagado'],
            'notas'           => ['type'=>'TEXT','null'=>true],
            'created_at'      => ['type'=>'DATETIME','null'=>true],
            'updated_at'      => ['type'=>'DATETIME','null'=>true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('microempresa_id');
        $this->forge->addKey('proveedor_id');

        $this->forge->addForeignKey('microempresa_id', 'microempresas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('proveedor_id', 'proveedores', 'id', 'RESTRICT', 'CASCADE');

        $this->forge->createTable('compras', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('compras', true);
    }
}
