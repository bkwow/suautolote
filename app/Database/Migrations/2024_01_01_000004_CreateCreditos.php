<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCreditos extends Migration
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
            'cliente_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'vehiculo_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'monto_credito' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'monto_prima' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'plazo_meses' => [
                'type'       => 'INT',
                'constraint' => 3,
            ],
            'tasa_interes' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
            ],
            'cuota_mensual' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'estado' => [
                'type'       => 'ENUM',
                'constraint' => ['pendiente', 'aprobado', 'rechazado', 'desembolsado', 'finalizado'],
                'default'    => 'pendiente',
            ],
            'fecha_solicitud' => [
                'type' => 'DATE',
            ],
            'fecha_aprobacion' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'fecha_desembolso' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'observaciones' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'usuario_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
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
        $this->forge->addForeignKey('cliente_id', 'clientes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('vehiculo_id', 'vehiculos', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('usuario_id', 'usuarios', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('creditos');
    }

    public function down()
    {
        $this->forge->dropTable('creditos');
    }
}