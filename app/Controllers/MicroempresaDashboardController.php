<?php

namespace App\Controllers;

class MicroempresaDashboardController extends BaseController
{
    public function index()
    {
        if (!session()->get('user_id')) return redirect()->to('/login');

        if (session()->get('role_name') !== 'microempresa_P') {
            return redirect()->to('/login')->with('error', 'No autorizado.');
        }

        return view('microempresa/dashboard', ['title' => 'Microempresa']);
    }
}
