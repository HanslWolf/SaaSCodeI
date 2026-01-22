<?php

namespace App\Models;

use CodeIgniter\Model;

class VentaModel extends Model
{
    protected $table = 'ventas';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'microempresa_id',
        'cliente_id',
        'fecha',
        'total',
        'estado',
        'metodo_pago',
        'ref_pago',
        'notas',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = false;
}
