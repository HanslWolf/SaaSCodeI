<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductoModel extends Model
{
    protected $table      = 'productos';
    protected $primaryKey = 'id';

    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'microempresa_id',
        'categoria_id',
        'nombre',
        'imagen',
        'sku',
        'descripcion',
        'precio',
        'costo',
        'stock',
        'stock_minimo',
        'unidad',
        'is_active',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
