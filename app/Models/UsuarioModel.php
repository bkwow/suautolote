<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table            = 'usuarios';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nombre', 'username', 'email', 'password', 'rol', 'activo'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'nombre'   => 'required|min_length[3]|max_length[100]',
        'username' => 'permit_empty|min_length[3]|max_length[50]|is_unique[usuarios.username,id,{id}]',
        'email'    => 'required|valid_email|is_unique[usuarios.email,id,{id}]',
        'password' => 'required|min_length[6]',
        'rol'      => 'required|in_list[admin,vendedor,cobrador]'
    ];

    protected $validationMessages = [
        'nombre' => [
            'required'   => 'El nombre es obligatorio',
            'min_length' => 'El nombre debe tener al menos 3 caracteres',
            'max_length' => 'El nombre no puede exceder 100 caracteres'
        ],
        'email' => [
            'required'    => 'El email es obligatorio',
            'valid_email' => 'Debe proporcionar un email válido',
            'is_unique'   => 'Este email ya está registrado'
        ]
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['hashPassword'];
    protected $beforeUpdate   = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    public function verificarCredenciales($loginField, $password)
    {
        // First try to find by email
        $usuario = $this->where('email', $loginField)
                        ->where('activo', true)
                        ->first();

        // If not found by email, try by username
        if (!$usuario) {
            $usuario = $this->where('username', $loginField)
                            ->where('activo', true)
                            ->first();
        }

        if ($usuario && password_verify($password, $usuario['password'])) {
            unset($usuario['password']);
            return $usuario;
        }

        return false;
    }
}