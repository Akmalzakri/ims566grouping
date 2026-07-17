<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * OrderItem Entity
 *
 * Database fields:
 *
 * @property int $order_item_id
 * @property int $order_id
 * @property int $product_id
 * @property int $quantity
 * @property string $price
 * @property string $subtotal
 *
 * Associations:
 *
 * @property \App\Model\Entity\Order $order
 * @property \App\Model\Entity\Product $product
 */
class OrderItem extends Entity
{
    /**
     * Fields that can be mass assigned.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [

        /*
         * =========================================
         * DATABASE FIELDS
         * =========================================
         */
        'order_id' => true,

        'product_id' => true,

        'quantity' => true,

        'price' => true,

        'subtotal' => true,


        /*
         * =========================================
         * ASSOCIATIONS
         * =========================================
         */
        'order' => true,

        'product' => true,
    ];
}