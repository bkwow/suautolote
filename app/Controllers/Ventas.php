<?php

namespace App\Controllers;

use App\Models\VentaModel;
use App\Models\CreditoModel;
use App\Models\VehiculoModel;
use App\Models\PagoModel;

class Ventas extends BaseController
{
    protected $ventaModel;
    protected $creditoModel;
    protected $vehiculoModel;
    protected $pagoModel;

    public function __construct()
    {
        $this->ventaModel = new VentaModel();
        $this->creditoModel = new CreditoModel();
        $this->vehiculoModel = new VehiculoModel();
        $this->pagoModel = new PagoModel();
    }

    public function index()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $estado = $this->request->getGet('estado');

        $builder = $this->ventaModel->builder();
        $builder->select('ventas.*, 
                         creditos.monto_credito, creditos.plazo_meses,
                         clientes.nombres, clientes.apellidos, clientes.dui,
                         vehiculos.marca, vehiculos.modelo, vehiculos.anio')
               ->join('creditos', 'creditos.id = ventas.credito_id')
               ->join('clientes', 'clientes.id = creditos.cliente_id')
               ->join('vehiculos', 'vehiculos.id = creditos.vehiculo_id')
               ->orderBy('ventas.created_at', 'DESC');

        if ($estado) {
            $builder->where('ventas.estado', $estado);
        }

        $ventas = $builder->get()->getResultArray();

        $data = [
            'title' => 'Gestión de Ventas',
            'ventas' => $ventas,
            'estado_filtro' => $estado
        ];

        return view('ventas/index', $data);
    }

    public function crear($creditoId)
    {
        $roleCheck = $this->checkRole(['admin', 'vendedor']);
        if ($roleCheck) return $roleCheck;

        // Verificar que el crédito existe y está aprobado
        $credito = $this->creditoModel->obtenerConDetalles($creditoId);

        if (!$credito || $credito['estado'] !== 'aprobado') {
            return redirect()->to('/creditos')->with('error', 'El crédito debe estar aprobado para generar una venta');
        }

        // Verificar si ya existe una venta para este crédito
        $ventaExistente = $this->ventaModel->where('credito_id', $creditoId)->first();
        if ($ventaExistente) {
            return redirect()->to('/ventas/ver/' . $ventaExistente['id']);
        }

        $data = [
            'title' => 'Generar Venta',
            'credito' => $credito
        ];

        if ($this->request->getMethod() == 'POST') {
            $precioVenta = $this->request->getPost('precio_venta') ?: $credito['precio'];
            $descuento = $this->request->getPost('descuento') ?: 0;
            $impuestos = $this->ventaModel->calcularImpuestos($precioVenta - $descuento);
            $totalVenta = ($precioVenta - $descuento) + $impuestos;

            $ventaData = [
                'credito_id' => $creditoId,
                'numero_factura' => $this->ventaModel->generarNumeroFactura(),
                'fecha_venta' => $this->request->getPost('fecha_venta') ?: date('Y-m-d'),
                'precio_venta' => $precioVenta,
                'descuento' => $descuento,
                'impuestos' => $impuestos,
                'total_venta' => $totalVenta,
                'observaciones' => $this->request->getPost('observaciones')
            ];

            if ($this->ventaModel->save($ventaData)) {
                $ventaId = $this->ventaModel->getInsertID();

                // Cambiar estado del crédito a desembolsado
                $this->creditoModel->update($creditoId, ['estado' => 'desembolsado']);

                // Cambiar estado del vehículo a vendido
                $this->vehiculoModel->cambiarEstado($credito['vehiculo_id'], 'vendido');

                // Generar plan de pagos
                $this->pagoModel->generarCuotas(
                    $creditoId,
                    $credito['cuota_mensual'],
                    $credito['plazo_meses'],
                    $ventaData['fecha_venta']
                );

                return redirect()->to('/ventas/ver/' . $ventaId)->with('success', 'Venta generada exitosamente');
            } else {
                $data['validation'] = $this->ventaModel->errors();
            }
        }

        return view('ventas/crear', $data);
    }

    public function ver($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $venta = $this->ventaModel->obtenerConDetalles($id);

        if (!$venta) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Venta no encontrada');
        }

        // Obtener plan de pagos
        $pagos = $this->pagoModel->obtenerHistorialPagos($venta['credito_id']);

        $data = [
            'title' => 'Detalles de Venta',
            'venta' => $venta,
            'pagos' => $pagos
        ];

        return view('ventas/ver', $data);
    }

    public function completar($id)
    {
        $roleCheck = $this->checkRole(['admin', 'vendedor']);
        if ($roleCheck) return $roleCheck;

        $venta = $this->ventaModel->find($id);

        if (!$venta) {
            return redirect()->to('/ventas')->with('error', 'Venta no encontrada');
        }

        if ($venta['estado'] === 'completada') {
            return redirect()->to('/ventas/ver/' . $id)->with('info', 'Esta venta ya está completada');
        }

        $fechaEntrega = $this->request->getPost('fecha_entrega') ?: date('Y-m-d');

        if ($this->ventaModel->completarVenta($id, $fechaEntrega)) {
            return redirect()->to('/ventas/ver/' . $id)->with('success', 'Venta completada exitosamente');
        } else {
            return redirect()->to('/ventas/ver/' . $id)->with('error', 'Error al completar la venta');
        }
    }

    public function imprimirContrato($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $venta = $this->ventaModel->obtenerConDetalles($id);

        if (!$venta) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Venta no encontrada');
        }

        $data = [
            'title' => 'Contrato de Venta',
            'venta' => $venta
        ];

        return view('ventas/contrato', $data);
    }
}