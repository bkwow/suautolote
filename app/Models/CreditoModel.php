<?php

namespace App\Models;

use CodeIgniter\Model;

class CreditoModel extends Model
{
    protected $table            = 'creditos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'cliente_id', 'vehiculo_id', 'monto_credito', 'monto_prima', 
        'plazo_meses', 'tasa_interes', 'cuota_mensual', 'estado', 
        'fecha_solicitud', 'fecha_aprobacion', 'fecha_desembolso', 
        'observaciones', 'usuario_id'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'cliente_id'     => 'required|integer',
        'vehiculo_id'    => 'required|integer',
        'monto_credito'  => 'required|decimal|greater_than[0]',
        'monto_prima'    => 'required|decimal|greater_than_equal_to[0]',
        'plazo_meses'    => 'required|integer|greater_than[0]|less_than_equal_to[84]',
        'tasa_interes'   => 'required|decimal|greater_than[0]|less_than[50]',
        'fecha_solicitud' => 'required|valid_date',
        'usuario_id'     => 'required|integer'
    ];

    protected $validationMessages = [
        'monto_credito' => [
            'required' => 'El monto del crédito es obligatorio',
            'greater_than' => 'El monto debe ser mayor a 0'
        ],
        'plazo_meses' => [
            'required' => 'El plazo en meses es obligatorio',
            'less_than_equal_to' => 'El plazo máximo es de 84 meses (7 años)'
        ],
        'tasa_interes' => [
            'required' => 'La tasa de interés es obligatoria',
            'less_than' => 'La tasa de interés no puede ser mayor al 50%'
        ]
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function obtenerConDetalles($id)
    {
        return $this->select('creditos.*, 
                             clientes.nombres, clientes.apellidos, clientes.dui,
                             vehiculos.marca, vehiculos.modelo, vehiculos.anio, vehiculos.precio,
                             usuarios.nombre as vendedor')
                   ->join('clientes', 'clientes.id = creditos.cliente_id')
                   ->join('vehiculos', 'vehiculos.id = creditos.vehiculo_id')
                   ->join('usuarios', 'usuarios.id = creditos.usuario_id')
                   ->where('creditos.id', $id)
                   ->first();
    }

    public function calcularCuotaMensual($monto, $tasaAnual, $plazoMeses)
    {
        $tasaMensual = ($tasaAnual / 100) / 12;

        if ($tasaMensual == 0) {
            return $monto / $plazoMeses;
        }

        $cuota = $monto * ($tasaMensual * pow(1 + $tasaMensual, $plazoMeses)) / 
                          (pow(1 + $tasaMensual, $plazoMeses) - 1);

        return round($cuota, 2);
    }

    public function aprobarCredito($id, $usuarioId)
    {
        return $this->update($id, [
            'estado' => 'aprobado',
            'fecha_aprobacion' => date('Y-m-d'),
            'usuario_id' => $usuarioId
        ]);
    }

    public function rechazarCredito($id, $observaciones, $usuarioId)
    {
        return $this->update($id, [
            'estado' => 'rechazado',
            'observaciones' => $observaciones,
            'usuario_id' => $usuarioId
        ]);
    }

    public function obtenerCreditosPendientes()
    {
        return $this->select('creditos.*, 
                             clientes.nombres, clientes.apellidos, clientes.dui,
                             vehiculos.marca, vehiculos.modelo, vehiculos.anio')
                   ->join('clientes', 'clientes.id = creditos.cliente_id')
                   ->join('vehiculos', 'vehiculos.id = creditos.vehiculo_id')
                   ->where('creditos.estado', 'pendiente')
                   ->orderBy('creditos.fecha_solicitud', 'ASC')
                   ->findAll();
    }
}