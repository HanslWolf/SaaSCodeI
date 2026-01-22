<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        // Roles
        $roles = [
            ['nombre' => 'admin'],
            ['nombre' => 'microempresa_P'],
            ['nombre' => 'vendedor'],
        ];
        $this->db->table('roles')->insertBatch($roles);

        // Microempresa inicial (sin "demo")
        $this->db->table('microempresas')->insert([
            'nombre' => 'Microempresa Principal',
            'nit' => '123456',
            'estado' => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $microId = $this->db->insertID();

        // Obtener role_id
        $roleAdmin = $this->db->table('roles')->where('nombre', 'admin')->get()->getRow()->id;
        $roleProp  = $this->db->table('roles')->where('nombre', 'microempresa_P')->get()->getRow()->id;
        $roleVend  = $this->db->table('roles')->where('nombre', 'vendedor')->get()->getRow()->id;

        // Usuarios iniciales (password: 123456)
        $this->db->table('users')->insertBatch([
            [
                'microempresa_id' => null,
                'role_id' => $roleAdmin,
                'name' => 'Administrador General',
                'email' => 'admin@saas.com',
                'password_hash' => password_hash('123456', PASSWORD_DEFAULT),
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'microempresa_id' => $microId,
                'role_id' => $roleProp,
                'name' => 'Propietario',
                'email' => 'propietario@saas.com',
                'password_hash' => password_hash('123456', PASSWORD_DEFAULT),
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'microempresa_id' => $microId,
                'role_id' => $roleVend,
                'name' => 'Vendedor',
                'email' => 'vendedor@saas.com',
                'password_hash' => password_hash('123456', PASSWORD_DEFAULT),
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ]);
    }
}
