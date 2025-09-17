<?php

namespace App\Models;

use CodeIgniter\Model;

class VehiculoModel extends Model
{
    protected $table            = 'vehiculos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'marca', 'modelo', 'anio', 'color', 'vin', 'placa', 'precio', 
        'kilometraje', 'combustible', 'transmision', 'estado', 
        'verificacion_robo', 'observaciones', 'imagen_url'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'marca'  => 'required|min_length[2]|max_length[50]',
        'modelo' => 'required|min_length[2]|max_length[100]',
        'anio'   => 'required|integer|greater_than[1980]|less_than_equal_to[2030]',
        'color'  => 'required|max_length[30]',
        'vin'    => 'required|exact_length[17]|is_unique[vehiculos.vin,id,{id}]',
        'precio' => 'required|decimal|greater_than[0]',
        'estado' => 'required|in_list[disponible,reservado,vendido]'
    ];

    protected $validationMessages = [
        'marca' => [
            'required' => 'La marca es obligatoria'
        ],
        'modelo' => [
            'required' => 'El modelo es obligatorio'
        ],
        'anio' => [
            'required' => 'El año es obligatorio',
            'integer'  => 'El año debe ser un número entero',
            'greater_than' => 'El año debe ser mayor a 1980',
            'less_than_equal_to' => 'El año no puede ser mayor al año actual + 5'
        ],
        'vin' => [
            'required' => 'El VIN es obligatorio',
            'exact_length' => 'El VIN debe tener exactamente 17 caracteres',
            'is_unique' => 'Este VIN ya está registrado'
        ],
        'precio' => [
            'required' => 'El precio es obligatorio',
            'greater_than' => 'El precio debe ser mayor a 0'
        ]
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function getVehiculosDisponibles()
    {
        return $this->where('estado', 'disponible')->findAll();
    }

    public function buscarVehiculos($filtros = [])
    {
        $builder = $this->builder();

        if (!empty($filtros['marca'])) {
            $builder->like('marca', $filtros['marca']);
        }

        if (!empty($filtros['modelo'])) {
            $builder->like('modelo', $filtros['modelo']);
        }

        if (!empty($filtros['precio_min'])) {
            $builder->where('precio >=', $filtros['precio_min']);
        }

        if (!empty($filtros['precio_max'])) {
            $builder->where('precio <=', $filtros['precio_max']);
        }

        if (!empty($filtros['anio'])) {
            $builder->where('anio', $filtros['anio']);
        }

        return $builder->get()->getResultArray();
    }

    public function cambiarEstado($id, $estado)
    {
        return $this->update($id, ['estado' => $estado]);
    }
}