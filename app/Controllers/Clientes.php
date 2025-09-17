<?php

namespace App\Controllers;

use App\Models\ClienteModel;

class Clientes extends BaseController
{
    protected $clienteModel;

    public function __construct()
    {
        $this->clienteModel = new ClienteModel();
    }

    public function index()
    {
        $data['clientes'] = $this->clienteModel->where('activo', true)->findAll();
        return view('clientes/index', $data);
    }

    public function crear()
    {
        if ($this->request->getMethod() == 'POST') {
            $rules = [
                'nombres' => 'required|min_length[2]|max_length[50]',
                'apellidos' => 'required|min_length[2]|max_length[50]',
                'dui' => 'required|regex_match[/^\d{8}-\d{1}$/]|is_unique[clientes.dui]',
                'telefono' => 'required|regex_match[/^\d{4}-\d{4}$/]',
                'email' => 'permit_empty|valid_email',
                'direccion' => 'required|min_length[10]|max_length[255]'
            ];

            if (!$this->validate($rules)) {
                return view('clientes/crear', ['validation' => $this->validator]);
            }

            $data = [
                'nombres' => $this->request->getPost('nombres'),
                'apellidos' => $this->request->getPost('apellidos'),
                'dui' => $this->request->getPost('dui'),
                'telefono' => $this->request->getPost('telefono'),
                'email' => $this->request->getPost('email'),
                'direccion' => $this->request->getPost('direccion'),
                'activo' => true
            ];

            if ($this->clienteModel->save($data)) {
                session()->setFlashdata('success', 'Cliente creado exitosamente');
                return redirect()->to('/clientes');
            } else {
                session()->setFlashdata('error', 'Error al crear cliente');
            }
        }

        return view('clientes/crear');
    }

    public function ver($id)
    {
        $data['cliente'] = $this->clienteModel->find($id);
        if (!$data['cliente']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Cliente no encontrado');
        }
        return view('clientes/ver', $data);
    }

    public function editar($id)
    {
        $cliente = $this->clienteModel->find($id);
        if (!$cliente) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Cliente no encontrado');
        }

        if ($this->request->getMethod() == 'POST') {
            $rules = [
                'nombres' => 'required|min_length[2]|max_length[50]',
                'apellidos' => 'required|min_length[2]|max_length[50]',
                'dui' => 'required|regex_match[/^\d{8}-\d{1}$/]|is_unique[clientes.dui,id,' . $id . ']',
                'telefono' => 'required|regex_match[/^\d{4}-\d{4}$/]',
                'email' => 'permit_empty|valid_email',
                'direccion' => 'required|min_length[10]|max_length[255]'
            ];

            if (!$this->validate($rules)) {
                return view('clientes/editar', ['validation' => $this->validator, 'cliente' => $cliente]);
            }

            $data = [
                'nombres' => $this->request->getPost('nombres'),
                'apellidos' => $this->request->getPost('apellidos'),
                'dui' => $this->request->getPost('dui'),
                'telefono' => $this->request->getPost('telefono'),
                'email' => $this->request->getPost('email'),
                'direccion' => $this->request->getPost('direccion')
            ];

            if ($this->clienteModel->update($id, $data)) {
                session()->setFlashdata('success', 'Cliente actualizado exitosamente');
                return redirect()->to('/clientes');
            } else {
                session()->setFlashdata('error', 'Error al actualizar cliente');
            }
        }

        return view('clientes/editar', ['cliente' => $cliente]);
    }

    public function buscar()
    {
        $termino = $this->request->getGet('q');
        if ($termino) {
            $data['clientes'] = $this->clienteModel
                ->like('nombres', $termino)
                ->orLike('apellidos', $termino)
                ->orLike('dui', $termino)
                ->where('activo', true)
                ->findAll();
        } else {
            $data['clientes'] = [];
        }

        $data['termino'] = $termino;
        return view('clientes/buscar', $data);
    }
}