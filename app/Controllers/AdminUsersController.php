<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RoleModel;
use App\Models\MicroempresaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class AdminUsersController extends BaseController
{
    private function requireLogin()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login');
        }
        return null;
    }

    private function requireAdmin()
    {
        if ($r = $this->requireLogin()) return $r;

        // Obtener role "admin"
        $roleModel = new RoleModel();
        $adminRole = $roleModel->where('nombre', 'admin')->first();

        if (!$adminRole) {
            // Si no existe el rol admin en BD, es un problema de seed/migración
            return redirect()->to('/login')->with('error', 'No existe el rol admin en la base de datos.');
        }

        if ((int)session()->get('role_id') !== (int)$adminRole['id']) {
            // No autorizado
            return redirect()->to('/login')->with('error', 'No autorizado.');
        }

        return null;
    }

    public function index()
    {
        if ($r = $this->requireAdmin()) return $r;

        $users = new UserModel();
        $data['users'] = $users->withRoleAndEmpresa()->findAll();

        return view('admin/users/index', $data);
    }

    public function create()
    {
        if ($r = $this->requireAdmin()) return $r;

        $roles = new RoleModel();
        $empresas = new MicroempresaModel();

        return view('admin/users/create', [
            'roles' => $roles->findAll(),
            'empresas' => $empresas->where('estado', 1)->findAll(),
        ]);
    }

    public function store()
    {
        if ($r = $this->requireAdmin()) return $r;

        $users = new UserModel();

        $name = trim((string)$this->request->getPost('name'));
        $email = trim((string)$this->request->getPost('email'));
        $roleId = (int)$this->request->getPost('role_id');
        $microId = $this->request->getPost('microempresa_id') ?: null;

        $password = (string)$this->request->getPost('password');
        $password2 = (string)$this->request->getPost('password_confirm');

        if ($password2 !== '' && $password !== $password2) {
            return redirect()->back()->withInput()->with('msg_error', 'Las contraseñas no coinciden.');
        }

        // Validación simple de duplicado
        if ($users->where('email', $email)->first()) {
            return redirect()->back()->withInput()->with('msg_error', 'Ese email ya está registrado.');
        }

        $users->insert([
            'name' => $name,
            'email' => $email,
            'role_id' => $roleId,
            'microempresa_id' => $microId,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'is_active' => 1,
        ]);

        return redirect()->to('/admin/users')->with('msg', 'Usuario creado');
    }

    public function edit($id)
    {
        if ($r = $this->requireAdmin()) return $r;

        $users = new UserModel();
        $user = $users->find($id);

        if (!$user) {
            throw PageNotFoundException::forPageNotFound("Usuario no encontrado");
        }

        $roles = new RoleModel();
        $empresas = new MicroempresaModel();

        return view('admin/users/edit', [
            'user' => $user,
            'roles' => $roles->findAll(),
            'empresas' => $empresas->where('estado', 1)->findAll(),
        ]);
    }

    public function update($id)
    {
        if ($r = $this->requireAdmin()) return $r;

        $users = new UserModel();
        $user = $users->find($id);

        if (!$user) {
            throw PageNotFoundException::forPageNotFound("Usuario no encontrado");
        }

        $name = trim((string)$this->request->getPost('name'));
        $email = trim((string)$this->request->getPost('email'));
        $roleId = (int)$this->request->getPost('role_id');
        $microId = $this->request->getPost('microempresa_id') ?: null;

        // Evitar email duplicado (excepto el mismo usuario)
        $exists = $users->where('email', $email)->where('id !=', $id)->first();
        if ($exists) {
            return redirect()->back()->withInput()->with('msg_error', 'Ese email ya está en uso por otro usuario.');
        }

        $users->update($id, [
            'name' => $name,
            'email' => $email,
            'role_id' => $roleId,
            'microempresa_id' => $microId,
        ]);

        return redirect()->to('/admin/users')->with('msg', 'Usuario actualizado');
    }

    public function toggle($id)
    {
        if ($r = $this->requireAdmin()) return $r;

        $users = new UserModel();
        $u = $users->find($id);

        if (!$u) {
            throw PageNotFoundException::forPageNotFound("Usuario no encontrado");
        }

        $users->update($id, [
            'is_active' => ((int)$u['is_active'] === 1 ? 0 : 1)
        ]);

        return redirect()->to('/admin/users')->with('msg', 'Estado actualizado');
    }

    public function passwordForm($id)
    {
        if ($r = $this->requireAdmin()) return $r;

        $users = new UserModel();
        $user = $users->find($id);

        if (!$user) {
            throw PageNotFoundException::forPageNotFound("Usuario no encontrado");
        }

        return view('admin/users/password', ['user' => $user]);
    }

    public function updatePassword($id)
    {
        if ($r = $this->requireAdmin()) return $r;

        $users = new UserModel();
        $user = $users->find($id);

        if (!$user) {
            throw PageNotFoundException::forPageNotFound("Usuario no encontrado");
        }

        $pass = (string)$this->request->getPost('password');
        $pass2 = (string)$this->request->getPost('password_confirm');

        if ($pass2 !== '' && $pass !== $pass2) {
            return redirect()->back()->with('msg_error', 'Las contraseñas no coinciden.');
        }

        if (strlen($pass) < 6) {
            return redirect()->back()->with('msg_error', 'La contraseña debe tener al menos 6 caracteres.');
        }

        $users->update($id, [
            'password_hash' => password_hash($pass, PASSWORD_DEFAULT)
        ]);

        return redirect()->to('/admin/users')->with('msg', 'Contraseña actualizada');
    }
}
