<?php

namespace App\Controllers\Vendedor;
use CodeIgniter\Database\Exceptions\DatabaseException;

use App\Controllers\BaseController;
use App\Models\ProductoModel;

class VentasController extends BaseController
{
    private function ensureVendedor()
    {
        if (!session()->get('user_id')) return redirect()->to('/login');

        if (session()->get('role_name') !== 'vendedor') {
            return redirect()->to('/login')->with('error', 'No autorizado.');
        }

        if (!session()->get('microempresa_id')) {
            return redirect()->to('/login')->with('error', 'Sesión inválida (microempresa no asignada).');
        }

        return null;
    }

    public function index()
    {
        if ($r = $this->ensureVendedor()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $productos = (new ProductoModel())
            ->where('microempresa_id', $microId)
            ->where('is_active', 1)
            ->orderBy('nombre', 'ASC')
            ->findAll();

        return view('vendedor/ventas/index', [
            'productos' => $productos,
        ]);
    }

    /**
     * Aquí luego conectamos a:
     * - tabla ventas
     * - detalle venta
     * - descuento automático de stock
     */
    public function store()
{
    if ($r = $this->ensureVendedor()) return $r;

    $microId = (int) session()->get('microempresa_id');
    $userId  = (int) session()->get('user_id');

    // Recibe cantidades como: cantidades[producto_id] = cantidad
    $cantidades = (array) $this->request->getPost('cantidades');

    if (empty($cantidades)) {
        return redirect()->to('/vendedor/ventas')->with('error', 'Carrito vacío.');
    }

    $db = db_connect();
    $db->transStart();

    try {
        $productoModel = new ProductoModel();

        $items = [];
        $total = 0.00;

        foreach ($cantidades as $pid => $qty) {
            $pid = (int) $pid;
            $qty = (int) $qty;

            if ($pid <= 0 || $qty <= 0) continue;

            $p = $productoModel
                ->where('id', $pid)
                ->where('microempresa_id', $microId)
                ->first();

            if (!$p) {
                throw new \Exception("Producto no encontrado (ID: $pid).");
            }

            $precio = (float) ($p['precio'] ?? 0);
            $stock  = (int) ($p['stock'] ?? 0);

            if ($qty > $stock) {
                throw new \Exception("Stock insuficiente para {$p['nombre']} (Stock: $stock).");
            }

            $subtotal = round($precio * $qty, 2);
            $total = round($total + $subtotal, 2);

            $items[] = [
                'producto_id'    => $pid,
                'cantidad'       => $qty,
                'precio'         => $precio,
                'subtotal'       => $subtotal,
                'stock_antes'    => $stock,
                'stock_despues'  => $stock - $qty,
                'nombre'         => $p['nombre'],
            ];
        }

        if (empty($items)) {
            throw new \Exception("No seleccionaste cantidades mayores a 0.");
        }

        // 1) Insertar venta
        $db->table('ventas')->insert([
            'microempresa_id' => $microId,
            'user_id'         => $userId,
            'total'           => $total,
            'created_at'      => date('Y-m-d H:i:s'),
        ]);

        $ventaId = (int) $db->insertID();
        if ($ventaId <= 0) {
            throw new \Exception("No se pudo crear la venta.");
        }

        // 2) Insert detalle + descontar stock + registrar movimiento
        foreach ($items as $it) {

            $db->table('venta_detalle')->insert([
                'venta_id'    => $ventaId,
                'producto_id' => $it['producto_id'],
                'cantidad'    => $it['cantidad'],
                'precio'      => $it['precio'],
                'subtotal'    => $it['subtotal'],
            ]);

            // Descontar stock
            $productoModel
                ->where('id', $it['producto_id'])
                ->where('microempresa_id', $microId)
                ->set('stock', $it['stock_despues'])
                ->update();

            // Registrar movimiento en stock_movimientos
            $db->table('stock_movimientos')->insert([
                'microempresa_id' => $microId,
                'producto_id'     => $it['producto_id'],
                'tipo'            => 'venta',
                'motivo'          => 'venta',
                'ref_id'          => $ventaId,
                'cantidad'        => $it['cantidad'],
                'stock_antes'     => $it['stock_antes'],
                'stock_despues'   => $it['stock_despues'],
                'nota'            => 'POS',
                'created_at'      => date('Y-m-d H:i:s'),
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \Exception("La transacción falló.");
        }

        return redirect()->to('/vendedor/ventas/historial')
            ->with('success', "Venta registrada (#$ventaId). Total: ".number_format($total,2));

    } catch (\Throwable $e) {
        $db->transRollback();
        return redirect()->to('/vendedor/ventas')->with('error', $e->getMessage());
    }
}



    public function historial()
{
    if ($r = $this->ensureVendedor()) return $r;

    $microId = (int) session()->get('microempresa_id');

    $ventas = db_connect()
        ->table('ventas')
        ->where('microempresa_id', $microId)
        ->orderBy('id', 'DESC')
        ->get()
        ->getResultArray();

    return view('vendedor/ventas/historial', [
        'ventas' => $ventas,
    ]);
}


    public function show($id)
{
    if ($r = $this->ensureVendedor()) return $r;

    $microId = (int) session()->get('microempresa_id');
    $ventaId = (int) $id;

    $db = db_connect();

    $venta = $db->table('ventas')
        ->where('id', $ventaId)
        ->where('microempresa_id', $microId)
        ->get()
        ->getRowArray();

    if (!$venta) {
        return redirect()->to('/vendedor/ventas/historial')->with('error', 'Venta no encontrada.');
    }

    $items = $db->table('venta_detalle vd')
        ->select('vd.*, p.nombre')
        ->join('productos p', 'p.id = vd.producto_id', 'left')
        ->where('vd.venta_id', $ventaId)
        ->get()
        ->getResultArray();

    return view('vendedor/ventas/show', [
        'venta' => $venta,
        'items' => $items,
    ]);
}

}