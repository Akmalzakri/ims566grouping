<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * CartItem Entity
 *
 * Database table:
 * cart_items
 *
 * Fields:
 * - cart_item_id
 * - cart_id
 * - product_id
 * - quantity
 * - subtotal
 *
 * Associations:
 * - cart
 * - product
 */
class CartItem extends Entity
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
         * ID cart yang memiliki item ini.
         */
        'cart_id' => true,

        /*
         * Product yang dimasukkan ke cart.
         */
        'product_id' => true,

        /*
         * Jumlah unit product.
         */
        'quantity' => true,

        /*
         * price x quantity
         */
        'subtotal' => true,


        /*
         * =========================================
         * ASSOCIATION FIELDS
         * =========================================
         */

        /*
         * belongsTo Carts
         */
        'cart' => true,

        /*
         * belongsTo Products
         */
        'product' => true,
    ];
}