<?php

namespace App\Controllers;

use App\Models\MicroempresaModel;

class AdminEmpresasController extends BaseController
{
    private function requireAdmin()
    {
        if (!session()->get('user_id')) return redirect()->to('/login');
        if (session()->get('role_name') !== 'admin') return redirect()->to('/login')->with('error','No autorizado.');
        return null;
    }

    public function index()
    {
        if ($r = $this->requireAdmin()) return $r;
        $empresas = (new MicroempresaModel())->findAll();
        return view('admin/empresas/index', ['empresas'=>$empresas, 'title'=>'Microempresas']);
    }

    public function toggle($id)
    {
        if ($r = $this->requireAdmin()) return $r;
        $m = new MicroempresaModel();
        $e = $m->find($id);
        $m->update($id, ['estado' => ((int)$e['estado']===1 ? 0 : 1)]);
        return redirect()->to('/admin/empresas')->with('msg','Estado actualizado');
    }
}
