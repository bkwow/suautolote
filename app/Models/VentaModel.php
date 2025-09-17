<?php

namespace App\Models;

use CodeIgniter\Model;

class VentaModel extends Model
{
    protected $table            = 'ventas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'credito_id', 'numero_factura', 'fecha_venta', 'precio_venta', 
        'descuento', 'impuestos', 'total_venta', 'estado', 
        'fecha_entrega', 'contrato_url', 'observaciones'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'credito_id'      => 'required|integer',
        'numero_factura'  => 'required|max_length[20]|is_unique[ventas.numero_factura,id,{id}]',
        'fecha_venta'     => 'required|valid_date',
        'precio_venta'    => 'required|decimal|greater_than[0]',
        'total_venta'     => 'required|decimal|greater_than[0]'
    ];

    protected $validationMessages = [
        'numero_factura' => [
            'required' => 'El número de factura es obligatorio',
            'is_unique' => 'Este número de factura ya existe'
        ],
        'precio_venta' => [
            'required' => 'El precio de venta es obligatorio',
            'greater_than' => 'El precio debe ser mayor a 0'
        ]
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function generarNumeroFactura()
    {
        $ultimaVenta = $this->orderBy('id', 'DESC')->first();
        $numero = 1;

        if ($ultimaVenta) {
            $numero = intval(substr($ultimaVenta['numero_factura'], -6)) + 1;
        }

        return 'FAC-' . date('Y') . '-' . str_pad($numero, 6, '0', STR_PAD_LEFT);
    }

    public function obtenerConDetalles($id)
    {
        return $this->select('ventas.*, 
                             creditos.monto_credito, creditos.plazo_meses,
                             clientes.nombres, clientes.apellidos, clientes.dui,
                             vehiculos.marca, vehiculos.modelo, vehiculos.anio, vehiculos.vin')
                   ->join('creditos', 'creditos.id = ventas.credito_id')
                   ->join('clientes', 'clientes.id = creditos.cliente_id')
                   ->join('vehiculos', 'vehiculos.id = creditos.vehiculo_id')
                   ->where('ventas.id', $id)
                   ->first();
    }

    public function calcularImpuestos($precio, $tasaIva = 13)
    {
        return round($precio * ($tasaIva / 100), 2);
    }

    public function completarVenta($id, $fechaEntrega)
    {
        return $this->update($id, [
            'estado' => 'completada',
            'fecha_entrega' => $fechaEntrega
        ]);
    }

    public function obtenerVentasDelMes($mes = null, $anio = null)
    {
        if (!$mes) $mes = date('m');
        if (!$anio) $anio = date('Y');

        return $this->where('MONTH(fecha_venta)', $mes)
                   ->where('YEAR(fecha_venta)', $anio)
                   ->where('estado', 'completada')
                   ->findAll();
    }
}