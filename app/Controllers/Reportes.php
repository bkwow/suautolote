<?php

namespace App\Controllers;

use App\Models\VentaModel;
use App\Models\CreditoModel;
use App\Models\PagoModel;
use App\Models\VehiculoModel;
use App\Models\ClienteModel;

class Reportes extends BaseController
{
    protected $ventaModel;
    protected $creditoModel;
    protected $pagoModel;
    protected $vehiculoModel;
    protected $clienteModel;

    public function __construct()
    {
        $this->ventaModel = new VentaModel();
        $this->creditoModel = new CreditoModel();
        $this->pagoModel = new PagoModel();
        $this->vehiculoModel = new VehiculoModel();
        $this->clienteModel = new ClienteModel();
    }

    public function index()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $data = [
            'title' => 'Centro de Reportes'
        ];

        return view('reportes/index', $data);
    }

    public function ventas()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $fechaInicio = $this->request->getGet('fecha_inicio') ?: date('Y-m-01');
        $fechaFin = $this->request->getGet('fecha_fin') ?: date('Y-m-t');

        $builder = $this->ventaModel->builder();
        $ventas = $builder->select('ventas.*, 
                                   clientes.nombres, clientes.apellidos, clientes.dui,
                                   vehiculos.marca, vehiculos.modelo, vehiculos.anio,
                                   usuarios.nombre as vendedor')
                         ->join('creditos', 'creditos.id = ventas.credito_id')
                         ->join('clientes', 'clientes.id = creditos.cliente_id')
                         ->join('vehiculos', 'vehiculos.id = creditos.vehiculo_id')
                         ->join('usuarios', 'usuarios.id = creditos.usuario_id')
                         ->where('ventas.fecha_venta >=', $fechaInicio)
                         ->where('ventas.fecha_venta <=', $fechaFin)
                         ->orderBy('ventas.fecha_venta', 'DESC')
                         ->get()
                         ->getResultArray();

        $totalVentas = array_sum(array_column($ventas, 'total_venta'));
        $promedioVenta = count($ventas) > 0 ? $totalVentas / count($ventas) : 0;

        $data = [
            'title' => 'Reporte de Ventas',
            'ventas' => $ventas,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'total_ventas' => $totalVentas,
            'cantidad_ventas' => count($ventas),
            'promedio_venta' => $promedioVenta
        ];

        return view('reportes/ventas', $data);
    }

    public function creditos()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $estado = $this->request->getGet('estado') ?: 'todos';
        $fechaInicio = $this->request->getGet('fecha_inicio') ?: date('Y-m-01');
        $fechaFin = $this->request->getGet('fecha_fin') ?: date('Y-m-t');

        $builder = $this->creditoModel->builder();
        $builder->select('creditos.*, 
                         clientes.nombres, clientes.apellidos, clientes.dui,
                         vehiculos.marca, vehiculos.modelo, vehiculos.precio,
                         usuarios.nombre as gestor')
               ->join('clientes', 'clientes.id = creditos.cliente_id')
               ->join('vehiculos', 'vehiculos.id = creditos.vehiculo_id')
               ->join('usuarios', 'usuarios.id = creditos.usuario_id')
               ->where('creditos.fecha_solicitud >=', $fechaInicio)
               ->where('creditos.fecha_solicitud <=', $fechaFin)
               ->orderBy('creditos.fecha_solicitud', 'DESC');

        if ($estado !== 'todos') {
            $builder->where('creditos.estado', $estado);
        }

        $creditos = $builder->get()->getResultArray();

        // Estadísticas por estado
        $estadisticas = [
            'pendiente' => 0,
            'aprobado' => 0,
            'rechazado' => 0,
            'desembolsado' => 0,
            'finalizado' => 0
        ];

        foreach ($creditos as $credito) {
            $estadisticas[$credito['estado']]++;
        }

        $data = [
            'title' => 'Reporte de Créditos',
            'creditos' => $creditos,
            'estado_filtro' => $estado,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'estadisticas' => $estadisticas,
            'total_monto' => array_sum(array_column($creditos, 'monto_credito'))
        ];

        return view('reportes/creditos', $data);
    }

    public function cobranza()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $mes = $this->request->getGet('mes') ?: date('m');
        $anio = $this->request->getGet('anio') ?: date('Y');

        // Pagos del período
        $pagosPeriodo = $this->pagoModel->select('pagos.*, 
                                                 clientes.nombres, clientes.apellidos,
                                                 vehiculos.marca, vehiculos.modelo')
                                       ->join('creditos', 'creditos.id = pagos.credito_id')
                                       ->join('clientes', 'clientes.id = creditos.cliente_id')
                                       ->join('vehiculos', 'vehiculos.id = creditos.vehiculo_id')
                                       ->where('MONTH(pagos.fecha_vencimiento)', $mes)
                                       ->where('YEAR(pagos.fecha_vencimiento)', $anio)
                                       ->orderBy('pagos.fecha_vencimiento', 'ASC')
                                       ->findAll();

        $estadisticasCobranza = [
            'total_esperado' => 0,
            'total_cobrado' => 0,
            'total_pendiente' => 0,
            'total_vencido' => 0,
            'cantidad_pagos' => count($pagosPeriodo)
        ];

        foreach ($pagosPeriodo as $pago) {
            $estadisticasCobranza['total_esperado'] += $pago['monto_cuota'];

            if ($pago['estado'] === 'pagado') {
                $estadisticasCobranza['total_cobrado'] += $pago['monto_pagado'];
            } elseif ($pago['estado'] === 'vencido') {
                $estadisticasCobranza['total_vencido'] += $pago['monto_cuota'];
            } else {
                $estadisticasCobranza['total_pendiente'] += $pago['monto_cuota'];
            }
        }

        $eficiencia = $estadisticasCobranza['total_esperado'] > 0 ? 
                     ($estadisticasCobranza['total_cobrado'] / $estadisticasCobranza['total_esperado']) * 100 : 0;

        $data = [
            'title' => 'Reporte de Cobranza',
            'mes' => $mes,
            'anio' => $anio,
            'pagos' => $pagosPeriodo,
            'estadisticas' => $estadisticasCobranza,
            'eficiencia_cobranza' => $eficiencia
        ];

        return view('reportes/cobranza', $data);
    }

    public function inventario()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $vehiculos = $this->vehiculoModel->findAll();

        $estadisticasInventario = [
            'total_vehiculos' => count($vehiculos),
            'disponibles' => 0,
            'reservados' => 0,
            'vendidos' => 0,
            'valor_total' => 0,
            'valor_disponible' => 0
        ];

        $inventarioPorMarca = [];
        $inventarioPorAnio = [];

        foreach ($vehiculos as $vehiculo) {
            $estadisticasInventario['valor_total'] += $vehiculo['precio'];

            // Contar por estado
            $estadisticasInventario[$vehiculo['estado'] . 's']++;

            if ($vehiculo['estado'] === 'disponible') {
                $estadisticasInventario['valor_disponible'] += $vehiculo['precio'];
            }

            // Agrupar por marca
            if (!isset($inventarioPorMarca[$vehiculo['marca']])) {
                $inventarioPorMarca[$vehiculo['marca']] = [
                    'cantidad' => 0,
                    'valor' => 0,
                    'disponibles' => 0
                ];
            }

            $inventarioPorMarca[$vehiculo['marca']]['cantidad']++;
            $inventarioPorMarca[$vehiculo['marca']]['valor'] += $vehiculo['precio'];

            if ($vehiculo['estado'] === 'disponible') {
                $inventarioPorMarca[$vehiculo['marca']]['disponibles']++;
            }

            // Agrupar por año
            if (!isset($inventarioPorAnio[$vehiculo['anio']])) {
                $inventarioPorAnio[$vehiculo['anio']] = 0;
            }
            $inventarioPorAnio[$vehiculo['anio']]++;
        }

        $data = [
            'title' => 'Reporte de Inventario',
            'vehiculos' => $vehiculos,
            'estadisticas' => $estadisticasInventario,
            'inventario_por_marca' => $inventarioPorMarca,
            'inventario_por_anio' => $inventarioPorAnio
        ];

        return view('reportes/inventario', $data);
    }

    public function exportarVentas()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $fechaInicio = $this->request->getGet('fecha_inicio') ?: date('Y-m-01');
        $fechaFin = $this->request->getGet('fecha_fin') ?: date('Y-m-t');

        $builder = $this->ventaModel->builder();
        $ventas = $builder->select('ventas.numero_factura, ventas.fecha_venta, ventas.total_venta,
                                   clientes.nombres, clientes.apellidos, clientes.dui,
                                   vehiculos.marca, vehiculos.modelo, vehiculos.anio,
                                   ventas.estado')
                         ->join('creditos', 'creditos.id = ventas.credito_id')
                         ->join('clientes', 'clientes.id = creditos.cliente_id')
                         ->join('vehiculos', 'vehiculos.id = creditos.vehiculo_id')
                         ->where('ventas.fecha_venta >=', $fechaInicio)
                         ->where('ventas.fecha_venta <=', $fechaFin)
                         ->orderBy('ventas.fecha_venta', 'DESC')
                         ->get()
                         ->getResultArray();

        // Generar CSV
        $filename = 'ventas_' . $fechaInicio . '_a_' . $fechaFin . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // Encabezados
        fputcsv($output, [
            'No. Factura', 'Fecha', 'Cliente', 'DUI', 'Vehículo', 
            'Año', 'Total Venta', 'Estado'
        ]);

        // Datos
        foreach ($ventas as $venta) {
            fputcsv($output, [
                $venta['numero_factura'],
                $venta['fecha_venta'],
                $venta['nombres'] . ' ' . $venta['apellidos'],
                $venta['dui'],
                $venta['marca'] . ' ' . $venta['modelo'],
                $venta['anio'],
                '$' . number_format($venta['total_venta'], 2),
                ucfirst($venta['estado'])
            ]);
        }

        fclose($output);
        exit;
    }
}