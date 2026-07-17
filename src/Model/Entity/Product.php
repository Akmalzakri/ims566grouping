<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Product Entity
 *
 * Relationships:
 * - belongsTo Category
 * - hasMany OrderItems
 * - hasMany CartItems
 */
class Product extends Entity
{
    /**
     * Fields that can be mass assigned
     * using newEntity() or patchEntity().
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [

        /*
         * =========================================
         * DATABASE FIELDS
         * =========================================
         */

        /*
         * Foreign key:
         * products.category_id
         */
        'category_id' => true,

        /*
         * Product name.
         */
        'product_name' => true,

        /*
         * Product description.
         */
        'description' => true,

        /*
         * Product price.
         */
        'price' => true,

        /*
         * Available stock.
         */
        'stock' => true,

        /*
         * Product image filename/path.
         */
        'image' => true,

        /*
         * Product status.
         *
         * Example:
         * active
         * inactive
         */
        'status' => true,

        /*
         * Product creation timestamp.
         */
        'created_at' => true,


        /*
         * =========================================
         * ASSOCIATION FIELDS
         * =========================================
         */

        /*
         * belongsTo Categories
         *
         * CakePHP property:
         * $product->category
         */
        'category' => true,

        /*
         * hasMany OrderItems
         *
         * CakePHP property:
         * $product->order_items
         */
        'order_items' => true,

        /*
         * hasMany CartItems
         *
         * CakePHP property:
         * $product->cart_items
         */
        'cart_items' => true,
    ];
}