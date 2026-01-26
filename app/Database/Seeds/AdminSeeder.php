<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // 1) Buscar rol admin
        $roleRow = $this->db->table('roles')
            ->select('id')
            ->where('nombre', 'admin')
            ->get()
            ->getRowArray();

        if (!$roleRow) {
            echo "❌ No existe el rol 'admin' en la tabla roles. Crea ese rol primero.\n";
            return;
        }

        $roleId = (int) $roleRow['id'];

        // 2) Si ya existe el admin, no insertar de nuevo
        $email = 'admin@tu-dominio.com';

        $exists = $this->db->table('users')
            ->select('id')
            ->where('email', $email)
            ->get()
            ->getRowArray();

        if ($exists) {
            echo "ℹ️ Ya existe un usuario admin con email {$email}. No se insertó nuevamente.\n";
            return;
        }

        // 3) Crear admin
        $hash = password_hash('Admin#1234', PASSWORD_BCRYPT);

        $this->db->table('users')->insert([
            'microempresa_id' => null,
            'role_id'         => $roleId,
            'name'            => 'Admin',
            'email'           => $email,
            'password_hash'   => $hash,
            'is_active'       => 1,
            'created_at'      => date('Y-m-d H:i:s'),
            'updated_at'      => date('Y-m-d H:i:s'),
        ]);

        echo "✅ Admin creado correctamente.\n";
        echo "Email: {$email}\n";
        echo "Password: Admin#1234\n";
    }
}
