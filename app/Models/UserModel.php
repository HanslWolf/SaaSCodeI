<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'microempresa_id','role_id','name','email','password_hash','is_active'
    ];

    protected $useTimestamps = true;

    protected $returnType = 'array';

    public function withRoleAndEmpresa()
    {
        return $this->select('users.*, roles.nombre as role, microempresas.nombre as microempresa')
            ->join('roles', 'roles.id = users.role_id')
            ->join('microempresas', 'microempresas.id = users.microempresa_id', 'left');
    }
    public function findByEmailWithRole(string $email)
{
    return $this->select('users.*, roles.nombre as role_name')
        ->join('roles', 'roles.id = users.role_id')
        ->where('users.email', $email)
        ->first();
}

}
