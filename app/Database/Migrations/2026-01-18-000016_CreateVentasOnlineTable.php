<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateVentasOnlineTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'microempresa_id'=> ['type' => 'INT', 'unsigned' => true],
            'cliente_id'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'codigo'         => ['type' => 'VARCHAR', 'constraint' => 50],
            'total'          => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'estado'         => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'pendiente_pago'],
            'qr_payload'     => ['type' => 'TEXT', 'null' => true],
            'token'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('microempresa_id');
        $this->forge->addKey('cliente_id');
        $this->forge->addKey('codigo');
        $this->forge->addKey('token');

        $this->forge->addForeignKey('microempresa_id', 'microempresas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('cliente_id', 'clientes', 'id', 'SET NULL', 'CASCADE');

        $this->forge->createTable('ventas_online', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('ventas_online', true);
    }
}
