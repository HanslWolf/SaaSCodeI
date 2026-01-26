<?php

namespace App\Controllers\Microempresa;

use App\Controllers\BaseController;
use App\Models\ProductoModel;
use App\Models\CategoriaModel;

class ProductosController extends BaseController
{
    private function ensurePropietario()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login');
        }

        // dueño (microempresa_P)
        if (session()->get('role_name') !== 'microempresa_P') {
            return redirect()->to('/login')->with('error', 'No autorizado.');
        }

        //  microempresa
        if (!session()->get('microempresa_id')) {
            return redirect()->to('/login')->with('error', 'Sesión inválida (microempresa no asignada).');
        }

        return null;
    }

    public function index()
    {
        if ($r = $this->ensurePropietario()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $model = new ProductoModel();

        // IMPORTANTE: filtrar por microempresa_id
        $productos = $model
            ->select('productos.*, categorias.nombre as categoria_nombre')
            ->join('categorias', 'categorias.id = productos.categoria_id', 'left')
            ->where('productos.microempresa_id', $microId)
            ->orderBy('productos.id', 'DESC')
            ->findAll();

        return view('microempresa/productos/index', [
            'productos' => $productos
        ]);
    }

    public function create()
    {
        if ($r = $this->ensurePropietario()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $cats = new CategoriaModel();
        $categorias = $cats->where('microempresa_id', $microId)->orderBy('nombre', 'ASC')->findAll();

        return view('microempresa/productos/create', [
            'categorias' => $categorias
        ]);
    }

    public function store()
    {
        if ($r = $this->ensurePropietario()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $model = new ProductoModel();
        $categoriaId = $this->request->getPost('categoria_id') ?: null;

        if ($categoriaId) {
            $categoria = (new CategoriaModel())
                ->where('microempresa_id', $microId)
                ->where('id', (int)$categoriaId)
                ->first();

            if (!$categoria) {
                return redirect()->back()->withInput()->with('error', 'La categoría seleccionada no es válida.');
            }
        }

        $data = [
            'microempresa_id' => $microId,
            'categoria_id'    => $categoriaId ? (int)$categoriaId : null,
            'nombre'          => trim((string)$this->request->getPost('nombre')),
            'sku'             => trim((string)$this->request->getPost('sku')),
            'descripcion'     => $this->request->getPost('descripcion'),
            'precio'          => (float) $this->request->getPost('precio'),
            'costo'           => $this->request->getPost('costo') !== '' ? (float)$this->request->getPost('costo') : 0,
            'stock'           => (int) $this->request->getPost('stock'),
            'is_active'       => 1,
        ];

        // ✅ Subida de imagen (opcional)
        $file = $this->request->getFile('imagen');
        if ($file && $file->isValid() && !$file->hasMoved()) {

            // Validación básica (ajusta si quieres)
            $maxSize = 2 * 1024 * 1024; // 2MB
            if ($file->getSize() > $maxSize) {
                return redirect()->back()->withInput()->with('error', 'La imagen no debe superar 2MB.');
            }

            $mime = $file->getMimeType();
            $allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (!in_array($mime, $allowed, true)) {
                return redirect()->back()->withInput()->with('error', 'Formato de imagen inválido. Usa JPG, PNG o WEBP.');
            }

            // Asegura carpeta
            $dir = FCPATH . 'uploads/productos';
            if (!is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }

            $newName = $file->getRandomName();
            $file->move($dir, $newName);

            $data['imagen'] = 'uploads/productos/' . $newName;
        }

        if (!$model->insert($data)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' | ', $model->errors()));
        }

        if ((int)$data['stock'] <= 0) {
            return redirect()->to('/microempresa/productos')
                ->with('warning', 'Producto creado, pero tiene STOCK = 0. No se mostrará en el portal hasta que aumentes el stock.');
        }

        return redirect()->to('/microempresa/productos')->with('msg', 'Producto creado');
    }


    public function edit($id)
    {
        if ($r = $this->ensurePropietario()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $model = new ProductoModel();
        $producto = $model->where('microempresa_id', $microId)->find($id);

        if (!$producto) {
            return redirect()->to('/microempresa/productos')->with('error', 'Producto no encontrado.');
        }

        $cats = new CategoriaModel();
        $categorias = $cats->where('microempresa_id', $microId)->orderBy('nombre', 'ASC')->findAll();

        return view('microempresa/productos/edit', [
            'producto' => $producto,
            'categorias' => $categorias,
        ]);
    }

    public function update($id)
    {
        if ($r = $this->ensurePropietario()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $model = new ProductoModel();
        $producto = $model->where('microempresa_id', $microId)->find($id);

        if (!$producto) {
            return redirect()->to('/microempresa/productos')->with('error', 'Producto no encontrado.');
        }

        $categoriaId = $this->request->getPost('categoria_id') ?: null;
        if ($categoriaId) {
            $categoria = (new CategoriaModel())
                ->where('microempresa_id', $microId)
                ->where('id', (int)$categoriaId)
                ->first();

            if (!$categoria) {
                return redirect()->back()->withInput()->with('error', 'La categoría seleccionada no es válida.');
            }
        }

        $data = [
            'categoria_id' => $categoriaId ? (int)$categoriaId : null,
            'nombre'       => trim((string)$this->request->getPost('nombre')),
            'sku'          => trim((string)$this->request->getPost('sku')),
            'descripcion'  => $this->request->getPost('descripcion'),
            'precio'       => (float) $this->request->getPost('precio'),
            'costo'        => $this->request->getPost('costo') !== '' ? (float)$this->request->getPost('costo') : 0,
            'stock'        => (int) $this->request->getPost('stock'),
        ];

        // ✅ Subida de imagen (opcional)
        $file = $this->request->getFile('imagen');
        if ($file && $file->isValid() && !$file->hasMoved()) {

            $maxSize = 2 * 1024 * 1024; // 2MB
            if ($file->getSize() > $maxSize) {
                return redirect()->back()->withInput()->with('error', 'La imagen no debe superar 2MB.');
            }

            $mime = $file->getMimeType();
            $allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (!in_array($mime, $allowed, true)) {
                return redirect()->back()->withInput()->with('error', 'Formato de imagen inválido. Usa JPG, PNG o WEBP.');
            }

            $dir = FCPATH . 'uploads/productos';
            if (!is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }

            // borrar imagen anterior si existe
            if (!empty($producto['imagen'])) {
                $oldPath = FCPATH . $producto['imagen'];
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $newName = $file->getRandomName();
            $file->move($dir, $newName);

            $data['imagen'] = 'uploads/productos/' . $newName;
        }

        if (!$model->update((int)$id, $data)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' | ', $model->errors()));
        }

        if ((int)$data['stock'] <= 0) {
            return redirect()->to('/microempresa/productos')
                ->with('warning', 'Producto actualizado, pero ahora tiene STOCK = 0. No se mostrará en el portal.');
        }

        return redirect()->to('/microempresa/productos')->with('msg', 'Producto actualizado');
    }


    public function delete($id)
    {
        if ($r = $this->ensurePropietario()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $model = new ProductoModel();
        $producto = $model->where('microempresa_id', $microId)->find($id);

        if (!$producto) {
            return redirect()->to('/microempresa/productos')->with('error', 'Producto no encontrado.');
        }

        $model->delete($id);
        return redirect()->to('/microempresa/productos')->with('msg', 'Producto eliminado');
    }

    public function toggle($id)
    {
        if ($r = $this->ensurePropietario()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $model = new ProductoModel();
        $p = $model->where('microempresa_id', $microId)->find($id);

        if (!$p) {
            return redirect()->to('/microempresa/productos')->with('error', 'Producto no encontrado.');
        }

        $model->update($id, ['is_active' => ((int)$p['is_active'] === 1 ? 0 : 1)]);
        return redirect()->to('/microempresa/productos')->with('msg', 'Estado actualizado');
    }
}
