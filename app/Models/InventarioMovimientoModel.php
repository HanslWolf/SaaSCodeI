<?php

namespace App\Models;

use CodeIgniter\Model;

class InventarioMovimientoModel extends Model
{
    protected $table = 'stock_movimientos';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'microempresa_id',
        'producto_id',
        'tipo',
        'cantidad',
        'stock_antes',
        'stock_despues',
        'motivo',
        'ref_id',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = false;
    //protected $createdField  = 'created_at';
    //protected $updatedField  = 'updated_at';

    protected $returnType = 'array';

    protected $validationRules = [
        'microempresa_id' => 'required|is_natural_no_zero',
        'producto_id'     => 'required|is_natural_no_zero',
        'tipo'            => 'required|in_list[inicial,ajuste,compra,venta]',
        'cantidad'        => 'required|integer',
        'stock_antes'     => 'required|integer',
        'stock_despues'   => 'required|integer',
    ];
}
