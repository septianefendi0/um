<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterRoleEnumInUsers extends Migration
{
    public function up()
    {
        $this->db->query("ALTER TABLE `users` CHANGE `role` `role` ENUM('admin','customer','sales','seller') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT 'customer';");
    }

    public function down()
    {
        $this->db->query("ALTER TABLE `users` CHANGE `role` `role` ENUM('admin','customer','sales') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT 'customer';");
    }
}
