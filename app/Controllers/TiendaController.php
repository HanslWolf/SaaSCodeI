<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductoModel;

class TiendaController extends BaseController
{
    public function index()
    {
        // DEMO: elegimos microempresa por query ?m=1
        $microId = (int) ($this->request->getGet('m') ?? 1);

        $productos = (new ProductoModel())
            ->where('microempresa_id', $microId)
            ->where('is_active', 1)
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('tienda/index', [
            'microId' => $microId,
            'productos' => $productos,
        ]);
    }

    public function show($id)
    {
        $p = (new ProductoModel())->find((int)$id);

        if (!$p) {
            return redirect()->to(site_url('tienda'))->with('error', 'Producto no encontrado');
        }

        return view('tienda/show', ['p' => $p]);
    }
}
