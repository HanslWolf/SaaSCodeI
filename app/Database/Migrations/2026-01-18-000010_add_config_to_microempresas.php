<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddConfigToMicroempresas extends Migration
{
    public function up()
    {
        $this->forge->addColumn('microempresas', [
            'direccion' => ['type'=>'VARCHAR', 'constraint'=>255, 'null'=>true, 'after'=>'nit'],
            'telefono'  => ['type'=>'VARCHAR', 'constraint'=>30, 'null'=>true, 'after'=>'direccion'],

            'moneda'    => ['type'=>'VARCHAR', 'constraint'=>10, 'default'=>'BOB', 'after'=>'telefono'],

            'impuesto_nombre' => ['type'=>'VARCHAR', 'constraint'=>50, 'default'=>'IVA', 'after'=>'moneda'],
            'impuesto_porcentaje' => ['type'=>'DECIMAL', 'constraint'=>'5,2', 'default'=>0, 'after'=>'impuesto_nombre'],

            'logo' => ['type'=>'VARCHAR', 'constraint'=>255, 'null'=>true, 'after'=>'impuesto_porcentaje'],

            // Horario JSON: {"lun":{"open":"08:00","close":"18:00","active":1}, ...}
            'horario' => ['type'=>'TEXT', 'null'=>true, 'after'=>'logo'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('microempresas', [
            'direccion','telefono','moneda','impuesto_nombre','impuesto_porcentaje','logo','horario'
        ]);
    }
}
