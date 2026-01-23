<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProveedores extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'microempresa_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'nombre'          => ['type'=>'VARCHAR','constraint'=>120],
            'nit'             => ['type'=>'VARCHAR','constraint'=>30,'null'=>true],
            'telefono'        => ['type'=>'VARCHAR','constraint'=>30,'null'=>true],
            'email'           => ['type'=>'VARCHAR','constraint'=>120,'null'=>true],
            'direccion'       => ['type'=>'VARCHAR','constraint'=>200,'null'=>true],
            'metodo_pago'     => ['type'=>'VARCHAR','constraint'=>50,'null'=>true],
            'banco'           => ['type'=>'VARCHAR','constraint'=>80,'null'=>true],
            'nro_cuenta'      => ['type'=>'VARCHAR','constraint'=>60,'null'=>true],
            'titular_cuenta'  => ['type'=>'VARCHAR','constraint'=>120,'null'=>true],
            'is_active'       => ['type'=>'TINYINT','constraint'=>1,'default'=>1],
            'created_at'      => ['type'=>'DATETIME','null'=>true],
            'updated_at'      => ['type'=>'DATETIME','null'=>true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('microempresa_id');

        $this->forge->addForeignKey('microempresa_id', 'microempresas', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('proveedores', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('proveedores', true);
    }
}
