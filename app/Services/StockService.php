<?php

namespace App\Services;

use App\Models\ProductoModel;
use App\Models\StockMovimientoModel;

class StockService
{
    /**
     * @throws \RuntimeException si no hay stock suficiente en salidas
     */
    public function moverStock(
        int $microId,
        int $productoId,
        string $tipo,   // IN | OUT | AJUSTE
        string $motivo, // COMPRA | VENTA | AJUSTE
        int $refId,
        int $cantidad,
        string $nota = null
    ): void {
        $prodModel = new ProductoModel();
        $movModel  = new StockMovimientoModel();

        $producto = $prodModel->where('microempresa_id', $microId)
                              ->where('id', $productoId)
                              ->first();

        if (!$producto) {
            throw new \RuntimeException('Producto no encontrado para esta microempresa.');
        }

        $antes = (int)($producto['stock'] ?? 0);
        $despues = $antes;

        if ($tipo === 'IN') {
            $despues = $antes + $cantidad;
        } elseif ($tipo === 'OUT') {
            if ($antes < $cantidad) {
                throw new \RuntimeException("Stock insuficiente. Disponible: {$antes}");
            }
            $despues = $antes - $cantidad;
        } else { // AJUSTE (cantidad puede ser + o - si quieres)
            $despues = $antes + $cantidad;
            if ($despues < 0) {
                throw new \RuntimeException("El ajuste deja stock negativo.");
            }
        }

        // 1) actualizar stock en productos
        $prodModel->update($productoId, ['stock' => $despues]);

        // 2) registrar movimiento
        $movModel->insert([
            'microempresa_id' => $microId,
            'producto_id'     => $productoId,
            'tipo'            => $tipo,
            'motivo'          => $motivo,
            'ref_id'          => $refId ?: null,
            'cantidad'        => $cantidad,
            'stock_antes'     => $antes,
            'stock_despues'   => $despues,
            'nota'            => $nota,
            'created_at'      => date('Y-m-d H:i:s')
        ]);
    }
}
