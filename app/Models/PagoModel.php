<?php

namespace App\Models;

use CodeIgniter\Model;
use DateTime;

class PagoModel extends Model
{
    protected $table            = 'pagos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'credito_id', 'numero_cuota', 'monto_cuota', 'fecha_vencimiento', 
        'fecha_pago', 'monto_pagado', 'interes_mora', 'estado', 
        'metodo_pago', 'numero_recibo', 'observaciones'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'credito_id'         => 'required|integer',
        'numero_cuota'       => 'required|integer|greater_than[0]',
        'monto_cuota'        => 'required|decimal|greater_than[0]',
        'fecha_vencimiento'  => 'required|valid_date'
    ];

    protected $validationMessages = [
        'monto_cuota' => [
            'required' => 'El monto de la cuota es obligatorio',
            'greater_than' => 'El monto debe ser mayor a 0'
        ],
        'numero_cuota' => [
            'required' => 'El número de cuota es obligatorio',
            'greater_than' => 'El número de cuota debe ser mayor a 0'
        ]
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function generarCuotas($creditoId, $montoCuota, $plazoMeses, $fechaInicio)
    {
        $cuotas = [];
        $fecha = new DateTime($fechaInicio);

        for ($i = 1; $i <= $plazoMeses; $i++) {
            $fecha->modify('+1 month');

            $cuotas[] = [
                'credito_id' => $creditoId,
                'numero_cuota' => $i,
                'monto_cuota' => $montoCuota,
                'fecha_vencimiento' => $fecha->format('Y-m-d'),
                'estado' => 'pendiente'
            ];
        }

        return $this->insertBatch($cuotas);
    }

    public function registrarPago($pagoId, $montoPagado, $metodoPago, $numeroRecibo = null)
    {
        $pago = $this->find($pagoId);
        if (!$pago) return false;

        $estado = 'pagado';
        if ($montoPagado < $pago['monto_cuota']) {
            $estado = 'parcial';
        }

        return $this->update($pagoId, [
            'fecha_pago' => date('Y-m-d'),
            'monto_pagado' => $montoPagado,
            'estado' => $estado,
            'metodo_pago' => $metodoPago,
            'numero_recibo' => $numeroRecibo
        ]);
    }

    public function calcularMora($pagoId, $tasaMoraDiaria = 0.05)
    {
        $pago = $this->find($pagoId);
        if (!$pago || $pago['estado'] == 'pagado') return 0;

        $fechaVencimiento = new DateTime($pago['fecha_vencimiento']);
        $fechaActual = new DateTime();

        if ($fechaActual <= $fechaVencimiento) return 0;

        $diasAtraso = $fechaActual->diff($fechaVencimiento)->days;
        $mora = $pago['monto_cuota'] * ($tasaMoraDiaria / 100) * $diasAtraso;

        // Actualizar interés de mora en la base de datos
        $this->update($pagoId, ['interes_mora' => round($mora, 2)]);

        return round($mora, 2);
    }

    public function obtenerPagosVencidos()
    {
        return $this->select('pagos.*, 
                             creditos.monto_credito,
                             clientes.nombres, clientes.apellidos, clientes.telefono,
                             vehiculos.marca, vehiculos.modelo')
                   ->join('creditos', 'creditos.id = pagos.credito_id')
                   ->join('clientes', 'clientes.id = creditos.cliente_id')
                   ->join('vehiculos', 'vehiculos.id = creditos.vehiculo_id')
                   ->where('pagos.fecha_vencimiento <', date('Y-m-d'))
                   ->whereIn('pagos.estado', ['pendiente', 'parcial'])
                   ->orderBy('pagos.fecha_vencimiento', 'ASC')
                   ->findAll();
    }

    public function obtenerHistorialPagos($creditoId)
    {
        return $this->where('credito_id', $creditoId)
                   ->orderBy('numero_cuota', 'ASC')
                   ->findAll();
    }
}