<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('planes')->insertBatch([
            [
                'nombre' => 'Basico',
                'precio_mensual' => 0,
                'limite_usuarios' => 3,
                'limite_productos' => 100,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nombre' => 'Premium',
                'precio_mensual' => 49.90,
                'limite_usuarios' => 20,
                'limite_productos' => 5000,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ]);
    }
}
