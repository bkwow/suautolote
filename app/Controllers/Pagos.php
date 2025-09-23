<?php

namespace App\Controllers;

use App\Models\PagoModel;
use App\Models\CreditoModel;

class Pagos extends BaseController
{
    protected $pagoModel;
    protected $creditoModel;

    public function __construct()
    {
        $this->pagoModel = new PagoModel();
        $this->creditoModel = new CreditoModel();
    }

    public function index()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $filtros = $this->request->getGet();

        $builder = $this->pagoModel->builder();
        $builder->select('pagos.*, 
                         creditos.monto_credito,
                         clientes.nombres, clientes.apellidos, clientes.telefono,
                         vehiculos.marca, vehiculos.modelo')
               ->join('creditos', 'creditos.id = pagos.credito_id')
               ->join('clientes', 'clientes.id = creditos.cliente_id')
               ->join('vehiculos', 'vehiculos.id = creditos.vehiculo_id')
               ->orderBy('pagos.fecha_vencimiento', 'ASC');

        // Aplicar filtros
        if (!empty($filtros['estado'])) {
            $builder->where('pagos.estado', $filtros['estado']);
        }

        if (!empty($filtros['mes'])) {
            $builder->where('MONTH(pagos.fecha_vencimiento)', $filtros['mes']);
        }

        if (!empty($filtros['anio'])) {
            $builder->where('YEAR(pagos.fecha_vencimiento)', $filtros['anio']);
        }

        $pagos = $builder->get()->getResultArray();

        $data = [
            'title' => 'Gestión de Pagos',
            'pagos' => $pagos,
            'filtros' => $filtros
        ];

        return view('pagos/index', $data);
    }

    public function porCredito($creditoId)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $credito = $this->creditoModel->obtenerConDetalles($creditoId);

        if (!$credito) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Crédito no encontrado');
        }

        $pagos = $this->pagoModel->obtenerHistorialPagos($creditoId);

        $data = [
            'title' => 'Plan de Pagos',
            'credito' => $credito,
            'pagos' => $pagos
        ];

        return view('pagos/por_credito', $data);
    }

    public function registrar($pagoId)
    {
        $roleCheck = $this->checkRole(['admin', 'vendedor', 'cobrador']);
        if ($roleCheck) return $roleCheck;

        $pago = $this->pagoModel->select('pagos.*, 
                                        creditos.monto_credito,
                                        clientes.nombres, clientes.apellidos,
                                        vehiculos.marca, vehiculos.modelo')
                              ->join('creditos', 'creditos.id = pagos.credito_id')
                              ->join('clientes', 'clientes.id = creditos.cliente_id')
                              ->join('vehiculos', 'vehiculos.id = creditos.vehiculo_id')
                              ->where('pagos.id', $pagoId)
                              ->first();

        if (!$pago) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Pago no encontrado');
        }

        // Calcular mora actual
        $moraActual = $this->pagoModel->calcularMora($pagoId);
        $pago['interes_mora'] = $moraActual;
        $montoTotal = $pago['monto_cuota'] + $moraActual;

        $data = [
            'title' => 'Registrar Pago',
            'pago' => $pago,
            'monto_total' => $montoTotal
        ];

        if ($this->request->getMethod() == 'POST') {
            $montoPagado = $this->request->getPost('monto_pagado');
            $metodoPago = $this->request->getPost('metodo_pago');
            $numeroRecibo = $this->request->getPost('numero_recibo');
            $observaciones = $this->request->getPost('observaciones');

            if ($montoPagado <= 0) {
                return view('pagos/registrar', array_merge($data, ['error' => 'El monto debe ser mayor a cero']));
            }

            if ($this->pagoModel->registrarPago($pagoId, $montoPagado, $metodoPago, $numeroRecibo)) {
                // Actualizar observaciones si las hay
                if ($observaciones) {
                    $this->pagoModel->update($pagoId, ['observaciones' => $observaciones]);
                }

                return redirect()->to('/admin/pagos/credito/' . $pago['credito_id'])
                              ->with('success', 'Pago registrado exitosamente');
            } else {
                $data['error'] = 'Error al registrar el pago';
            }
        }

        return view('pagos/registrar', $data);
    }

    public function vencidos()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $pagosVencidos = $this->pagoModel->obtenerPagosVencidos();

        // Calcular mora para cada pago vencido
        foreach ($pagosVencidos as &$pago) {
            $pago['mora_calculada'] = $this->pagoModel->calcularMora($pago['id']);
        }

        $data = [
            'title' => 'Pagos Vencidos',
            'pagos_vencidos' => $pagosVencidos,
            'total_mora' => array_sum(array_column($pagosVencidos, 'mora_calculada'))
        ];

        return view('pagos/vencidos', $data);
    }

    public function generarCuotas($creditoId)
    {
        $roleCheck = $this->checkRole(['admin', 'vendedor']);
        if ($roleCheck) return $roleCheck;

        $credito = $this->creditoModel->find($creditoId);

        if (!$credito || $credito['estado'] !== 'desembolsado') {
            return redirect()->to('/admin/creditos')->with('error', 'El crédito debe estar desembolsado');
        }

        // Verificar si ya existen cuotas
        $cuotasExistentes = $this->pagoModel->where('credito_id', $creditoId)->countAllResults();

        if ($cuotasExistentes > 0) {
            return redirect()->to('/admin/pagos/credito/' . $creditoId)
                          ->with('info', 'Las cuotas ya fueron generadas para este crédito');
        }

        $fechaInicio = $this->request->getPost('fecha_inicio') ?: date('Y-m-d');

        if ($this->pagoModel->generarCuotas($creditoId, $credito['cuota_mensual'], $credito['plazo_meses'], $fechaInicio)) {
            return redirect()->to('/admin/pagos/credito/' . $creditoId)
                          ->with('success', 'Plan de pagos generado exitosamente');
        } else {
            return redirect()->to('/admin/creditos/ver/' . $creditoId)
                          ->with('error', 'Error al generar el plan de pagos');
        }
    }

    public function reporteCobranza()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $mes = $this->request->getGet('mes') ?: date('m');
        $anio = $this->request->getGet('anio') ?: date('Y');

        // Estadísticas de cobranza
        $totalCobrado = $this->pagoModel->where('MONTH(fecha_pago)', $mes)
                                      ->where('YEAR(fecha_pago)', $anio)
                                      ->where('estado', 'pagado')
                                      ->selectSum('monto_pagado')
                                      ->first()['monto_pagado'] ?? 0;

        $totalVencido = $this->pagoModel->where('MONTH(fecha_vencimiento)', $mes)
                                      ->where('YEAR(fecha_vencimiento)', $anio)
                                      ->where('estado', 'vencido')
                                      ->selectSum('monto_cuota')
                                      ->first()['monto_cuota'] ?? 0;

        $data = [
            'title' => 'Reporte de Cobranza',
            'mes' => $mes,
            'anio' => $anio,
            'total_cobrado' => $totalCobrado,
            'total_vencido' => $totalVencido,
            'eficiencia_cobranza' => $totalVencido > 0 ? ($totalCobrado / ($totalCobrado + $totalVencido)) * 100 : 100
        ];

        return view('pagos/reporte_cobranza', $data);
    }
}