<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class CheckTable extends BaseCommand
{
    /**
     * The Command's Group
     *
     * @var string
     */
    protected $group = 'App';

    /**
     * The Command's Name
     *
     * @var string
     */
    protected $name = 'command:name';

    /**
     * The Command's Description
     *
     * @var string
     */
    protected $description = '';

    /**
     * The Command's Usage
     *
     * @var string
     */
    protected $usage = 'command:name [arguments] [options]';

    /**
     * The Command's Arguments
     *
     * @var array
     */
    protected $arguments = [];

    /**
     * The Command's Options
     *
     * @var array
     */
    protected $options = [];

    /**
     * Actually execute a command.
     *
     * @param array $params
     */
    public function run(array $params)
    {
        $db = \Config\Database::connect();
        $products = $db->table('products')->select('id, name, status')->get()->getResultArray();
        CLI::write("Total products: " . count($products));
        foreach($products as $p) {
            CLI::write("ID: {$p['id']} | Name: {$p['name']} | Status: {$p['status']}");
            // Update to published if empty
            if (empty($p['status']) || $p['status'] == 'active') {
                $db->table('products')->where('id', $p['id'])->update(['status' => 'published']);
            }
        }
        $products = $db->table('products')->select('id, name, status')->get()->getResultArray();
        foreach($products as $p) {
            CLI::write("UPDATED -> ID: {$p['id']} | Name: {$p['name']} | Status: {$p['status']}");
        }
    }
}
