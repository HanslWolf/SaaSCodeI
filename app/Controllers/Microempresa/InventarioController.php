<?php

namespace App\Controllers\Microempresa;

use App\Controllers\BaseController;
use App\Models\ProductoModel;
use App\Models\InventarioMovimientoModel;

class InventarioController extends BaseController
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

    // ✅ Consulta de disponibilidad + alertas
    public function index()
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $soloBajo = (int) ($this->request->getGet('bajo') ?? 0);

        $db = db_connect();

        $sql = "SELECT p.*, c.nombre AS categoria_nombre
                FROM productos p
                LEFT JOIN categorias c ON c.id = p.categoria_id
                WHERE p.microempresa_id = ?
                ORDER BY p.nombre ASC";

        $productos = $db->query($sql, [$microId])->getResultArray();

        if ($soloBajo === 1) {
            $productos = array_values(array_filter($productos, function($p){
                $stock = (int)($p['stock'] ?? 0);
                $min  = (int)($p['stock_minimo'] ?? 0);
                return $stock <= $min;
            }));
        }

        return view('microempresa/inventario/index', [
            'productos' => $productos,
            'soloBajo'  => $soloBajo,
        ]);
    }

    // ✅ Form “ajustar stock”
    public function ajusteForm($productoId)
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $pm = new ProductoModel();
        $producto = $pm->where('microempresa_id', $microId)
                       ->where('id', (int)$productoId)
                       ->first();

        if (!$producto) {
            return redirect()->to('/microempresa/inventario')->with('error', 'Producto no encontrado.');
        }

        return view('microempresa/inventario/ajuste', [
            'producto' => $producto
        ]);
    }

    // ✅ Guardar ajuste manual (sumar/restar)
    public function ajusteSave($productoId)
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $cantidad = (int) $this->request->getPost('cantidad'); // puede ser + o -
        $motivo   = trim((string)$this->request->getPost('motivo'));

        if ($cantidad === 0) {
            return redirect()->back()->withInput()->with('error', 'La cantidad no puede ser 0.');
        }

        $pm = new ProductoModel();
        $producto = $pm->where('microempresa_id', $microId)
                       ->where('id', (int)$productoId)
                       ->first();

        if (!$producto) {
            return redirect()->to('/microempresa/inventario')->with('error', 'Producto no encontrado.');
        }

        $antes = (int)($producto['stock'] ?? 0);
        $despues = $antes + $cantidad;

        if ($despues < 0) {
            return redirect()->back()->withInput()->with('error', 'El stock no puede quedar negativo.');
        }

        // update stock
        $pm->update((int)$productoId, ['stock' => $despues]);

        // log movimiento
        $mm = new InventarioMovimientoModel();
        $mm->insert([
            'microempresa_id' => $microId,
            'producto_id'     => (int)$productoId,
            'tipo'            => 'ajuste',
            'cantidad'        => $cantidad,
            'stock_antes'     => $antes,
            'stock_despues'   => $despues,
            'motivo'          => $motivo ?: 'Ajuste manual',
            'ref_id'          => null,
            'nota'            => null,
            'created_at'      => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/microempresa/inventario')->with('msg', 'Stock ajustado correctamente.');
    }

    // ✅ Form stock inicial (carga masiva simple)
    public function inicialForm()
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $pm = new ProductoModel();
        $productos = $pm->where('microempresa_id', $microId)
                        ->orderBy('nombre', 'ASC')
                        ->findAll();

        return view('microempresa/inventario/inicial', [
            'productos' => $productos
        ]);
    }

    // ✅ Guardar stock inicial para muchos productos
    public function inicialSave()
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $stocks = $this->request->getPost('stock'); // stock[productoId] => valor
        if (!is_array($stocks)) {
            return redirect()->back()->with('error', 'Datos inválidos.');
        }

        $pm = new ProductoModel();
        $mm = new InventarioMovimientoModel();

        foreach ($stocks as $prodId => $valor) {
            $prodId = (int)$prodId;
            $nuevo  = (int)$valor;

            $producto = $pm->where('microempresa_id', $microId)
                           ->where('id', $prodId)
                           ->first();
            if (!$producto) continue;

            $antes = (int)($producto['stock'] ?? 0);

            // si no cambia, omitimos
            if ($nuevo === $antes) continue;

            $pm->update($prodId, ['stock' => $nuevo]);

            $mm->insert([
                'microempresa_id' => $microId,
                'producto_id'     => $prodId,
                'tipo'            => 'inicial',
                'cantidad'        => ($nuevo - $antes),
                'stock_antes'     => $antes,
                'stock_despues'   => $nuevo,
                'motivo'          => 'Stock inicial',
                'ref_id'          => null,
            ]);
        }

        return redirect()->to('/microempresa/inventario')->with('msg', 'Stock inicial guardado.');
    }

    // ✅ Kardex/Movimientos por producto
    public function movimientos($productoId)
    {
        if ($r = $this->ensureMicroempresa()) return $r;

        $microId = (int) session()->get('microempresa_id');

        $pm = new ProductoModel();
        $producto = $pm->where('microempresa_id', $microId)
                       ->where('id', (int)$productoId)
                       ->first();

        if (!$producto) {
            return redirect()->to('/microempresa/inventario')->with('error', 'Producto no encontrado.');
        }

        $mm = new InventarioMovimientoModel();
        $movs = $mm->where('microempresa_id', $microId)
                   ->where('producto_id', (int)$productoId)
                   ->orderBy('id', 'DESC')
                   ->findAll();

        return view('microempresa/inventario/movimientos', [
            'producto' => $producto,
            'movimientos' => $movs
        ]);
    }
}
