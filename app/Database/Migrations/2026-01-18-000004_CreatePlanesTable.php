<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePlanesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'nombre' => ['type'=>'VARCHAR','constraint'=>50],
            'precio_mensual' => ['type'=>'DECIMAL','constraint'=>'10,2','default'=>0],
            'limite_usuarios' => ['type'=>'INT','constraint'=>11,'default'=>3],
            'limite_productos' => ['type'=>'INT','constraint'=>11,'default'=>100],
            'is_active' => ['type'=>'TINYINT','constraint'=>1,'default'=>1],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nombre');
        $this->forge->createTable('planes', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('planes', true);
    }
}
