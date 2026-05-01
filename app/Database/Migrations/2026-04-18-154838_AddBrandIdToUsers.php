<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBrandIdToUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'brand_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'role'
            ],
        ]);

        $this->db->query('ALTER TABLE users ADD CONSTRAINT fk_users_brand_id FOREIGN KEY (brand_id) REFERENCES brands(id) ON DELETE SET NULL ON UPDATE CASCADE');
    }

    public function down()
    {
        $this->db->query('ALTER TABLE users DROP FOREIGN KEY fk_users_brand_id');
        $this->forge->dropColumn('users', 'brand_id');
    }
}
