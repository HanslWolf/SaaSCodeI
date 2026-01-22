<?php

namespace App\Controllers\Microempresa;

use App\Controllers\BaseController;
use App\Models\CompraModel;
use App\Models\CompraDetalleModel;
use App\Models\ProveedorModel;
use App\Models\ProductoModel;
use App\Models\StockMovimientoModel;

class ComprasController extends BaseController
{
    private function ensurePropietario()
    {
        if (!session()->get('user_id')) return redirect()->to('/login');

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
        if ($r = $this->ensurePropietario()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $compras = (new CompraModel())
            ->select('compras.*, proveedores.nombre as proveedor_nombre')
            ->join('proveedores', 'proveedores.id = compras.proveedor_id', 'left')
            ->where('compras.microempresa_id', $microId)
            ->orderBy('compras.id', 'DESC')
            ->findAll();

        return view('microempresa/compras/index', [
            'compras' => $compras
        ]);
    }

    public function create()
    {
        if ($r = $this->ensurePropietario()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $proveedores = (new ProveedorModel())
            ->where('microempresa_id', $microId)
            ->where('is_active', 1)
            ->orderBy('nombre', 'ASC')
            ->findAll();

        $productos = (new ProductoModel())
            ->where('microempresa_id', $microId)
            ->orderBy('nombre', 'ASC')
            ->findAll();

        return view('microempresa/compras/create', [
            'proveedores' => $proveedores,
            'productos'   => $productos,
        ]);
    }

    public function store()
    {
        if ($r = $this->ensurePropietario()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $proveedorId = (int) $this->request->getPost('proveedor_id');
        $fecha       = $this->request->getPost('fecha') ?: date('Y-m-d');
        $notas       = trim((string)$this->request->getPost('notas'));

        $productoIds = (array) $this->request->getPost('producto_id');
        $cantidades  = (array) $this->request->getPost('cantidad');
        $precios     = (array) $this->request->getPost('precio');

        if (!$proveedorId) {
            return redirect()->back()->withInput()->with('error', 'Selecciona un proveedor.');
        }
        if (empty($productoIds)) {
            return redirect()->back()->withInput()->with('error', 'Agrega al menos 1 producto.');
        }

        $db = db_connect();
        $db->transBegin();

        try {
            // ✅ Validar proveedor pertenece a microempresa
            $prov = (new ProveedorModel())
                ->where('microempresa_id', $microId)
                ->where('id', $proveedorId)
                ->first();

            if (!$prov) {
                throw new \Exception('Proveedor inválido.');
            }

            $compraModel   = new CompraModel();
            $detalleModel  = new CompraDetalleModel();
            $productoModel = new ProductoModel();
            $movModel      = new StockMovimientoModel();

            // 1) Crear compra (total temporal 0)
            $compraId = $compraModel->insert([
                'microempresa_id' => $microId,
                'proveedor_id'    => $proveedorId,
                'fecha'           => $fecha,
                'total'           => 0,
                'estado'          => 'confirmado',
                'notas'           => $notas !== '' ? $notas : null,
            ], true);

            if (!$compraId) {
                throw new \Exception('No se pudo crear la compra.');
            }

            // 2) Insertar detalle + actualizar stock + registrar movimiento
            $total = 0;
            $itemsValidos = 0;

            foreach ($productoIds as $i => $prodIdRaw) {
                $prodId = (int) $prodIdRaw;
                $cant   = isset($cantidades[$i]) ? (int)$cantidades[$i] : 0;
                $precio = isset($precios[$i]) ? (float)$precios[$i] : 0;

                if ($prodId <= 0 || $cant <= 0) continue;

                // ✅ Validar producto pertenece a microempresa
                $producto = $productoModel
                    ->where('microempresa_id', $microId)
                    ->where('id', $prodId)
                    ->first();

                if (!$producto) {
                    throw new \Exception('Producto inválido en el detalle.');
                }

                $subtotal = round($cant * $precio, 2);
                $total += $subtotal;
                $itemsValidos++;

                // Guardar detalle
                $detalleModel->insert([
                    'compra_id'   => $compraId,
                    'producto_id' => $prodId,
                    'cantidad'    => $cant,
                    'precio'      => $precio,
                    'subtotal'    => $subtotal,
                ]);

                // ✅ STOCK AUTOMÁTICO (suma)
                $stockAntes  = (int)($producto['stock'] ?? 0);
                $stockDespues = $stockAntes + $cant;

                $productoModel->update($prodId, ['stock' => $stockDespues]);

                // ✅ MOVIMIENTO (kardex)
                $movModel->insert([
                    'microempresa_id' => $microId,
                    'producto_id'     => $prodId,
                    'tipo'            => 'IN',
                    'motivo'          => 'COMPRA',
                    'ref_id'          => (int)$compraId,
                    'cantidad'        => $cant,
                    'stock_antes'     => $stockAntes,
                    'stock_despues'   => $stockDespues,
                    'nota'            => 'Compra a proveedor: '.($prov['nombre'] ?? ''),
                    'created_at'      => date('Y-m-d H:i:s'),
                ]);
            }

            if ($itemsValidos === 0 || $total <= 0) {
                throw new \Exception('Detalle inválido. Revisa cantidades y precios.');
            }

            // 3) Actualizar total
            $compraModel->update($compraId, ['total' => $total]);

            $db->transCommit();
            return redirect()->to('/microempresa/compras')->with('msg', 'Compra registrada, stock y movimientos actualizados ✅');

        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        if ($r = $this->ensurePropietario()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $compra = (new CompraModel())
            ->where('microempresa_id', $microId)
            ->find((int)$id);

        if (!$compra) return redirect()->to('/microempresa/compras')->with('error', 'Compra no encontrada.');

        $proveedor = (new ProveedorModel())->find((int)$compra['proveedor_id']);

        $detalles = (new CompraDetalleModel())
            ->select('compra_detalle.*, productos.nombre as producto_nombre')
            ->join('productos', 'productos.id = compra_detalle.producto_id', 'left')
            ->where('compra_id', (int)$id)
            ->findAll();

        return view('microempresa/compras/show', [
            'compra'     => $compra,
            'proveedor'  => $proveedor,
            'detalles'   => $detalles,
        ]);
    }
}
