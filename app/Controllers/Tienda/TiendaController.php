<?php

namespace App\Controllers\Tienda;

use App\Controllers\BaseController;
use App\Models\ProductoModel;
use App\Models\ClienteModel;
use App\Models\VentaOnlineModel;
use App\Models\VentaOnlineDetalleModel;
use App\Models\StockMovimientoModel;

class TiendaController extends BaseController
{
    private function cartKey(int $microId): string
    {
        return 'cart_tienda_' . $microId;
    }

    private function normalizeEmail(?string $email): ?string
    {
        $email = strtolower(trim((string)$email));
        return $email === '' ? null : $email;
    }

    private function normalizePhone(?string $telefono): ?string
    {
        $telefono = trim((string)$telefono);
        if ($telefono === '') {
            return null;
        }

        $telefono = preg_replace('/[^0-9+]/', '', $telefono);
        return $telefono === '' ? null : $telefono;
    }

    private function findOrCreateCliente(
        ClienteModel $clienteModel,
        int $microId,
        string $nombre,
        ?string $telefono,
        ?string $email,
        ?string $nitCi
    ): int {
        $cliente = null;

        if ($telefono) {
            $cliente = $clienteModel
                ->where('microempresa_id', $microId)
                ->where('telefono', $telefono)
                ->first();
        }

        if (!$cliente && $email) {
            $cliente = $clienteModel
                ->where('microempresa_id', $microId)
                ->where('email', $email)
                ->first();
        }

        if (!$cliente && $nitCi) {
            $cliente = $clienteModel
                ->where('microempresa_id', $microId)
                ->where('nit_ci', $nitCi)
                ->first();
        }

        if (!$cliente) {
            $cliente = $clienteModel
                ->where('microempresa_id', $microId)
                ->where('nombre', $nombre)
                ->first();
        }

        if ($cliente) {
            return (int)$cliente['id'];
        }

        return (int)$clienteModel->insert([
            'microempresa_id' => $microId,
            'nombre' => $nombre,
            'nit_ci' => $nitCi ?: null,
            'telefono' => $telefono,
            'email' => $email,
            'is_active' => 1,
            'is_generico' => 0,
        ], true);
    }

    public function catalogo($microempresaId)
    {
        $microId = (int)$microempresaId;

        $q    = trim((string)$this->request->getGet('q'));
        $cat  = (int)$this->request->getGet('cat');
        $sort = (string)$this->request->getGet('sort');

        $builder = (new \App\Models\ProductoModel())
            ->select('productos.*, categorias.nombre as categoria_nombre')
            ->join('categorias', 'categorias.id = productos.categoria_id', 'left')
            ->where('productos.microempresa_id', $microId)
            ->where('productos.is_active', 1)
            ->where('productos.stock >', 0);

        if ($q !== '') {
            $builder->groupStart()
                ->like('productos.nombre', $q)
                ->orLike('productos.sku', $q)
            ->groupEnd();
        }

        if ($cat > 0) {
            $builder->where('productos.categoria_id', $cat);
        }

        switch ($sort) {
            case 'price_asc':  $builder->orderBy('productos.precio', 'ASC'); break;
            case 'price_desc': $builder->orderBy('productos.precio', 'DESC'); break;
            case 'name_asc':   $builder->orderBy('productos.nombre', 'ASC'); break;
            default:           $builder->orderBy('productos.id', 'DESC');
        }

        $productos = $builder->paginate(12);
        $pager     = $builder->pager;

        $categorias = (new \App\Models\CategoriaModel())
            ->where('microempresa_id', $microId)
            ->orderBy('nombre', 'ASC')
            ->findAll();

        return view('tienda/catalogo', [
            'microId'     => $microId,
            'productos'   => $productos,
            'categorias'  => $categorias,
            'pager'       => $pager,
            'q'           => $q,
            'cat'         => $cat,
            'sort'        => $sort,
        ]);
    }

