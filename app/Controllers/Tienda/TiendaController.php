<?php

namespace App\Controllers\Tienda;

use App\Controllers\BaseController;
use App\Models\ProductoModel;
use App\Models\ClienteModel;
use App\Models\VentaOnlineModel;
use App\Models\VentaOnlineDetalleModel;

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
            'nit_ci' => $nitCi,
            'telefono' => $telefono,
            'email' => $email,
            'is_active' => 1,
            'is_generico' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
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
            default:           $builder->orderBy('productos.id', 'DESC'); // más nuevos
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
        $qty     = max(1, (int)$this->request->getPost('cantidad'));

        $producto = (new ProductoModel())
            ->where('microempresa_id', $microId)
            ->where('id', $prodId)
            ->where('is_active', 1)
            ->first();

        if (!$producto) {
            return redirect()->back()->with('error', 'Producto inválido.');
        }

        $key = $this->cartKey($microId);
        $cart = session()->get($key) ?? [];

        if (!isset($cart[$prodId])) {
            $cart[$prodId] = [
                'id' => $producto['id'],
                'nombre' => $producto['nombre'],
                'precio' => (float)$producto['precio'],
                session()->set($this->cartKey($microId), $cart);
        return redirect()->to("tienda/{$microId}/carrito")->with('msg', 'Producto eliminado');
    }}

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
        if (empty($cart)) return redirect()->to("tienda/{$microId}/carrito")->with('error', 'Carrito vacío.');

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

            if (!$ventaId) throw new \Exception('No se pudo crear la venta.');

            // 3) Validar stock + detalle + total
            $total = 0;

            foreach ($cart as $it) {
                $pid = (int)$it['id'];
                $qty = (int)$it['cantidad'];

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

                if ((int)$producto['stock'] < $qty) {
                    throw new \Exception('Stock insuficiente para ' . $producto['nombre'] . '. Disponible: ' . (int)$producto['stock']);
                }

                $precio = (float)$producto['precio'];
                $sub = round($qty * $precio, 2);
                $total += $sub;

                $detalleModel->insert([
                    'venta_id' => $ventaId,
                    'producto_id' => $pid,
                    'cantidad' => $qty,
                    'precio' => $precio,
                    'subtotal' => $sub,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);

                $db->table('productos')
                    ->set('stock', 'stock - ' . $qty, false)
                    ->where('id', $pid)
                    ->where('microempresa_id', $microId)
                    ->where('stock >=', $qty)
                    ->update();

                if ($db->affectedRows() !== 1) {
                    throw new \Exception('No se pudo descontar stock para ' . $producto['nombre'] . '.');
                }
            }

            if ($total <= 0) throw new \Exception('Total inválido.');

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
}