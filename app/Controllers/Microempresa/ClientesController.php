<?php

namespace App\Controllers\Microempresa;

use App\Controllers\BaseController;
use App\Models\ClienteModel;

class ClientesController extends BaseController
{
    private function ensureMicroempresa()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login');
        }

        $role = session()->get('role_name');
        if (!in_array($role, ['microempresa_P', 'vendedor'], true)) {
            return redirect()->to('/login')->with('error', 'No autorizado.');
        }

        if (!session()->get('microempresa_id')) {
            return redirect()->to('/login')->with('error', 'Sesión inválida (microempresa no asignada).');
        }

        return null;
    }

    private function requirePropietario()
    {
        if (session()->get('role_name') !== 'microempresa_P') {
            return redirect()->to(site_url('microempresa/clientes'))
                ->with('error', 'Solo el propietario puede realizar esta acción.');
        }
        return null;
    }

    public function index()
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $q = trim((string) $this->request->getGet('q'));

        $model = new ClienteModel();
        $generico = $model->ensureGenerico($microId);

        $builder = $model->where('microempresa_id', $microId);

        if ($q !== '') {
            $builder->groupStart()
                ->like('nombre', $q)
                ->orLike('nit_ci', $q)
                ->orLike('telefono', $q)
                ->orLike('email', $q)
            ->groupEnd();
        }

        $clientes = $builder->orderBy('is_generico', 'DESC')
                            ->orderBy('id', 'DESC')
                            ->findAll();

        return view('microempresa/clientes/index', [
            'clientes' => $clientes,
            'q'        => $q,
            'generico' => $generico,
        ]);
    }

    public function create()
    {
        if ($r = $this->ensureMicroempresa()) return $r;
        return view('microempresa/clientes/create');
    }

    public function store()
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $data = [
            'microempresa_id' => $microId,
            'nombre'          => trim((string)$this->request->getPost('nombre')),
            'nit_ci'          => trim((string)$this->request->getPost('nit_ci')) ?: null,
            'telefono'        => trim((string)$this->request->getPost('telefono')) ?: null,
            'email'           => trim((string)$this->request->getPost('email')) ?: null,
            'direccion'       => trim((string)$this->request->getPost('direccion')) ?: null,
            'is_active'       => 1,
            'is_generico'     => 0,
        ];

        $model = new ClienteModel();
        if (!$model->insert($data)) {
            return redirect()->back()->withInput()->with('error', implode(' | ', $model->errors()));
        }

        return redirect()->to(site_url('microempresa/clientes'))->with('msg', 'Cliente creado');
    }

    public function edit($id)
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $model = new ClienteModel();

        $cliente = $model->where('microempresa_id', $microId)
                         ->where('id', (int)$id)
                         ->first();

        if (!$cliente) return redirect()->to(site_url('microempresa/clientes'))->with('error', 'Cliente no encontrado');

        if ((int)$cliente['is_generico'] === 1) {
            return redirect()->to(site_url('microempresa/clientes'))->with('error', 'El cliente genérico no se edita.');
        }

        return view('microempresa/clientes/edit', ['cliente' => $cliente]);
    }

    public function update($id)
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $model = new ClienteModel();

        $cliente = $model->where('microempresa_id', $microId)
                         ->where('id', (int)$id)
                         ->first();

        if (!$cliente) return redirect()->to(site_url('microempresa/clientes'))->with('error', 'Cliente no encontrado');

        if ((int)$cliente['is_generico'] === 1) {
            return redirect()->to(site_url('microempresa/clientes'))->with('error', 'El cliente genérico no se edita.');
        }

        $data = [
            'nombre'    => trim((string)$this->request->getPost('nombre')),
            'nit_ci'    => trim((string)$this->request->getPost('nit_ci')) ?: null,
            'telefono'  => trim((string)$this->request->getPost('telefono')) ?: null,
            'email'     => trim((string)$this->request->getPost('email')) ?: null,
            'direccion' => trim((string)$this->request->getPost('direccion')) ?: null,
        ];

        if (!$model->update((int)$id, $data)) {
            return redirect()->back()->withInput()->with('error', implode(' | ', $model->errors()));
        }

        return redirect()->to(site_url('microempresa/clientes'))->with('msg', 'Cliente actualizado');
    }

    public function toggle($id)
    {
        if ($r = $this->ensureMicroempresa()) return $r;
        if ($r = $this->requirePropietario()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $model = new ClienteModel();

        $cliente = $model->where('microempresa_id', $microId)
                         ->where('id', (int)$id)
                         ->first();

        if (!$cliente) return redirect()->to(site_url('microempresa/clientes'))->with('error', 'Cliente no encontrado');

        if ((int)$cliente['is_generico'] === 1) {
            return redirect()->to(site_url('microempresa/clientes'))->with('error', 'El cliente genérico no se desactiva.');
        }

        $nuevo = ((int)$cliente['is_active'] === 1) ? 0 : 1;
        $model->update((int)$id, ['is_active' => $nuevo]);

        return redirect()->to(site_url('microempresa/clientes'))->with('msg', 'Estado actualizado');
    }

    public function delete($id)
    {
        if ($r = $this->ensureMicroempresa()) return $r;
        if ($r = $this->requirePropietario()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $model = new ClienteModel();

        $cliente = $model->where('microempresa_id', $microId)
                         ->where('id', (int)$id)
                         ->first();

        if (!$cliente) return redirect()->to(site_url('microempresa/clientes'))->with('error', 'Cliente no encontrado');

        if ((int)$cliente['is_generico'] === 1) {
            return redirect()->to(site_url('microempresa/clientes'))->with('error', 'El cliente genérico no se elimina.');
        }

        $model->delete((int)$id);
        return redirect()->to(site_url('microempresa/clientes'))->with('msg', 'Cliente eliminado');
    }

    /**
     * Historial de compras (si ya existe la tabla ventas)
     * - Soporta columnas cliente_id o id_cliente.
     * - Si no existe ninguna, no rompe (muestra vacío).
     */
    public function historial($id)
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $clienteId = (int) $id;

        $model = new ClienteModel();
        $cliente = $model->where('microempresa_id', $microId)
                         ->where('id', $clienteId)
                         ->first();

        if (!$cliente) {
            return redirect()->to(site_url('microempresa/clientes'))->with('error', 'Cliente no encontrado');
        }

        $db = db_connect();
        $ventas = [];
        $ventasDisponibles = $db->tableExists('ventas');

        // Esto lo mandamos a la vista para que puedas mostrar un aviso si falta columna
        $historialSoportado = false;
        $columnaCliente = null;

        if ($ventasDisponibles) {
            // Detectar columnas reales de la tabla ventas
            $fields = $db->getFieldNames('ventas');

            if (in_array('cliente_id', $fields, true)) {
                $columnaCliente = 'cliente_id';
                $historialSoportado = true;
            } elseif (in_array('id_cliente', $fields, true)) {
                $columnaCliente = 'id_cliente';
                $historialSoportado = true;
            }

            if ($historialSoportado) {
                $ventas = $db->table('ventas')
                    ->where('microempresa_id', $microId)
                    ->where($columnaCliente, $clienteId)
                    ->orderBy('id', 'DESC')
                    ->get()
                    ->getResultArray();
            }
        }

        return view('microempresa/clientes/historial', [
            'cliente'            => $cliente,
            'ventas'             => $ventas,
            'ventasDisponibles'  => $ventasDisponibles,
            'historialSoportado' => $historialSoportado,
            'columnaCliente'     => $columnaCliente,
        ]);
    }

    /**
     * Endpoint simple de búsqueda (útil para POS después)
     * GET /microempresa/clientes/search?q=...
     */
    public function search()
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $q = trim((string) $this->request->getGet('q'));

        $model = new ClienteModel();
        $model->ensureGenerico($microId);

        if ($q === '') {
            return $this->response->setJSON([]);
        }

        $clientes = $model->where('microempresa_id', $microId)
            ->groupStart()
                ->like('nombre', $q)
                ->orLike('nit_ci', $q)
                ->orLike('telefono', $q)
                ->orLike('email', $q)
            ->groupEnd()
            ->orderBy('is_generico', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll(20);

        return $this->response->setJSON($clientes);
    }
}
