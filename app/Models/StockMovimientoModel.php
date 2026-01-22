<?php

namespace App\Models;

use CodeIgniter\Model;

class StockMovimientoModel extends Model
{
    protected $table         = 'stock_movimientos';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'microempresa_id','producto_id','tipo','motivo','ref_id',
        'cantidad','stock_antes','stock_despues','nota','created_at'
    ];
    protected $useTimestamps = false;
}
