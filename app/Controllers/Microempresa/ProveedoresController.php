<?php

namespace App\Controllers\Microempresa;

use App\Controllers\BaseController;
use App\Models\ProveedorModel;
use App\Models\ProductoModel;

class ProveedoresController extends BaseController
{
    private function ensureMicroempresa()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login');
        }

        if (session()->get('role_name') !== 'microempresa_P') {
            return redirect()->to('/login')->with('error', 'No autorizado.');
        }

        if (!session()->get('microempresa_id')) {
            return redirect()->to('/login')->with('error', 'Sesión inválida (microempresa no asignada).');
        }

        return null;
    }

    public function index()
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $model = new ProveedorModel();
        $proveedores = $model->where('microempresa_id', $microId)
                             ->orderBy('id', 'DESC')
                             ->findAll();

        return view('microempresa/proveedores/index', [
            'proveedores' => $proveedores
        ]);
    }

    public function create()
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        return view('microempresa/proveedores/create');
    }

    public function store()
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $data = [
            'microempresa_id' => $microId,
            'nombre'          => trim((string)$this->request->getPost('nombre')),
            'telefono'        => trim((string)$this->request->getPost('telefono')),
            'email'           => trim((string)$this->request->getPost('email')),
            'direccion'       => trim((string)$this->request->getPost('direccion')),
            'nit'             => trim((string)$this->request->getPost('nit')),
            'metodo_pago'     => trim((string)$this->request->getPost('metodo_pago')),
            'banco'           => trim((string)$this->request->getPost('banco')),
            'nro_cuenta'      => trim((string)$this->request->getPost('nro_cuenta')),
            'titular_cuenta'  => trim((string)$this->request->getPost('titular_cuenta')),
            'is_active'       => 1,
        ];

        $model = new ProveedorModel();
        if (!$model->insert($data)) {
            return redirect()->back()->withInput()->with('error', implode(' | ', $model->errors()));
        }

        $proveedorId = (int)$model->getInsertID();

        return redirect()->to('/microempresa/proveedores/'.$proveedorId.'/productos')
            ->with('msg', 'Proveedor creado. Asigna al menos 2 productos.');
    }

    public function edit($id)
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $model = new ProveedorModel();
        $proveedor = $model->where('microempresa_id', $microId)
                           ->where('id', (int)$id)
                           ->first();

        if (!$proveedor) {
            return redirect()->to('/microempresa/proveedores')->with('error', 'Proveedor no encontrado');
        }

        return view('microempresa/proveedores/edit', [
            'proveedor' => $proveedor
        ]);
    }

    public function update($id)
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $model = new ProveedorModel();
        $proveedor = $model->where('microempresa_id', $microId)
                           ->where('id', (int)$id)
                           ->first();

        if (!$proveedor) {
            return redirect()->to('/microempresa/proveedores')->with('error', 'Proveedor no encontrado');
        }

        $data = [
            'nombre'        => trim((string)$this->request->getPost('nombre')),
            'telefono'      => trim((string)$this->request->getPost('telefono')),
            'email'         => trim((string)$this->request->getPost('email')),
            'direccion'     => trim((string)$this->request->getPost('direccion')),
            'nit'           => trim((string)$this->request->getPost('nit')),
            'metodo_pago'   => trim((string)$this->request->getPost('metodo_pago')),
            'banco'         => trim((string)$this->request->getPost('banco')),
            'nro_cuenta'    => trim((string)$this->request->getPost('nro_cuenta')),
            'titular_cuenta'=> trim((string)$this->request->getPost('titular_cuenta')),
        ];

        if (!$model->update((int)$id, $data)) {
            return redirect()->back()->withInput()->with('error', implode(' | ', $model->errors()));
        }

        return redirect()->to('/microempresa/proveedores')->with('msg', 'Proveedor actualizado');
    }

    public function toggle($id)
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $model = new ProveedorModel();
        $prov = $model->where('microempresa_id', $microId)
                      ->where('id', (int)$id)
                      ->first();

        if (!$prov) {
            return redirect()->to('/microempresa/proveedores')->with('error', 'Proveedor no encontrado');
        }

        $nuevo = ((int)$prov['is_active'] === 1) ? 0 : 1;
        $model->update((int)$id, ['is_active' => $nuevo]);

        return redirect()->to('/microempresa/proveedores')->with('msg', 'Estado actualizado');
    }

    public function delete($id)
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $model = new ProveedorModel();
        $prov = $model->where('microempresa_id', $microId)
                      ->where('id', (int)$id)
                      ->first();

        if (!$prov) {
            return redirect()->to('/microempresa/proveedores')->with('error', 'Proveedor no encontrado');
        }

        $model->delete((int)$id);

        return redirect()->to('/microempresa/proveedores')->with('msg', 'Proveedor eliminado');
    }

    // ============================================================
    // ✅ PRODUCTOS QUE SUMINISTRA
    // ============================================================

    public function productos($proveedorId)
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $proveedorId = (int) $proveedorId;

        $provModel = new ProveedorModel();
        $proveedor = $provModel->where('microempresa_id', $microId)
                               ->where('id', $proveedorId)
                               ->first();

        if (!$proveedor) {
            return redirect()->to('/microempresa/proveedores')->with('error', 'Proveedor no encontrado');
        }

        $db = db_connect();

        // Productos del micro (con nombre de categoria)
        $productos = $db->table('productos p')
            ->select('p.id, p.nombre, p.sku, p.precio, c.nombre as categoria_nombre')
            ->join('categorias c', 'c.id = p.categoria_id', 'left')
            ->where('p.microempresa_id', $microId)
            ->orderBy('p.id', 'DESC')
            ->get()->getResultArray();

        // Productos ya asignados al proveedor
        $asignados = $db->table('proveedor_productos')
            ->select('producto_id')
            ->where('proveedor_id', $proveedorId)
            ->get()->getResultArray();

        $asignadosIds = array_map(fn($r) => (int)$r['producto_id'], $asignados);

        return view('microempresa/proveedores/productos', [
            'proveedor'     => $proveedor,
            'productos'     => $productos,
            'asignadosIds'  => $asignadosIds,
        ]);
    }

    public function guardarProductos($proveedorId)
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $proveedorId = (int) $proveedorId;

        $provModel = new ProveedorModel();
        $proveedor = $provModel->where('microempresa_id', $microId)
                               ->where('id', $proveedorId)
                               ->first();

        if (!$proveedor) {
            return redirect()->to('/microempresa/proveedores')->with('error', 'Proveedor no encontrado');
        }

        $seleccion = $this->request->getPost('productos');
        $seleccion = is_array($seleccion) ? array_map('intval', $seleccion) : [];

        if (count($seleccion) < 2) {
            return redirect()->back()->withInput()->with('error', 'Debes asignar al menos 2 productos al proveedor.');
        }

        $productoModel = new ProductoModel();
        $productosValidos = $productoModel->where('microempresa_id', $microId)
            ->whereIn('id', $seleccion)
            ->findAll();

        $validIds = array_map(fn($p) => (int)$p['id'], $productosValidos);

        if (count($validIds) < 2) {
            return redirect()->back()->withInput()->with('error', 'Selecciona al menos 2 productos válidos de tu microempresa.');
        }

        $db = db_connect();

        // ✅ borramos asignaciones anteriores
        $db->table('proveedor_productos')->where('proveedor_id', $proveedorId)->delete();

        // ✅ insertamos nuevas
        $batch = [];
        $now = date('Y-m-d H:i:s');
        foreach ($validIds as $prodId) {
            $batch[] = [
                'proveedor_id' => $proveedorId,
                'producto_id'  => (int)$prodId,
                'created_at'   => $now,
            ];
        }
        $db->table('proveedor_productos')->insertBatch($batch);

        return redirect()->to('/microempresa/proveedores/'.$proveedorId.'/productos')
                         ->with('msg', 'Productos asignados correctamente');
    }
}
