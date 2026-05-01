<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Plane2Schema extends Migration
{
    public function up()
    {
        /* -------------------------------------------------------------
         * 1. CREATE NEW TABLES
         * ------------------------------------------------------------- */
         
        // 1. brands
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'slug' => ['type' => 'VARCHAR', 'constraint' => '100', 'unique' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('brands');

        // 2. product_images
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'product_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'image' => ['type' => 'VARCHAR', 'constraint' => '255'],
            'is_primary' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('product_images');

        // 3. product_variants
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'product_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'size' => ['type' => 'VARCHAR', 'constraint' => '10', 'null' => true],
            'color' => ['type' => 'VARCHAR', 'constraint' => '50', 'null' => true],
            'stock' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('product_variants');

        // 4. product_tags
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => '100'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('product_tags');

        // 5. product_tag_relations
        $this->forge->addField([
            'product_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'tag_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('tag_id', 'product_tags', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('product_tag_relations');

        // 6. related_products
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'product_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'related_product_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('related_product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('related_products');

        // 7. marketplaces
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => '50'],
            'icon' => ['type' => 'VARCHAR', 'constraint' => '100', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('marketplaces');

        // Insert default marketplaces
        $db = \Config\Database::connect();
        $db->table('marketplaces')->insertBatch([
            ['name' => 'Shopee', 'icon' => 'fas fa-shopping-bag'],
            ['name' => 'Tokopedia', 'icon' => 'fas fa-store'],
            ['name' => 'Lazada', 'icon' => 'fas fa-shopping-cart'],
        ]);

        // 8. product_marketplaces
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'product_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'marketplace_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'url' => ['type' => 'VARCHAR', 'constraint' => '255'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('marketplace_id', 'marketplaces', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('product_marketplaces');

        // 9. discounts
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'product_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'type' => ['type' => 'ENUM', 'constraint' => ['percent', 'price'], 'default' => 'price'],
            'value' => ['type' => 'INT', 'constraint' => 11],
            'start_date' => ['type' => 'DATETIME', 'null' => true],
            'end_date' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('discounts');

        // 10. reviews
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'product_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'rating' => ['type' => 'INT', 'constraint' => 1],
            'comment' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('reviews');


        /* -------------------------------------------------------------
         * 2. ALTER PRODUCTS TABLE
         * ------------------------------------------------------------- */
         
        // A. Rename sale_price to discount_price
        $fieldsToModify = [
            'sale_price' => [
                'name' => 'discount_price',
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'null' => true,
            ]
        ];
        $this->forge->modifyColumn('products', $fieldsToModify);

        // B. Add brand_id, short_description, is_new
        $fieldsToAdd = [
            'brand_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'after' => 'category_id'],
            'short_description' => ['type' => 'TEXT', 'null' => true, 'after' => 'slug'],
            'is_new' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'weight']
        ];
        $this->forge->addColumn('products', $fieldsToAdd);

        // Add foreign key for brand_id
        // NOTE: $this->forge->addForeignKey on existing table requires raw SQL in some CI4 versions,
        // but let's try raw DB query to be safe.
        $db->query('ALTER TABLE products ADD CONSTRAINT products_brand_foreign FOREIGN KEY (brand_id) REFERENCES brands(id) ON DELETE SET NULL ON UPDATE CASCADE');

        // C. Drop images column (Warning: this deletes existing product image data)
        $this->forge->dropColumn('products', 'images');
    }

    public function down()
    {
        // Revert dropping images
        $this->forge->addColumn('products', [
            'images' => ['type' => 'TEXT', 'null' => true, 'after' => 'weight']
        ]);

        // Drop brand foreign key
        $db = \Config\Database::connect();
        $db->query('ALTER TABLE products DROP FOREIGN KEY products_brand_foreign');

        // Revert columns
        $this->forge->dropColumn('products', 'brand_id');
        $this->forge->dropColumn('products', 'short_description');
        $this->forge->dropColumn('products', 'is_new');

        // Rename back to sale_price
        $this->forge->modifyColumn('products', [
            'discount_price' => [
                'name' => 'sale_price',
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'null' => true,
            ]
        ]);

        // Drop new tables
        $this->forge->dropTable('reviews', true);
        $this->forge->dropTable('discounts', true);
        $this->forge->dropTable('product_marketplaces', true);
        $this->forge->dropTable('marketplaces', true);
        $this->forge->dropTable('related_products', true);
        $this->forge->dropTable('product_tag_relations', true);
        $this->forge->dropTable('product_tags', true);
        $this->forge->dropTable('product_variants', true);
        $this->forge->dropTable('product_images', true);
        $this->forge->dropTable('brands', true);
    }
}
