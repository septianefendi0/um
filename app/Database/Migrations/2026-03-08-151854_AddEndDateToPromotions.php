<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEndDateToPromotions extends Migration
{
    public function up()
    {
        $this->forge->addColumn('promotions', [
            'end_date' => [
                'type' => 'DATETIME',
                'null' => true,
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('promotions', 'end_date');
    }
}
