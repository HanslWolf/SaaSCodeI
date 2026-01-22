<?php

namespace App\Controllers;

use App\Models\PlanModel;

class AdminPlanesController extends BaseController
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
        $planes = (new PlanModel())->findAll();
        return view('admin/planes/index', ['planes'=>$planes, 'title'=>'Planes']);
    }

    public function toggle($id)
    {
        if ($r = $this->requireAdmin()) return $r;
        $m = new PlanModel();
        $p = $m->find($id);
        $m->update($id, ['is_active' => ((int)$p['is_active']===1 ? 0 : 1)]);
        return redirect()->to('/admin/planes')->with('msg','Estado actualizado');
    }
}
