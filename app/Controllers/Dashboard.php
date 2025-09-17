<?php

namespace App\Controllers;

use App\Models\VehiculoModel;
use App\Models\ClienteModel;
use App\Models\CreditoModel;
use App\Models\VentaModel;
use App\Models\PagoModel;

class Dashboard extends BaseController
{
    protected $vehiculoModel;
    protected $clienteModel;
    protected $creditoModel;
    protected $ventaModel;
    protected $pagoModel;

    public function __construct()
    {
        $this->vehiculoModel = new VehiculoModel();
        $this->clienteModel = new ClienteModel();
        $this->creditoModel = new CreditoModel();
        $this->ventaModel = new VentaModel();
        $this->pagoModel = new PagoModel();
    }

    public function index()
    {
        // Verificar si el usuario está logueado
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        // Obtener estadísticas del dashboard
        $data = [
            'total_vehiculos' => $this->vehiculoModel->countAllResults(),
            'vehiculos_disponibles' => $this->vehiculoModel->where('estado', 'disponible')->countAllResults(),
            'total_clientes' => $this->clienteModel->where('activo', true)->countAllResults(),
            'creditos_pendientes' => $this->creditoModel->where('estado', 'pendiente')->countAllResults(),
            'ventas_mes' => count($this->ventaModel->obtenerVentasDelMes()),
            'pagos_vencidos' => count($this->pagoModel->obtenerPagosVencidos()),
            'vehiculos_recientes' => $this->vehiculoModel->orderBy('created_at', 'DESC')->limit(5)->findAll(),
            'creditos_recientes' => $this->creditoModel->obtenerCreditosPendientes(),
            'usuario_actual' => [
                'nombre' => session()->get('nombre'),
                'rol' => session()->get('rol')
            ]
        ];

        return view('dashboard/index', $data);
    }

    public function estadisticas()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        // Estadísticas más detalladas
        $ventasAnio = [];
        for ($mes = 1; $mes <= 12; $mes++) {
            $ventas = $this->ventaModel->obtenerVentasDelMes($mes, date('Y'));
            $ventasAnio[$mes] = [
                'mes' => $mes,
                'cantidad' => count($ventas),
                'total' => array_sum(array_column($ventas, 'total_venta'))
            ];
        }

        $data = [
            'ventas_por_mes' => $ventasAnio,
            'creditos_por_estado' => [
                'pendiente' => $this->creditoModel->where('estado', 'pendiente')->countAllResults(),
                'aprobado' => $this->creditoModel->where('estado', 'aprobado')->countAllResults(),
                'rechazado' => $this->creditoModel->where('estado', 'rechazado')->countAllResults(),
                'desembolsado' => $this->creditoModel->where('estado', 'desembolsado')->countAllResults()
            ]
        ];

        return view('dashboard/estadisticas', $data);
    }
}