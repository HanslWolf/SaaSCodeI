<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\MicroempresaModel;

class AuthController extends BaseController
{
    public function loginForm()
    {
        return view('auth/login');
    }

    public function login()
    {
        $email = trim((string)$this->request->getPost('email'));
        $pass  = (string)$this->request->getPost('password');

        $users = new UserModel();

        // ✅ Traer usuario con nombre de rol
        $user = $users->findByEmailWithRole($email);

        // 1) Existe usuario
        if (!$user) {
            return redirect()->back()->with('error', 'Credenciales inválidas');
        }

        // 2) Usuario activo
        if ((int)$user['is_active'] !== 1) {
            return redirect()->back()->with('error', 'Usuario desactivado');
        }

        // 3) Password correcto
        if (!password_verify($pass, $user['password_hash'])) {
            return redirect()->back()->with('error', 'Credenciales inválidas');
        }

        // ✅ 4) BLOQUEO si la empresa está desactivada (NO aplica admin)
        if ($user['role_name'] !== 'admin') {

            if (empty($user['microempresa_id'])) {
                return redirect()->back()->with('error', 'El usuario no tiene microempresa asignada.');
            }

            $micro = (new MicroempresaModel())->find($user['microempresa_id']);

            if (!$micro) {
                return redirect()->back()->with('error', 'Microempresa no encontrada.');
            }

            if ((int)$micro['estado'] !== 1) {
                return redirect()->back()->with('error', 'Microempresa desactivada. Contacte al administrador.');
            }
        }

        // ✅ 5) Guardamos todo lo necesario en sesión
        session()->set([
            'user_id' => $user['id'],
            'role_id' => $user['role_id'],
            'role_name' => $user['role_name'], // admin / microempresa_P / vendedor
            'microempresa_id' => $user['microempresa_id'],
            'user_name' => $user['name'],
        ]);

        // ✅ 6) Redirección por rol
        if ($user['role_name'] === 'admin') {
            return redirect()->to('/admin/users');
        }

        if ($user['role_name'] === 'microempresa_P') {
            return redirect()->to('/microempresa/dashboard');
        }

        if ($user['role_name'] === 'vendedor') {
            return redirect()->to('/vendedor/dashboard');
        }

        // Si rol no reconocido:
        session()->destroy();
        return redirect()->to('/login')->with('error', 'Rol no permitido');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
