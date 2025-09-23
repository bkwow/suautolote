<?php

namespace App\Controllers;

use App\Models\VehiculoModel;

class Vehiculos extends BaseController
{
    protected $vehiculoModel;

    public function __construct()
    {
        $this->vehiculoModel = new VehiculoModel();
    }

    public function index()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $data['vehiculos'] = $this->vehiculoModel->findAll();
        return view('vehiculos/index', $data);
    }

    public function crear()
    {
        if ($this->request->getMethod() == 'POST') {
            $rules = [
                'marca' => 'required|min_length[2]|max_length[50]',
                'modelo' => 'required|min_length[2]|max_length[50]',
                'anio' => 'required|integer|greater_than[1900]|less_than_equal_to[' . (date('Y') + 1) . ']',
                'vin' => 'required|min_length[17]|max_length[17]|is_unique[vehiculos.vin]',
                'precio' => 'required|decimal|greater_than[0]',
                'estado' => 'required|in_list[disponible,vendido,reservado]'
            ];

            if (!$this->validate($rules)) {
                return view('vehiculos/crear', ['validation' => $this->validator]);
            }

            $data = [
                'marca' => $this->request->getPost('marca'),
                'modelo' => $this->request->getPost('modelo'),
                'anio' => $this->request->getPost('anio'),
                'vin' => $this->request->getPost('vin'),
                'precio' => $this->request->getPost('precio'),
                'estado' => $this->request->getPost('estado'),
                'descripcion' => $this->request->getPost('descripcion')
            ];

            if ($this->vehiculoModel->save($data)) {
                session()->setFlashdata('success', 'Vehículo creado exitosamente');
                return redirect()->to('/vehiculos');
            } else {
                session()->setFlashdata('error', 'Error al crear vehículo');
            }
        }

        return view('vehiculos/crear');
    }

    public function ver($id)
    {
        $data['vehiculo'] = $this->vehiculoModel->find($id);
        if (!$data['vehiculo']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Vehículo no encontrado');
        }
        return view('vehiculos/ver', $data);
    }

    public function editar($id)
    {
        $vehiculo = $this->vehiculoModel->find($id);
        if (!$vehiculo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Vehículo no encontrado');
        }

        if ($this->request->getMethod() == 'POST') {
            $rules = [
                'marca' => 'required|min_length[2]|max_length[50]',
                'modelo' => 'required|min_length[2]|max_length[50]',
                'anio' => 'required|integer|greater_than[1900]|less_than_equal_to[' . (date('Y') + 1) . ']',
                'vin' => 'required|min_length[17]|max_length[17]|is_unique[vehiculos.vin,id,' . $id . ']',
                'precio' => 'required|decimal|greater_than[0]',
                'estado' => 'required|in_list[disponible,vendido,reservado]'
            ];

            if (!$this->validate($rules)) {
                return view('vehiculos/editar', ['validation' => $this->validator, 'vehiculo' => $vehiculo]);
            }

            $data = [
                'marca' => $this->request->getPost('marca'),
                'modelo' => $this->request->getPost('modelo'),
                'anio' => $this->request->getPost('anio'),
                'vin' => $this->request->getPost('vin'),
                'precio' => $this->request->getPost('precio'),
                'estado' => $this->request->getPost('estado'),
                'descripcion' => $this->request->getPost('descripcion')
            ];

            if ($this->vehiculoModel->update($id, $data)) {
                session()->setFlashdata('success', 'Vehículo actualizado exitosamente');
                return redirect()->to('/vehiculos');
            } else {
                session()->setFlashdata('error', 'Error al actualizar vehículo');
            }
        }

        return view('vehiculos/editar', ['vehiculo' => $vehiculo]);
    }

    public function eliminar($id)
    {
        $vehiculo = $this->vehiculoModel->find($id);
        if (!$vehiculo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Vehículo no encontrado');
        }

        if ($this->vehiculoModel->delete($id)) {
            session()->setFlashdata('success', 'Vehículo eliminado exitosamente');
        } else {
            session()->setFlashdata('error', 'Error al eliminar vehículo');
        }

        return redirect()->to('/vehiculos');
    }

    public function disponibles()
    {
        $data['vehiculos'] = $this->vehiculoModel->where('estado', 'disponible')->findAll();
        return view('vehiculos/disponibles', $data);
    }
}