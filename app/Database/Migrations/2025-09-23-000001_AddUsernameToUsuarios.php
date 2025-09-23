<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUsernameToUsuarios extends Migration
{
    public function up()
    {
        $this->forge->addColumn('usuarios', [
            'username' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'unique' => true,
                'null' => true,
                'after' => 'nombre'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('usuarios', 'username');
    }
}