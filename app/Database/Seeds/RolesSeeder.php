<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run()
    {
        $roles = ['admin', 'microempresa_P', 'vendedor'];

        foreach ($roles as $rol) {
            $exists = $this->db->table('roles')->where('nombre', $rol)->get()->getRowArray();

            if (!$exists) {
                $this->db->table('roles')->insert([
                    'nombre'     => $rol,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

                echo "✅ Rol creado: {$rol}\n";
            } else {
                echo "ℹ️ Ya existe rol: {$rol}\n";
            }
        }
    }
}
