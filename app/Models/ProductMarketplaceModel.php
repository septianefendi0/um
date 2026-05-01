<?php
namespace App\Models;
use CodeIgniter\Model;

class ProductMarketplaceModel extends Model {
    protected $table = 'product_marketplaces';
    protected $primaryKey = 'id';
    protected $allowedFields = ['product_id', 'marketplace_id', 'url'];
}
