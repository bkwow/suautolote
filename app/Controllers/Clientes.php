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
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $data['clientes'] = $this->clienteModel->where('activo', true)->findAll();
        return view('clientes/index', $data);
    }

    public function crear()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        if ($this->request->getMethod() == 'POST') {
            $rules = [
                'nombres' => 'required|min_length[2]|max_length[100]',
                'apellidos' => 'required|min_length[2]|max_length[100]',
                'dui' => 'required|regex_match[/^[0-9]{8}-[0-9]$/]|is_unique[clientes.dui]',
                'telefono' => 'required|regex_match[/^[267][0-9]{3}-[0-9]{4}$/]',
                'email' => 'permit_empty|valid_email',
                'direccion' => 'required|min_length[10]|max_length[255]',
                'fecha_nacimiento' => 'required|valid_date',
                'estado_civil' => 'required|in_list[soltero,casado,divorciado,viudo]'
            ];

            $messages = [
                'nombres' => [
                    'required' => 'Los nombres son obligatorios',
                    'min_length' => 'Los nombres deben tener al menos 2 caracteres',
                    'max_length' => 'Los nombres no pueden exceder 100 caracteres'
                ],
                'apellidos' => [
                    'required' => 'Los apellidos son obligatorios',
                    'min_length' => 'Los apellidos deben tener al menos 2 caracteres',
                    'max_length' => 'Los apellidos no pueden exceder 100 caracteres'
                ],
                'dui' => [
                    'required' => 'El DUI es obligatorio',
                    'regex_match' => 'El DUI debe tener el formato 00000000-0 (8 números, guión, 1 número)',
                    'is_unique' => 'Este DUI ya está registrado en el sistema'
                ],
                'telefono' => [
                    'required' => 'El teléfono es obligatorio',
                    'regex_match' => 'El teléfono debe iniciar con 2, 6 o 7 y tener el formato 0000-0000'
                ],
                'email' => [
                    'valid_email' => 'Debe proporcionar un email válido'
                ],
                'direccion' => [
                    'required' => 'La dirección es obligatoria',
                    'min_length' => 'La dirección debe tener al menos 10 caracteres',
                    'max_length' => 'La dirección no puede exceder 255 caracteres'
                ],
                'fecha_nacimiento' => [
                    'required' => 'La fecha de nacimiento es obligatoria',
                    'valid_date' => 'Debe proporcionar una fecha válida'
                ],
                'estado_civil' => [
                    'required' => 'El estado civil es obligatorio',
                    'in_list' => 'Debe seleccionar un estado civil válido'
                ]
            ];

            if (!$this->validate($rules, $messages)) {
                session()->setFlashdata('validation', $this->validator);
                return redirect()->back()->withInput();
            }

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
                'referencias_familiares' => $this->request->getPost('referencias_familiares'),
                'activo' => true
            ];

            if ($this->clienteModel->save($data)) {
                session()->setFlashdata('success', 'Cliente creado exitosamente');
                return redirect()->to('/admin/clientes');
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
                'nombres' => 'required|min_length[2]|max_length[100]',
                'apellidos' => 'required|min_length[2]|max_length[100]',
                'dui' => 'required|regex_match[/^[0-9]{8}-[0-9]$/]|is_unique[clientes.dui,id,' . $id . ']',
                'telefono' => 'required|regex_match[/^[267][0-9]{3}-[0-9]{4}$/]',
                'email' => 'permit_empty|valid_email',
                'direccion' => 'required|min_length[10]|max_length[255]'
            ];

            $messages = [
                'nombres' => [
                    'required' => 'Los nombres son obligatorios',
                    'min_length' => 'Los nombres deben tener al menos 2 caracteres',
                    'max_length' => 'Los nombres no pueden exceder 100 caracteres'
                ],
                'apellidos' => [
                    'required' => 'Los apellidos son obligatorios',
                    'min_length' => 'Los apellidos deben tener al menos 2 caracteres',
                    'max_length' => 'Los apellidos no pueden exceder 100 caracteres'
                ],
                'dui' => [
                    'required' => 'El DUI es obligatorio',
                    'regex_match' => 'El DUI debe tener el formato 00000000-0 (8 números, guión, 1 número)',
                    'is_unique' => 'Este DUI ya está registrado en el sistema'
                ],
                'telefono' => [
                    'required' => 'El teléfono es obligatorio',
                    'regex_match' => 'El teléfono debe iniciar con 2, 6 o 7 y tener el formato 0000-0000'
                ],
                'email' => [
                    'valid_email' => 'Debe proporcionar un email válido'
                ],
                'direccion' => [
                    'required' => 'La dirección es obligatoria',
                    'min_length' => 'La dirección debe tener al menos 10 caracteres',
                    'max_length' => 'La dirección no puede exceder 255 caracteres'
                ]
            ];

            if (!$this->validate($rules, $messages)) {
                session()->setFlashdata('validation', $this->validator);
                return redirect()->back()->withInput();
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
                return redirect()->to('/admin/clientes');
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