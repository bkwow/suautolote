<?php

namespace App\Controllers;

use App\Models\CreditoModel;
use App\Models\PagoModel;
use App\Models\UsuarioModel;

class Usuario extends BaseController
{
    protected $creditoModel;
    protected $pagoModel;
    protected $usuarioModel;

    public function __construct()
    {
        $this->creditoModel = new CreditoModel();
        $this->pagoModel = new PagoModel();
        $this->usuarioModel = new UsuarioModel();
    }

    public function index()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Solo usuarios normales pueden acceder aquí
        if (session()->get('rol') !== 'cliente') {
            return redirect()->to('/admin');
        }

        $usuarioId = session()->get('usuario_id');

        // Obtener datos del usuario
        $usuario = $this->usuarioModel->find($usuarioId);

        // Obtener créditos del usuario (asumiendo que hay una relación)
        // Por ahora, mostrar información básica
        $data = [
            'title' => 'Mi Perfil - AutoFinance Pro',
            'usuario' => $usuario,
            'creditos_activos' => 0, // TODO: implementar
            'pagos_pendientes' => 0, // TODO: implementar
        ];

        return view('usuario/index', $data);
    }

    public function perfil()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        if (session()->get('rol') !== 'cliente') {
            return redirect()->to('/admin');
        }

        $usuarioId = session()->get('usuario_id');
        $usuario = $this->usuarioModel->find($usuarioId);

        if ($this->request->getMethod() == 'POST') {
            $data = [
                'telefono' => $this->request->getPost('telefono'),
                'email' => $this->request->getPost('email'),
                'direccion' => $this->request->getPost('direccion'),
            ];

            if ($this->usuarioModel->update($usuarioId, $data)) {
                session()->setFlashdata('success', 'Perfil actualizado exitosamente');
                return redirect()->to('/usuario/perfil');
            } else {
                session()->setFlashdata('error', 'Error al actualizar perfil');
            }
        }

        $data = [
            'title' => 'Mi Perfil - AutoFinance Pro',
            'usuario' => $usuario,
        ];

        return view('usuario/perfil', $data);
    }

    public function documentos()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        if (session()->get('rol') !== 'cliente') {
            return redirect()->to('/admin');
        }

        $data = [
            'title' => 'Mis Documentos - AutoFinance Pro',
        ];

        return view('usuario/documentos', $data);
    }

    public function reportes()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        if (session()->get('rol') !== 'cliente') {
            return redirect()->to('/admin');
        }

        $data = [
            'title' => 'Mis Reportes - AutoFinance Pro',
        ];

        return view('usuario/reportes', $data);
    }
}