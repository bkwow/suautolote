<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class FixUsernames extends BaseCommand
{
    protected $group       = 'Database';
    protected $name        = 'db:fix-usernames';
    protected $description = 'Fix usernames for existing users';

    public function run(array $params)
    {
        $db = \Config\Database::connect();

        try {
            // Update specific usernames
            $db->table('usuarios')->where('id', 1)->update(['username' => 'administrador']);
            CLI::write('Updated user ID 1 with username: administrador', 'green');

            $db->table('usuarios')->where('id', 2)->update(['username' => 'wilmer']);
            CLI::write('Updated user ID 2 with username: wilmer', 'green');

            CLI::write('Usernames fixed successfully!', 'green');

        } catch (\Exception $e) {
            CLI::error('Error: ' . $e->getMessage());
        }
    }
}