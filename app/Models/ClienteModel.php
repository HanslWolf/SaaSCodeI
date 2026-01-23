<?php

namespace App\Models;

use CodeIgniter\Model;

class ClienteModel extends Model
{
    protected $table            = 'clientes';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'microempresa_id',
        'nombre',
        'nit_ci',
        'telefono',
        'email',
        'direccion',
        'is_active',
        'is_generico',
        'created_at',
        'updated_at',
    ];

    protected $validationRules = [
        'microempresa_id' => 'required|is_natural_no_zero',
        'nombre'          => 'required|min_length[2]|max_length[120]',
        'email'           => 'permit_empty|valid_email|max_length[120]',
        'telefono'        => 'permit_empty|max_length[30]',
        'nit_ci'          => 'permit_empty|max_length[30]',
        'direccion'       => 'permit_empty|max_length[180]',
    ];

    /**
     * Crea (si no existe) el cliente genérico "Consumidor Final" para esta microempresa
     * y devuelve su registro.
     */
    public function ensureGenerico(int $microId): array
    {
        $gen = $this->where('microempresa_id', $microId)
                    ->where('is_generico', 1)
                    ->first();

        if ($gen) {
            return $gen;
        }

        $id = $this->insert([
            'microempresa_id' => $microId,
            'nombre'          => 'Consumidor Final',
            'nit_ci'          => null,
            'telefono'        => null,
            'email'           => null,
            'direccion'       => null,
            'is_active'       => 1,
            'is_generico'     => 1,
        ], true);

        return $this->find($id);
    }
}
