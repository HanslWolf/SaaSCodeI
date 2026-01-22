<?php

namespace App\Models;

use CodeIgniter\Model;

class CompraDetalleModel extends Model
{
    protected $table = 'compra_detalle';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'compra_id','producto_id','cantidad','precio','subtotal'
    ];
}
