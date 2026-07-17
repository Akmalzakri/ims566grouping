<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Cart Entity
 *
 * Database table:
 * cart
 *
 * Fields:
 * - cart_id
 * - user_id
 * - created_at
 *
 * Associations:
 * - user
 * - cart_items
 */
class Cart extends Entity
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

        'user_id' => true,

        'created_at' => true,


        /*
         * =========================================
         * ASSOCIATION FIELDS
         * =========================================
         */

        /*
         * belongsTo Users
         */
        'user' => true,

        /*
         * hasMany CartItems
         */
        'cart_items' => true,
    ];
}