<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPlanToMicroempresas extends Migration
{
    public function up()
    {
        $this->forge->addColumn('microempresas', [
            'plan_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true,'after'=>'nit'],
        ]);

        $this->db->query('ALTER TABLE microempresas ADD CONSTRAINT fk_micro_plan FOREIGN KEY (plan_id) REFERENCES planes(id)');
    }

    public function down()
    {
        $this->db->query('ALTER TABLE microempresas DROP FOREIGN KEY fk_micro_plan');
        $this->forge->dropColumn('microempresas', 'plan_id');
    }
}
