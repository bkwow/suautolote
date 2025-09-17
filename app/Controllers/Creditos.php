<?php

namespace App\Controllers;

use App\Models\CreditoModel;
use App\Models\ClienteModel;
use App\Models\VehiculoModel;
use App\Models\PagoModel;

class Creditos extends BaseController
{
    protected $creditoModel;
    protected $clienteModel;
    protected $vehiculoModel;
    protected $pagoModel;

    public function __construct()
    {
        $this->creditoModel = new CreditoModel();
        $this->clienteModel = new ClienteModel();
        $this->vehiculoModel = new VehiculoModel();
        $this->pagoModel = new PagoModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $estado = $this->request->getGet('estado');

        $builder = $this->creditoModel->builder();
        $builder->select('creditos.*, 
                         clientes.nombres, clientes.apellidos, clientes.dui,
                         vehiculos.marca, vehiculos.modelo, vehiculos.anio')
               ->join('clientes', 'clientes.id = creditos.cliente_id')
               ->join('vehiculos', 'vehiculos.id = creditos.vehiculo_id')
               ->orderBy('creditos.created_at', 'DESC');

        if ($estado) {
            $builder->where('creditos.estado', $estado);
        }

        $creditos = $builder->get()->getResultArray();

        $data = [
            'creditos' => $creditos,
            'estado_filtro' => $estado
        ];

        return view('creditos/index', $data);
    }

    public function crear()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        if ($this->request->getMethod() == 'POST') {
            $montoPrecio = $this->request->getPost('precio_vehiculo');
            $montoPrima = $this->request->getPost('monto_prima');
            $montoCre = $montoPrecio - $montoPrima;
            $plazoMeses = $this->request->getPost('plazo_meses');
            $tasaInteres = $this->request->getPost('tasa_interes');

            // Calcular cuota mensual
            $cuotaMensual = $this->creditoModel->calcularCuotaMensual($montoCre, $tasaInteres, $plazoMeses);

            $data = [
                'cliente_id' => $this->request->getPost('cliente_id'),
                'vehiculo_id' => $this->request->getPost('vehiculo_id'),
                'monto_credito' => $montoCre,
                'monto_prima' => $montoPrima,
                'plazo_meses' => $plazoMeses,
                'tasa_interes' => $tasaInteres,
                'cuota_mensual' => $cuotaMensual,
                'fecha_solicitud' => date('Y-m-d'),
                'usuario_id' => session()->get('usuario_id'),
                'observaciones' => $this->request->getPost('observaciones')
            ];

            if ($this->creditoModel->save($data)) {
                // Cambiar estado del vehículo a reservado
                $this->vehiculoModel->cambiarEstado($data['vehiculo_id'], 'reservado');

                session()->setFlashdata('success', 'Solicitud de crédito creada exitosamente');
                return redirect()->to('/creditos');
            } else {
                $data['validation'] = $this->creditoModel->errors();
            }
        }

        $data['clientes'] = $this->clienteModel->where('activo', true)->findAll();
        $data['vehiculos'] = $this->vehiculoModel->getVehiculosDisponibles();

        return view('creditos/crear', $data ?? []);
    }

    public function ver($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $credito = $this->creditoModel->obtenerConDetalles($id);

        if (!$credito) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Crédito no encontrado');
        }

        // Obtener historial de pagos si existe
        $pagos = $this->pagoModel->obtenerHistorialPagos($id);

        $data = [
            'credito' => $credito,
            'pagos' => $pagos
        ];

        return view('creditos/ver', $data);
    }

    public function aprobar($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('rol') == 'cobrador') {
            return redirect()->to('/creditos')->with('error', 'No tiene permisos para aprobar créditos');
        }

        if ($this->creditoModel->aprobarCredito($id, session()->get('usuario_id'))) {
            session()->setFlashdata('success', 'Crédito aprobado exitosamente');
        } else {
            session()->setFlashdata('error', 'Error al aprobar crédito');
        }

        return redirect()->to('/creditos/ver/' . $id);
    }

    public function rechazar($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('rol') == 'cobrador') {
            return redirect()->to('/creditos')->with('error', 'No tiene permisos para rechazar créditos');
        }

        $observaciones = $this->request->getPost('observaciones') ?? 'Crédito rechazado';

        if ($this->creditoModel->rechazarCredito($id, $observaciones, session()->get('usuario_id'))) {
            // Liberar el vehículo
            $credito = $this->creditoModel->find($id);
            if ($credito) {
                $this->vehiculoModel->cambiarEstado($credito['vehiculo_id'], 'disponible');
            }

            session()->setFlashdata('success', 'Crédito rechazado');
        } else {
            session()->setFlashdata('error', 'Error al rechazar crédito');
        }

        return redirect()->to('/creditos/ver/' . $id);
    }

    public function calcularCuota()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['error' => 'No autorizado']);
        }

        $monto = $this->request->getPost('monto');
        $tasa = $this->request->getPost('tasa');
        $plazo = $this->request->getPost('plazo');

        $cuota = $this->creditoModel->calcularCuotaMensual($monto, $tasa, $plazo);

        return $this->response->setJSON(['cuota' => $cuota]);
    }
}