    public function add($microempresaId)
    {
        $microId = (int)$microempresaId;
        $prodId  = (int)$this->request->getPost('producto_id');
        $qtyRaw  = $this->request->getPost('cantidad');
        $qty     = max(1, (int)$qtyRaw);

        $producto = (new ProductoModel())
            ->where('microempresa_id', $microId)
            ->where('id', $prodId)
            ->where('is_active', 1)
            ->first();

        if (!$producto) {
            return redirect()->back()->with('error', 'Producto inválido.');
        }

        $stockDisponible = (int)$producto['stock'];
        if ($stockDisponible < 1) {
            return redirect()->back()->with('error', 'Producto sin stock.');
        }

        if ($qty > $stockDisponible) {
            return redirect()->back()->with('error', 'Stock insuficiente. Disponible: ' . $stockDisponible);
        }

        $key = $this->cartKey($microId);
        $cart = session()->get($key) ?? [];

        if (!isset($cart[$prodId])) {
            $cart[$prodId] = [
                'id' => $producto['id'],
                'nombre' => $producto['nombre'],
                'precio' => (float)$producto['precio'],
                'cantidad' => 0,
            ];
        }

        $nuevaCantidad = $cart[$prodId]['cantidad'] + $qty;
        if ($nuevaCantidad > $stockDisponible) {
            return redirect()->back()->with('error', 'Stock insuficiente. Disponible: ' . $stockDisponible);
        }

        $cart[$prodId]['cantidad'] = $nuevaCantidad;

        session()->set($key, $cart);
        return redirect()->to("tienda/{$microId}/carrito")->with('msg', 'Producto agregado al carrito');
    }

    public function carrito($microempresaId)
    {
        $microId = (int)$microempresaId;
        $cart = session()->get($this->cartKey($microId)) ?? [];

        $total = 0;
        foreach ($cart as $it) {
            $total += ((float)$it['precio'] * (int)$it['cantidad']);
        }

        return view('tienda/carrito', [
            'microId' => $microId,
            'cart' => $cart,
            'total' => $total
        ]);
    }

    public function update($microempresaId)
    {
        $microId = (int)$microempresaId;
        $cart = session()->get($this->cartKey($microId)) ?? [];

        $cantidades = (array)$this->request->getPost('cantidad');
        foreach ($cantidades as $prodId => $qty) {
            $pid = (int)$prodId;
            if (!isset($cart[$pid])) {
                continue;
            }

            $cantidad = (int)$qty;
            if ($cantidad <= 0) {
                unset($cart[$pid]);
                continue;
            }

            $cart[$pid]['cantidad'] = $cantidad;
        }

        session()->set($this->cartKey($microId), $cart);
        return redirect()->to("tienda/{$microId}/carrito")->with('msg', 'Carrito actualizado');
    }

    public function remove($microempresaId)
    {
        $microId = (int)$microempresaId;
        $prodId = (int)$this->request->getPost('producto_id');

        $cart = session()->get($this->cartKey($microId)) ?? [];
        unset($cart[$prodId]);

        session()->set($this->cartKey($microId), $cart);
        return redirect()->to("tienda/{$microId}/carrito")->with('msg', 'Producto eliminado');
    }

    public function checkout($microempresaId)
    {
        $microId = (int)$microempresaId;
        $cart = session()->get($this->cartKey($microId)) ?? [];

        if (empty($cart)) {
            return redirect()->to("tienda/{$microId}/carrito")->with('error', 'Tu carrito está vacío.');
        }

        return view('tienda/checkout', [
            'microId' => $microId,
            'cart' => $cart
        ]);
    }

