<?php

namespace App\Models;

use CodeIgniter\Model;

class VentaOnlineModel extends Model
{
    protected $table            = 'ventas_online';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'microempresa_id','cliente_id','codigo','total','estado','qr_payload','token',
        'created_at','updated_at'
    ];

    public function generarCodigo(): string
    {
        return 'VO-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }

    public function generarToken(): string
    {
        return bin2hex(random_bytes(32));
    }
}
