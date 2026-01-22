<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductoModel;

class CarritoController extends BaseController
{
    public function index()
    {
        $carrito = session()->get('carrito') ?? [];
        return view('tienda/carrito', ['carrito' => $carrito]);
    }

    public function add()
    {
        $productoId = (int)$this->request->getPost('producto_id');
        $cantidad = max(1, (int)$this->request->getPost('cantidad'));

        $prod = (new ProductoModel())->find($productoId);

        if (!$prod || (int)$prod['is_active'] !== 1) {
            return redirect()->back()->with('error', 'Producto inválido');
        }

        $carrito = session()->get('carrito') ?? [];

        if (!isset($carrito[$productoId])) {
            $carrito[$productoId] = [
                'id' => (int)$productoId,
                'nombre' => (string)$prod['nombre'],
                'precio' => (float)$prod['precio'],
                'cantidad' => 0,
                'microempresa_id' => (int)$prod['microempresa_id'],
            ];
        }

        $carrito[$productoId]['cantidad'] += $cantidad;

        session()->set('carrito', $carrito);

        return redirect()->to(site_url('carrito'))->with('msg', 'Producto agregado al carrito');
    }

    public function update()
    {
        $cantidades = (array)$this->request->getPost('cantidad');
        $carrito = session()->get('carrito') ?? [];

        foreach ($cantidades as $id => $qty) {
            $id = (int)$id;
            $qty = (int)$qty;

            if (isset($carrito[$id])) {
                if ($qty <= 0) {
                    unset($carrito[$id]);
                } else {
                    $carrito[$id]['cantidad'] = $qty;
                }
            }
        }

        session()->set('carrito', $carrito);

        return redirect()->to(site_url('carrito'))->with('msg', 'Carrito actualizado');
    }

    public function remove($id)
    {
        $id = (int)$id;

        $carrito = session()->get('carrito') ?? [];
        unset($carrito[$id]);
        session()->set('carrito', $carrito);

        return redirect()->to(site_url('carrito'))->with('msg', 'Producto quitado');
    }
}
