<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class AddUsernameColumn extends BaseCommand
{
    protected $group       = 'Database';
    protected $name        = 'db:add-username';
    protected $description = 'Add username column to usuarios table';

    public function run(array $params)
    {
        $db = \Config\Database::connect();

        try {
            // Check if username column already exists
            $fields = $db->getFieldNames('usuarios');
            if (in_array('username', $fields)) {
                CLI::write('Username column already exists!', 'yellow');
                return;
            }

            // Add username column
            $sql = "ALTER TABLE usuarios ADD COLUMN username VARCHAR(50) UNIQUE AFTER nombre";
            $db->query($sql);

            CLI::write('Username column added successfully!', 'green');

            // Update existing users with usernames based on their names
            $users = $db->table('usuarios')->get()->getResultArray();

            foreach ($users as $user) {
                $username = strtolower(str_replace(' ', '', $user['nombre']));
                $db->table('usuarios')->where('id', $user['id'])->update(['username' => $username]);
                CLI::write("Updated user ID {$user['id']} with username: {$username}", 'green');
            }

            CLI::write('Usernames updated for existing users!', 'green');

        } catch (\Exception $e) {
            CLI::error('Error: ' . $e->getMessage());
        }
    }
}