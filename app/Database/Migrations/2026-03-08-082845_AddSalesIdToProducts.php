<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSalesIdToProducts extends Migration
{
    public function up()
    {
        $this->forge->addColumn('products', [
            'sales_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'brand_id'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('products', 'sales_id');
    }
}
