<?php

namespace App\Controllers\Microempresa;

use App\Controllers\BaseController;
use App\Models\VentaOnlineModel;
use App\Models\VentaOnlineDetalleModel;
use App\Models\ProductoModel;

class VentasOnlineController extends BaseController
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

        $ventas = (new VentaOnlineModel())
            ->where('microempresa_id', $microId)
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('microempresa/ventas_online/index', ['ventas'=>$ventas]);
    }

    public function show($id)
    {
        if ($r = $this->ensurePropietario()) return $r;
        $microId = (int) session()->get('microempresa_id');
        $ventaId = (int)$id;

        $venta = (new VentaOnlineModel())
            ->where('microempresa_id', $microId)
            ->where('id', $ventaId)
            ->first();

        if (!$venta) return redirect()->to('/microempresa/ventas-online')->with('error','No encontrada.');

        $detalles = (new VentaOnlineDetalleModel())
            ->select('ventas_online_detalle.*, productos.nombre as producto_nombre')
            ->join('productos','productos.id=ventas_online_detalle.producto_id','left')
            ->where('venta_id',$ventaId)
            ->findAll();

        return view('microempresa/ventas_online/show', [
            'venta'=>$venta,
            'detalles'=>$detalles
        ]);
    }

    // ✅ aquí DESCUENTA STOCK (solo una vez)
    public function marcarPagado($id)
    {
        if ($r = $this->ensurePropietario()) return $r;
        $microId = (int) session()->get('microempresa_id');
        $ventaId = (int)$id;

        $ventaModel = new VentaOnlineModel();
        $detalleModel = new VentaOnlineDetalleModel();
        $productoModel = new ProductoModel();

        $venta = $ventaModel->where('microempresa_id',$microId)->where('id',$ventaId)->first();
        if (!$venta) return redirect()->back()->with('error','Venta no encontrada.');

        if ($venta['estado'] === 'pagado' || $venta['estado'] === 'entregado') {
            return redirect()->back()->with('msg','Ya estaba pagada.');
        }
        if ($venta['estado'] === 'cancelado') {
            return redirect()->back()->with('error','Está cancelada.');
        }

        $db = db_connect();
        $db->transBegin();

        try {
            $detalles = $detalleModel->where('venta_id',$ventaId)->findAll();
            if (empty($detalles)) throw new \Exception('No hay detalle.');

            // validar stock suficiente
            foreach ($detalles as $d) {
                $prod = $productoModel
                    ->where('microempresa_id',$microId)
                    ->where('id',(int)$d['producto_id'])
                    ->first();
                if (!$prod) throw new \Exception('Producto inválido en detalle.');
                $stock = (int)($prod['stock'] ?? 0);
                if ($stock < (int)$d['cantidad']) {
                    throw new \Exception('Stock insuficiente para: ' . $prod['nombre']);
                }
            }

            // descontar stock
            foreach ($detalles as $d) {
                $pid = (int)$d['producto_id'];
                $cant = (int)$d['cantidad'];

                $prod = $productoModel->where('microempresa_id',$microId)->where('id',$pid)->first();
                $nuevo = (int)$prod['stock'] - $cant;
                $productoModel->update($pid, ['stock'=>$nuevo]);
            }

            // marcar pagado
            $ventaModel->update($ventaId, [
                'estado' => 'pagado',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $db->transCommit();
            return redirect()->back()->with('msg','Pago confirmado y stock descontado.');

        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->with('error',$e->getMessage());
        }
    }

    public function marcarEntregado($id)
    {
        if ($r = $this->ensurePropietario()) return $r;
        $microId = (int) session()->get('microempresa_id');
        $ventaId = (int)$id;

        $ventaModel = new VentaOnlineModel();
        $venta = $ventaModel->where('microempresa_id',$microId)->where('id',$ventaId)->first();
        if (!$venta) return redirect()->back()->with('error','Venta no encontrada.');

        if ($venta['estado'] !== 'pagado') {
            return redirect()->back()->with('error','Solo puedes entregar si está PAGADO.');
        }

        $ventaModel->update($ventaId, [
            'estado'=>'entregado',
            'updated_at'=>date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('msg','Venta marcada como ENTREGADA.');
    }

    public function cancelar($id)
    {
        if ($r = $this->ensurePropietario()) return $r;
        $microId = (int) session()->get('microempresa_id');
        $ventaId = (int)$id;

        $ventaModel = new VentaOnlineModel();
        $venta = $ventaModel->where('microempresa_id',$microId)->where('id',$ventaId)->first();
        if (!$venta) return redirect()->back()->with('error','No encontrada.');

        if ($venta['estado'] === 'pagado' || $venta['estado'] === 'entregado') {
            return redirect()->back()->with('error','No se puede cancelar una venta pagada/entregada.');
        }

        $ventaModel->update($ventaId, [
            'estado'=>'cancelado',
            'updated_at'=>date('Y-m-d H:i:s'),
        ]);
        return redirect()->back()->with('msg','Venta cancelada.');
    }
}
