<?php

namespace App\Models;

use CodeIgniter\Model;

class PlanModel extends Model
{
    protected $table = 'planes';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['nombre','precio_mensual','limite_usuarios','limite_productos','is_active'];
    protected $useTimestamps = true;
}
