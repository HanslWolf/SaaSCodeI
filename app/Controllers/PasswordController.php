<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PasswordResetModel;

class PasswordController extends BaseController
{
    public function forgotForm()
    {
        return view('auth/forgot', ['title'=>'Recuperar contraseña']);
    }

    public function sendLink()
    {
        $email = trim((string)$this->request->getPost('email'));
        $user = (new UserModel())->where('email',$email)->first();

        // Siempre respondemos igual (seguridad)
        if (!$user) return redirect()->back()->with('msg','Si el correo existe, se generó el enlace.');

        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', time() + 3600); // 1 hora

        (new PasswordResetModel())->insert([
            'email' => $email,
            'token' => $token,
            'expires_at' => $expires,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        // En un proyecto real aquí mandas email.
        // Para tu proyecto académico: mostramos enlace en pantalla.
        return redirect()->back()->with('msg', 'Enlace generado: '. base_url('reset/'.$token));
    }

    public function resetForm($token)
    {
        $row = (new PasswordResetModel())->where('token',$token)->first();
        if (!$row || strtotime($row['expires_at']) < time()) {
            return redirect()->to('/forgot')->with('error','Token inválido o expirado.');
        }

        return view('auth/reset', ['token'=>$token, 'title'=>'Restablecer contraseña']);
    }

    public function update($token)
    {
        $pass = (string)$this->request->getPost('password');
        $pass2 = (string)$this->request->getPost('password_confirm');

        if ($pass !== $pass2) return redirect()->back()->with('error','Las contraseñas no coinciden.');
        if (strlen($pass) < 6) return redirect()->back()->with('error','Mínimo 6 caracteres.');

        $reset = new PasswordResetModel();
        $row = $reset->where('token',$token)->first();
        if (!$row || strtotime($row['expires_at']) < time()) {
            return redirect()->to('/forgot')->with('error','Token inválido o expirado.');
        }

        (new UserModel())->where('email',$row['email'])->set([
            'password_hash' => password_hash($pass, PASSWORD_DEFAULT)
        ])->update();

        $reset->where('token',$token)->delete();

        return redirect()->to('/login')->with('error','Contraseña actualizada. Inicia sesión.');
    }
}
