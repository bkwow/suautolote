<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use CodeIgniter\Controller;

class Auth extends BaseController
{
    protected $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
        helper(['form', 'url']);
    }

    public function login()
    {
        if ($this->request->getMethod() == 'POST') {
            $loginField = $this->request->getPost('login');
            $password = $this->request->getPost('password');

            $usuario = $this->usuarioModel->verificarCredenciales($loginField, $password);

            if ($usuario) {
                session()->set([
                    'usuario_id' => $usuario['id'],
                    'nombre' => $usuario['nombre'],
                    'email' => $usuario['email'],
                    'rol' => $usuario['rol'],
                    'isLoggedIn' => true
                ]);

                return redirect()->to('/admin');
            } else {
                session()->setFlashdata('error', 'Usuario/Email o contraseña incorrectos');
                return redirect()->back()->withInput();
            }
        }

        return view('auth/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function registro()
    {
        if ($this->request->getMethod() == 'POST') {
            $rules = [
                'nombre' => 'required|min_length[3]|max_length[100]',
                'email' => 'required|valid_email|is_unique[usuarios.email]',
                'password' => 'required|min_length[6]',
                'confirm_password' => 'required|matches[password]',
                'rol' => 'required|in_list[vendedor,cobrador]'
            ];

            $messages = [
                'nombre' => [
                    'required' => 'El nombre es obligatorio',
                    'min_length' => 'El nombre debe tener al menos 3 caracteres',
                    'max_length' => 'El nombre no puede exceder 100 caracteres'
                ],
                'email' => [
                    'required' => 'El email es obligatorio',
                    'valid_email' => 'Debe proporcionar un email válido',
                    'is_unique' => 'Este email ya está registrado'
                ],
                'password' => [
                    'required' => 'La contraseña es obligatoria',
                    'min_length' => 'La contraseña debe tener al menos 6 caracteres'
                ],
                'confirm_password' => [
                    'required' => 'Debe confirmar la contraseña',
                    'matches' => 'Las contraseñas no coinciden'
                ],
                'rol' => [
                    'required' => 'Debe seleccionar un rol',
                    'in_list' => 'Debe seleccionar un rol válido'
                ]
            ];

            if (!$this->validate($rules, $messages)) {
                return view('auth/registro', ['validation' => $this->validator]);
            }

            $data = [
                'nombre' => $this->request->getPost('nombre'),
                'email' => $this->request->getPost('email'),
                'password' => $this->request->getPost('password'),
                'rol' => $this->request->getPost('rol'),
                'activo' => true
            ];

            if ($this->usuarioModel->save($data)) {
                session()->setFlashdata('success', 'Usuario registrado exitosamente');
                return redirect()->to('/login');
            } else {
                session()->setFlashdata('error', 'Error al registrar usuario');
            }
        }

        return view('auth/registro');
    }
}