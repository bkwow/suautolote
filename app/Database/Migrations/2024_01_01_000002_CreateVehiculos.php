<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateVehiculos extends Migration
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
            'marca' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'modelo' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'anio' => [
                'type'       => 'INT',
                'constraint' => 4,
            ],
            'color' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'vin' => [
                'type'       => 'VARCHAR',
                'constraint' => 17,
                'unique'     => true,
            ],
            'placa' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => true,
            ],
            'precio' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'kilometraje' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'combustible' => [
                'type'       => 'ENUM',
                'constraint' => ['gasolina', 'diesel', 'hibrido', 'electrico'],
                'default'    => 'gasolina',
            ],
            'transmision' => [
                'type'       => 'ENUM',
                'constraint' => ['manual', 'automatica'],
                'default'    => 'manual',
            ],
            'estado' => [
                'type'       => 'ENUM',
                'constraint' => ['disponible', 'reservado', 'vendido'],
                'default'    => 'disponible',
            ],
            'verificacion_robo' => [
                'type'       => 'TEXT',
                'null'       => true,
            ],
            'observaciones' => [
                'type'       => 'TEXT',
                'null'       => true,
            ],
            'imagen_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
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
        $this->forge->addKey('vin');
        $this->forge->addKey('estado');
        $this->forge->createTable('vehiculos');
    }

    public function down()
    {
        $this->forge->dropTable('vehiculos');
    }
}