<?php

namespace App\Models;

use CodeIgniter\Model;

class ProveedorModel extends Model
{
    protected $table = 'proveedores';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'microempresa_id',
        'nombre','telefono','email','direccion','nit',
        'metodo_pago','banco','nro_cuenta','titular_cuenta',
        'is_active',
        'created_at','updated_at'
    ];

    protected $useTimestamps = true;

    protected $validationRules = [
        'nombre' => 'required|min_length[3]',
    ];
}