    public function crearVenta($microempresaId)
    {
        $microId = (int)$microempresaId;
        $cart = session()->get($this->cartKey($microId)) ?? [];
        if (empty($cart)) {
            return redirect()->to("tienda/{$microId}/carrito")->with('error', 'Carrito vacío.');
        }

        $clienteNombre   = trim((string)$this->request->getPost('nombre'));
        $clienteTelefono = $this->normalizePhone($this->request->getPost('telefono'));
        $clienteEmail    = $this->normalizeEmail($this->request->getPost('email'));
        $clienteNitCi    = trim((string)$this->request->getPost('nit_ci'));

        if ($clienteNombre === '') {
            return redirect()->back()->withInput()->with('error', 'Nombre es obligatorio.');
        }

        $db = db_connect();
        $db->transBegin();

        try {
            // 1) Crear/obtener cliente
            $clienteModel = new ClienteModel();
            $clienteId = $this->findOrCreateCliente(
                $clienteModel,
                $microId,
                $clienteNombre,
                $clienteTelefono,
                $clienteEmail,
                $clienteNitCi
            );

            // 2) Crear venta
            $ventaModel = new VentaOnlineModel();
            $detalleModel = new VentaOnlineDetalleModel();
            $stockMovimientoModel = new StockMovimientoModel();

            $codigo = $ventaModel->generarCodigo();
            $token  = $ventaModel->generarToken();

            $ventaId = $ventaModel->insert([
                'microempresa_id' => $microId,
                'cliente_id' => $clienteId ?: null,
                'codigo' => $codigo,
                'total' => 0,
                'estado' => 'pendiente_pago',
                'qr_payload' => null,
                'token' => $token,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ], true);

            if (!$ventaId) {
                throw new \Exception('No se pudo crear la venta.');
            }

            // 3) Validar stock + detalle + total
            $total = 0;

            foreach ($cart as $it) {
                $pid = (int)$it['id'];
                $qty = (int)$it['cantidad'];

                if ($qty <= 0) {
                    throw new \Exception('Cantidad inválida para el producto seleccionado.');
                }

                $producto = $db->table('productos')
                    ->select('id, nombre, stock, precio, is_active')
                    ->where('id', $pid)
                    ->where('microempresa_id', $microId)
                    ->forUpdate()
                    ->get()
                    ->getRowArray();

                if (!$producto || (int)$producto['is_active'] !== 1) {
                    throw new \Exception('Producto no disponible para la compra.');
                }

                $stockAntes = (int)$producto['stock'];
                if ($stockAntes < $qty) {
                    throw new \Exception('Stock insuficiente para ' . $producto['nombre'] . '. Disponible: ' . $stockAntes);
                }

                $precio = (float)$producto['precio'];
                $sub = round($qty * $precio, 2);
                $total += $sub;

                $detalleId = $detalleModel->insert([
                    'venta_id' => $ventaId,
                    'producto_id' => $pid,
                    'cantidad' => $qty,
                    'precio' => $precio,
                    'subtotal' => $sub,
                    'created_at' => date('Y-m-d H:i:s'),
                ], true);

                if (!$detalleId) {
                    throw new \Exception('No se pudo registrar el detalle de la venta.');
                }

                $db->table('productos')
                    ->set('stock', 'stock - ' . $qty, false)
                    ->where('id', $pid)
                    ->where('microempresa_id', $microId)
                    ->where('stock >=', $qty)
                    ->update();

                if ($db->affectedRows() !== 1) {
                    throw new \Exception('No se pudo descontar stock para ' . $producto['nombre'] . '.');
                }

                $stockDespues = $stockAntes - $qty;

                $stockMovimientoModel->insert([
                    'microempresa_id' => $microId,
                    'producto_id' => $pid,
                    'tipo' => 'OUT',
                    'motivo' => 'VENTA',
                    'ref_id' => $ventaId,
                    'cantidad' => $qty,
                    'stock_antes' => $stockAntes,
                    'stock_despues' => $stockDespues,
                    'nota' => 'Venta online',
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }

            if ($total <= 0) {
                throw new \Exception('Total inválido.');
            }

            // 4) Generar payload QR (demo / adaptable)
            $payload = "PAGO|VENTA={$codigo}|TOTAL={$total}|MICRO={$microId}";

            $ventaModel->update($ventaId, [
                'total' => $total,
                'qr_payload' => $payload,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $db->transCommit();

            // limpiar carrito
            session()->remove($this->cartKey($microId));

            return redirect()->to("tienda/venta/{$ventaId}")->with('msg', 'Pedido creado. Escanea el QR para pagar.');

        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function verVenta($id)
    {
        $ventaId = (int)$id;

        $venta = (new VentaOnlineModel())->find($ventaId);
        if (!$venta) {
            return redirect()->to('/')->with('error', 'Venta no encontrada.');
        }

        $detalles = (new VentaOnlineDetalleModel())
            ->select('ventas_online_detalle.*, productos.nombre as producto_nombre')
            ->join('productos', 'productos.id = ventas_online_detalle.producto_id', 'left')
            ->where('venta_id', $ventaId)
            ->findAll();

        return view('tienda/venta_qr', [
            'venta' => $venta,
            'detalles' => $detalles,
        ]);
    }

    // PDF comprobante: /tienda/venta/{id}/pdf/{token}
    public function pdf($id, $token)
    {
        $ventaId = (int)$id;
        $venta = (new VentaOnlineModel())->find($ventaId);
        if (!$venta || $venta['token'] !== $token) {
            return redirect()->to('/')->with('error', 'Acceso no permitido.');
        }

        $detalles = (new VentaOnlineDetalleModel())
            ->select('ventas_online_detalle.*, productos.nombre as producto_nombre')
            ->join('productos', 'productos.id = ventas_online_detalle.producto_id', 'left')
            ->where('venta_id', $ventaId)
            ->findAll();

        $html = view('tienda/pdf_comprobante', ['venta'=>$venta, 'detalles'=>$detalles]);

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $this->response
            ->setContentType('application/pdf')
            ->setBody($dompdf->output());
    }
}
