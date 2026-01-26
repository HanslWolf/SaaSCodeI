<?php

namespace App\Controllers;

use App\Models\PlanModel;
use App\Models\MicroempresaModel;
use App\Models\UserModel;

class RegistroController extends BaseController
{
    public function form()
    {
        $planes = (new PlanModel())->where('is_active',1)->findAll();
        return view('auth/register_empresa', ['planes' => $planes, 'title' => 'Registrar Microempresa']);
    }

    public function store()
    {
        $empresaNombre = trim((string)$this->request->getPost('empresa_nombre'));
        $nit = trim((string)$this->request->getPost('nit'));
        $planId = (int)$this->request->getPost('plan_id');

        $ownerNombre = trim((string)$this->request->getPost('owner_nombre'));
        $email = trim((string)$this->request->getPost('email'));
        $pass = (string)$this->request->getPost('password');
        $pass2 = (string)$this->request->getPost('password_confirm');

        if ($pass !== $pass2) {
            return redirect()->back()->withInput()->with('error','Las contraseñas no coinciden.');
        }
        if (strlen($pass) < 6) {
            return redirect()->back()->withInput()->with('error','La contraseña debe tener al menos 6 caracteres.');
        }

        $users = new UserModel();
        if ($users->where('email',$email)->first()) {
            return redirect()->back()->withInput()->with('error','Ese email ya está registrado.');
        }

        $planModel = new PlanModel();
        $plan = null;

        if ($planId > 0) {
            $plan = $planModel->where('id', $planId)->where('is_active', 1)->first();
        }

        if (!$plan) {
            $plan = $planModel->where('is_active', 1)->orderBy('id', 'ASC')->first();
        }

        if (!$plan) {
            return redirect()->back()->withInput()->with('error','No hay planes disponibles. Ejecuta el seeder de planes.');
        }

        $micro = new MicroempresaModel();
        $micro->insert([
            'nombre' => $empresaNombre,
            'nit' => $nit,
            'plan_id' => (int)$plan['id'],
            'estado' => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $microId = $micro->getInsertID();

        // role_id de microempresa_P
        $roleProp = db_connect()->table('roles')->where('nombre','microempresa_P')->get()->getRow()->id;

        $users->insert([
            'name' => $ownerNombre,
            'email' => $email,
            'role_id' => $roleProp,
            'microempresa_id' => $microId,
            'password_hash' => password_hash($pass, PASSWORD_DEFAULT),
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/login')->with('error', 'Registro exitoso. Inicia sesión.');
    }
}
