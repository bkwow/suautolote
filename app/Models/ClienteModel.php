<?php

namespace App\Models;

use CodeIgniter\Model;
use DateTime;

class ClienteModel extends Model
{
    protected $table            = 'clientes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nombres', 'apellidos', 'dui', 'nit', 'telefono', 'email', 
        'direccion', 'fecha_nacimiento', 'estado_civil', 'profesion', 
        'empresa_trabajo', 'ingresos_mensuales', 'referencias_personales', 
        'referencias_familiares', 'documentos_adjuntos', 'activo'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation para El Salvador
    protected $validationRules = [
        'nombres'           => 'required|min_length[2]|max_length[100]',
        'apellidos'         => 'required|min_length[2]|max_length[100]',
        'dui'              => 'required|regex_match[/^[0-9]{8}-[0-9]$/]|is_unique[clientes.dui,id,{id}]',
        'telefono'         => 'required|regex_match[/^[267][0-9]{3}-[0-9]{4}$/]',
        'fecha_nacimiento' => 'required|valid_date',
        'estado_civil'     => 'required|in_list[soltero,casado,divorciado,viudo]',
        'direccion'        => 'required|min_length[10]'
    ];

    protected $validationMessages = [
        'nombres' => [
            'required' => 'Los nombres son obligatorios'
        ],
        'apellidos' => [
            'required' => 'Los apellidos son obligatorios'
        ],
        'dui' => [
            'required' => 'El DUI es obligatorio',
            'regex_match' => 'El DUI debe tener el formato 00000000-0',
            'is_unique' => 'Este DUI ya está registrado'
        ],
        'telefono' => [
            'required' => 'El teléfono es obligatorio',
            'regex_match' => 'El teléfono debe tener el formato 0000-0000'
        ],
        'fecha_nacimiento' => [
            'required' => 'La fecha de nacimiento es obligatoria',
            'valid_date' => 'Debe proporcionar una fecha válida'
        ]
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function buscarClientes($termino)
    {
        return $this->like('nombres', $termino)
                   ->orLike('apellidos', $termino)
                   ->orLike('dui', $termino)
                   ->where('activo', true)
                   ->findAll();
    }

    public function obtenerPorDui($dui)
    {
        return $this->where('dui', $dui)->first();
    }

    public function calcularEdad($clienteId)
    {
        $cliente = $this->find($clienteId);
        if ($cliente) {
            $fechaNac = new DateTime($cliente['fecha_nacimiento']);
            $hoy = new DateTime();
            return $hoy->diff($fechaNac)->y;
        }
        return 0;
    }
}