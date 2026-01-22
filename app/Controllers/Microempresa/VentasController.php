<?php

namespace App\Controllers\Microempresa;

use App\Controllers\BaseController;
use App\Models\ProductoModel;
use App\Models\VentaModel;
use App\Models\VentaDetalleModel;
use App\Services\StockService;

class VentasController extends BaseController
{
    private function ensureVentaRole()
    {
        if (!session()->get('user_id')) return redirect()->to('/login');

        $role = session()->get('role_name');
        if (!in_array($role, ['microempresa_P', 'vendedor'], true)) {
            return redirect()->to('/login')->with('error','No autorizado.');
        }

        if (!session()->get('microempresa_id')) {
            return redirect()->to('/login')->with('error','Sesión inválida (microempresa no asignada).');
        }
        return null;
    }

    public function index()
    {
        if ($r = $this->ensureVentaRole()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $ventaModel = new VentaModel();

        $ventas = $ventaModel->where('microempresa_id', $microId)
                             ->orderBy('id', 'DESC')
                             ->findAll();

        return view('microempresa/ventas/index', ['ventas' => $ventas]);
    }

    public function create()
    {
        if ($r = $this->ensureVentaRole()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $prodModel = new ProductoModel();

        // solo productos activos de la microempresa
        $productos = $prodModel->where('microempresa_id', $microId)
                               ->where('is_active', 1)
                               ->orderBy('nombre', 'ASC')
                               ->findAll();

        return view('microempresa/ventas/create', ['productos' => $productos]);
    }

    public function store()
    {
        if ($r = $this->ensureVentaRole()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $userId  = (int) session()->get('user_id');

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $ventaModel   = new VentaModel();
            $detModel     = new VentaDetalleModel();
            $stockSrv     = new StockService();

            // 1) crear venta
            $ventaId = $ventaModel->insert([
                'microempresa_id' => $microId,
                'user_id'         => $userId,
                'total'           => 0,
                'created_at'      => date('Y-m-d H:i:s'),
            ], true);

            // 2) detalle
            $productoIds = (array)$this->request->getPost('producto_id');
            $cantidades  = (array)$this->request->getPost('cantidad');

            // Para precio, usamos el precio actual del producto en DB (más seguro).
            $prodModel = new ProductoModel();
            $total = 0;

            foreach ($productoIds as $i => $prodId) {
                $prodId = (int)$prodId;
                $qty    = (int)($cantidades[$i] ?? 0);
                if ($prodId <= 0 || $qty <= 0) continue;

                $producto = $prodModel->where('microempresa_id', $microId)
                                      ->where('id', $prodId)
                                      ->first();

                if (!$producto) {
                    throw new \RuntimeException('Producto inválido en la venta.');
                }

                $precio = (float)$producto['precio'];
                $sub    = $precio * $qty;
                $total += $sub;

                $detModel->insert([
                    'venta_id'    => $ventaId,
                    'producto_id' => $prodId,
                    'cantidad'    => $qty,
                    'precio'      => $precio,
                    'subtotal'    => $sub,
                ]);

                // ✅ RESTAR STOCK + movimiento
                $stockSrv->moverStock(
                    $microId,
                    $prodId,
                    'OUT',
                    'VENTA',
                    $ventaId,
                    $qty,
                    'Venta POS'
                );
            }

            // 3) actualizar total venta
            $ventaModel->update($ventaId, ['total' => $total]);

            $db->transComplete();

            return redirect()->to('/microempresa/ventas')->with('msg','Venta registrada y stock actualizado ✅');

        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error','Error: '.$e->getMessage());
        }
    }

    public function show($id)
    {
        if ($r = $this->ensureVentaRole()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $id = (int)$id;

        $ventaModel = new VentaModel();
        $venta = $ventaModel->where('microempresa_id', $microId)
                            ->where('id', $id)
                            ->first();

        if (!$venta) return redirect()->to('/microempresa/ventas')->with('error','Venta no encontrada');

        $detModel = new VentaDetalleModel();
        $detalles = $detModel->select('venta_detalle.*, productos.nombre as producto_nombre')
                             ->join('productos', 'productos.id = venta_detalle.producto_id', 'left')
                             ->where('venta_id', $id)
                             ->findAll();

        return view('microempresa/ventas/show', [
            'venta' => $venta,
            'detalles' => $detalles,
        ]);
    }
}
