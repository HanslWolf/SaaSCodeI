<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PlanesSeeder extends Seeder
{
    public function run()
    {
        $planes = [
            [
                'nombre' => 'Basico',
                'precio_mensual' => 0,
                'limite_usuarios' => 3,
                'limite_productos' => 100,
                'is_active' => 1,
            ],
            [
                'nombre' => 'Premium',
                'precio_mensual' => 49.90,
                'limite_usuarios' => 20,
                'limite_productos' => 5000,
                'is_active' => 1,
            ],
        ];

        foreach ($planes as $plan) {
            $exists = $this->db->table('planes')
                ->where('nombre', $plan['nombre'])
                ->get()
                ->getRowArray();

            $data = array_merge($plan, [
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            if ($exists) {
                $this->db->table('planes')
                    ->where('id', $exists['id'])
                    ->update($data);
            } else {
                $data['created_at'] = date('Y-m-d H:i:s');
                $this->db->table('planes')->insert($data);
            }
        }
    }
}
