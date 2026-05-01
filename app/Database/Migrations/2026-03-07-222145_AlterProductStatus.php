<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterProductStatus extends Migration
{
    public function up()
    {
        $fields = [
            'status' => [
                'name'       => 'status',
                'type'       => 'ENUM',
                'constraint' => ['published', 'draft', 'archived'],
                'default'    => 'published',
            ],
        ];
        $this->forge->modifyColumn('products', $fields);
        
        // Update any existing 'active' to 'published' and 'inactive' to 'draft' just in case.
        $db = \Config\Database::connect();
        $db->query("UPDATE products SET status = 'published' WHERE status = '' OR status IS NULL");
    }

    public function down()
    {
        $fields = [
            'status' => [
                'name'       => 'status',
                'type'       => 'ENUM',
                'constraint' => ['active', 'inactive'],
                'default'    => 'active',
            ],
        ];
        $this->forge->modifyColumn('products', $fields);
    }
}
