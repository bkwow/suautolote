<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateVentas extends Migration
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
            'numero_factura' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'unique'     => true,
            ],
            'fecha_venta' => [
                'type' => 'DATE',
            ],
            'precio_venta' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'descuento' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0,
            ],
            'impuestos' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0,
            ],
            'total_venta' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'estado' => [
                'type'       => 'ENUM',
                'constraint' => ['pendiente', 'completada', 'cancelada'],
                'default'    => 'pendiente',
            ],
            'fecha_entrega' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'contrato_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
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
        $this->forge->addKey('numero_factura');
        $this->forge->addForeignKey('credito_id', 'creditos', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('ventas');
    }

    public function down()
    {
        $this->forge->dropTable('ventas');
    }
}