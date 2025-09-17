<?php

namespace App\Controllers;

use App\Models\ClienteModel;

class Clientes extends BaseController
{
    protected $clienteModel;

    public function __construct()
    {
        $this->clienteModel = new ClienteModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $termino = $this->request->getGet('buscar');

        if ($termino) {
            $clientes = $this->clienteModel->buscarClientes($termino);
        } else {
            $clientes = $this->clienteModel->where('activo', true)->findAll();
        }

        $data = [
            'clientes' => $clientes,
            'termino_busqueda' => $termino
        ];

        return view('clientes/index', $data);
    }

    public function crear()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        if ($this->request->getMethod() == 'POST') {
            $data = [
                'nombres' => $this->request->getPost('nombres'),
                'apellidos' => $this->request->getPost('apellidos'),
                'dui' => $this->request->getPost('dui'),
                'nit' => $this->request->getPost('nit'),
                'telefono' => $this->request->getPost('telefono'),
                'email' => $this->request->getPost('email'),
                'direccion' => $this->request->getPost('direccion'),
                'fecha_nacimiento' => $this->request->getPost('fecha_nacimiento'),
                'estado_civil' => $this->request->getPost('estado_civil'),
                'profesion' => $this->request->getPost('profesion'),
                'empresa_trabajo' => $this->request->getPost('empresa_trabajo'),
                'ingresos_mensuales' => $this->request->getPost('ingresos_mensuales'),
                'referencias_personales' => $this->request->getPost('referencias_personales'),
                'referencias_familiares' => $this->request->getPost('referencias_familiares')
            ];

            if ($this->clienteModel->save($data)) {
                session()->setFlashdata('success', 'Cliente registrado exitosamente');
                return redirect()->to('/clientes');
            } else {
                $data['validation'] = $this->clienteModel->errors();
            }
        }

        return view('clientes/crear', $data ?? []);
    }

    public function ver($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $cliente = $this->clienteModel->find($id);

        if (!$cliente) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Cliente no encontrado');
        }

        $data = [
            'cliente' => $cliente,
            'edad' => $this->clienteModel->calcularEdad($id)
        ];

        return view('clientes/ver', $data);
    }

    public function editar($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $cliente = $this->clienteModel->find($id);

        if (!$cliente) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Cliente no encontrado');
        }

        if ($this->request->getMethod() == 'POST') {
            $data = [
                'nombres' => $this->request->getPost('nombres'),
                'apellidos' => $this->request->getPost('apellidos'),
                'dui' => $this->request->getPost('dui'),
                'nit' => $this->request->getPost('nit'),
                'telefono' => $this->request->getPost('telefono'),
                'email' => $this->request->getPost('email'),
                'direccion' => $this->request->getPost('direccion'),
                'fecha_nacimiento' => $this->request->getPost('fecha_nacimiento'),
                'estado_civil' => $this->request->getPost('estado_civil'),
                'profesion' => $this->request->getPost('profesion'),
                'empresa_trabajo' => $this->request->getPost('empresa_trabajo'),
                'ingresos_mensuales' => $this->request->getPost('ingresos_mensuales'),
                'referencias_personales' => $this->request->getPost('referencias_personales'),
                'referencias_familiares' => $this->request->getPost('referencias_familiares')
            ];

            if ($this->clienteModel->update($id, $data)) {
                session()->setFlashdata('success', 'Cliente actualizado exitosamente');
                return redirect()->to('/clientes');
            } else {
                $data['validation'] = $this->clienteModel->errors();
            }
        }

        return view('clientes/editar', ['cliente' => $cliente]);
    }

    public function buscar()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['error' => 'No autorizado']);
        }

        $termino = $this->request->getGet('termino');

        if (strlen($termino) < 3) {
            return $this->response->setJSON([]);
        }

        $clientes = $this->clienteModel->buscarClientes($termino);

        return $this->response->setJSON($clientes);
    }
}