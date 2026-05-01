<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterUserRoles extends Migration
{
    public function up()
    {
        $fields = [
            'role' => [
                'name'       => 'role',
                'type'       => 'ENUM',
                'constraint' => ['admin', 'customer', 'sales'],
                'default'    => 'customer',
            ],
        ];
        $this->forge->modifyColumn('users', $fields);
    }

    public function down()
    {
        // Notice: down migration might fail if there are existing users with 'sales' role.
        $fields = [
            'role' => [
                'name'       => 'role',
                'type'       => 'ENUM',
                'constraint' => ['admin', 'customer'],
                'default'    => 'customer',
            ],
        ];
        $this->forge->modifyColumn('users', $fields);
    }
}
