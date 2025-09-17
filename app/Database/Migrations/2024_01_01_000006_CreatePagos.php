<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePagos extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'credito_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'numero_cuota' => [
                'type'       => 'INT',
                'constraint' => 3,
            ],
            'monto_cuota' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'fecha_vencimiento' => [
                'type' => 'DATE',
            ],
            'fecha_pago' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'monto_pagado' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
            ],
            'interes_mora' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'default'    => 0,
            ],
            'estado' => [
                'type'       => 'ENUM',
                'constraint' => ['pendiente', 'pagado', 'vencido', 'parcial'],
                'default'    => 'pendiente',
            ],
            'metodo_pago' => [
                'type'       => 'ENUM',
                'constraint' => ['efectivo', 'transferencia', 'cheque', 'tarjeta'],
                'null'       => true,
            ],
            'numero_recibo' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            'observaciones' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey(['credito_id', 'numero_cuota']);
        $this->forge->addKey('fecha_vencimiento');
        $this->forge->addForeignKey('credito_id', 'creditos', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('pagos');
    }

    public function down()
    {
        $this->forge->dropTable('pagos');
    }
}