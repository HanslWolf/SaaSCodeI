<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMicroempresasTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'nombre' => ['type'=>'VARCHAR','constraint'=>150],
            'nit' => ['type'=>'VARCHAR','constraint'=>30,'null'=>true],
            'estado' => ['type'=>'TINYINT','constraint'=>1,'default'=>1], // 1 activo, 0 inactivo
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nit'); // opcional
        $this->forge->createTable('microempresas');
    }

    public function down()
    {
        $this->forge->dropTable('microempresas');
    }
}
