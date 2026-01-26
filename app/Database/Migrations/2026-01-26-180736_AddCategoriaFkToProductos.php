<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCategoriaFkToProductos extends Migration
{
    public function up()
    {
        $this->db->query(
            'UPDATE productos p LEFT JOIN categorias c ON c.id = p.categoria_id ' .
            'SET p.categoria_id = NULL WHERE p.categoria_id IS NOT NULL AND c.id IS NULL'
        );

        $this->db->query(
            'ALTER TABLE productos ' .
            'ADD CONSTRAINT fk_productos_categoria ' .
            'FOREIGN KEY (categoria_id) REFERENCES categorias(id) ' .
            'ON DELETE SET NULL ON UPDATE CASCADE'
        );
    }

    public function down()
    {
        $this->db->query('ALTER TABLE productos DROP FOREIGN KEY fk_productos_categoria');
    }
}
