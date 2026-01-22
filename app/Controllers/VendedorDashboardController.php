<?php

namespace App\Controllers;

class VendedorDashboardController extends BaseController
{
    public function index()
    {
        if (!session()->get('user_id')) return redirect()->to('/login');

        if (session()->get('role_name') !== 'vendedor') {
            return redirect()->to('/login')->with('error', 'No autorizado.');
        }

        return view('vendedor/dashboard', ['title' => 'Vendedor']);
    }
}
