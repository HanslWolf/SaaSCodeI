<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductoModel;
use App\Models\VentaModel;
use App\Models\VentaDetalleModel;

class CheckoutController extends BaseController
{
    public function checkout()
    {
        $carrito = session()->get('carrito') ?? [];
        if (empty($carrito)) {
            return redirect()->to(site_url('carrito'))->with('error', 'Carrito vacío');
        }

        
        $microId = (int) reset($carrito)['microempresa_id'];

        $db = db_connect();
        $db->transBegin();

        try {
            $productoModel = new ProductoModel();
            $ventaModel = new VentaModel();
            $detalleModel = new VentaDetalleModel();

            // Recalcular total con precio real desde BD
            $total = 0;

            foreach ($carrito as $item) {
                $p = $productoModel
                    ->where('microempresa_id', $microId)
                    ->where('id', (int)$item['id'])
                    ->first();

                if (!$p) throw new \Exception('Producto no existe');
                $qty = (int)$item['cantidad'];
                if ($qty <= 0) throw new \Exception('Cantidad inválida');

                $subtotal = round($qty * (float)$p['precio'], 2);
                $total += $subtotal;
            }

            $ventaId = $ventaModel->insert([
                'microempresa_id' => $microId,
                'cliente_id'      => null,
                'fecha'           => date('Y-m-d H:i:s'),
                'total'           => $total,
                'estado'          => 'pendiente_pago',
                'metodo_pago'     => 'QR',
                'created_at'      => date('Y-m-d H:i:s'),
            ], true);

            foreach ($carrito as $item) {
                $p = $productoModel->find((int)$item['id']);

                $qty = (int)$item['cantidad'];
                $precio = (float)$p['precio'];
                $subtotal = round($qty * $precio, 2);

                $detalleModel->insert([
                    'venta_id'    => (int)$ventaId,
                    'producto_id' => (int)$item['id'],
                    'cantidad'    => $qty,
                    'precio'      => $precio,
                    'subtotal'    => $subtotal,
                    'created_at'  => date('Y-m-d H:i:s'),
                ]);
            }

            $db->transCommit();

            // limpiar carrito
            session()->remove('carrito');

            return redirect()->to(site_url('pago/'.$ventaId));

        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->to(site_url('carrito'))->with('error', $e->getMessage());
        }
    }

    public function pago($ventaId)
    {
        $venta = (new VentaModel())->find((int)$ventaId);
        if (!$venta) return redirect()->to(site_url('tienda'))->with('error', 'Venta no encontrada');

        $payload = "PAGO_QR|VENTA={$venta['id']}|TOTAL={$venta['total']}|MICRO={$venta['microempresa_id']}";

        return view('tienda/pago_qr', [
            'venta'    => $venta,
            'payload'  => $payload,
        ]);
    }

    public function confirmarPago($ventaId)
    {
        $ventaModel   = new VentaModel();
        $detalleModel = new VentaDetalleModel();
        $productoModel = new ProductoModel();

        $venta = $ventaModel->find((int)$ventaId);
        if (!$venta) return redirect()->to(site_url('tienda'))->with('error', 'Venta no encontrada');

        if ($venta['estado'] !== 'pendiente_pago') {
            return redirect()->to(site_url('pago/'.$ventaId))->with('error', 'La venta ya fue procesada.');
        }

        $db = db_connect();
        $db->transBegin();

        try {
            $detalles = $detalleModel->where('venta_id', (int)$ventaId)->findAll();

            // 1) Validar stock
            foreach ($detalles as $d) {
                $p = $productoModel->find((int)$d['producto_id']);
                if (!$p) throw new \Exception('Producto no existe');

                $stock = (int)($p['stock'] ?? 0);
                if ($stock < (int)$d['cantidad']) {
                    throw new \Exception('Stock insuficiente para: ' . ($p['nombre'] ?? 'Producto'));
                }
            }

            // 2) Descontar stock
            foreach ($detalles as $d) {
                $p = $productoModel->find((int)$d['producto_id']);
                $nuevo = (int)$p['stock'] - (int)$d['cantidad'];

                $productoModel->update((int)$d['producto_id'], ['stock' => $nuevo]);
            }

            // 3) Marcar venta como pagado
            $ventaModel->update((int)$ventaId, [
                'estado'     => 'pagado',
                'ref_pago'   => 'TX-' . time(),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $db->transCommit();

            return redirect()->to(site_url('venta/'.$ventaId.'/pdf'))
                ->with('msg', 'Pago confirmado. Generando comprobante...');

        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->to(site_url('pago/'.$ventaId))->with('error', $e->getMessage());
        }
    }

    public function pdf($ventaId)
    {
        $ventaModel = new VentaModel();
        $detalleModel = new VentaDetalleModel();

        $venta = $ventaModel->find((int)$ventaId);
        if (!$venta) return redirect()->to(site_url('tienda'))->with('error', 'Venta no encontrada');

        $detalles = $detalleModel
            ->select('venta_detalle.*, productos.nombre as producto_nombre')
            ->join('productos', 'productos.id = venta_detalle.producto_id', 'left')
            ->where('venta_id', (int)$ventaId)
            ->findAll();

        $html = view('tienda/comprobante_pdf', [
            'venta' => $venta,
            'detalles' => $detalles,
        ]);

        // Si NO tienes Dompdf instalado → muestra HTML
        if (!class_exists(\Dompdf\Dompdf::class)) {
            return $this->response->setBody($html);
        }

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setBody($dompdf->output());
    }
}
