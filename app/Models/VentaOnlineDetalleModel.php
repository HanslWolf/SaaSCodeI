<?php

namespace App\Models;

use CodeIgniter\Model;

class VentaOnlineDetalleModel extends Model
{
    protected $table      = 'ventas_online_detalle';
    protected $primaryKey = 'id';

    protected $returnType = 'array';
    protected $useAutoIncrement = true;

    // IMPORTANTE: si tu tabla NO tiene created_at/updated_at
    protected $useTimestamps = false;

    // IMPORTANTE: permitir campos reales
    protected $allowedFields = [
        'venta_id',
        'producto_id',
        'cantidad',
        'precio',
        'subtotal',
        'created_at',
    ];
}