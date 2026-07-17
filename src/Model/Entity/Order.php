<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Order Entity
 *
 * @property int $order_id
 * @property int $user_id
 * @property \Cake\I18n\DateTime|null $order_date
 * @property string $total_price
 * @property string|null $payment_method
 * @property string|null $status
 *
 * Associations:
 *
 * @property \App\Model\Entity\User $user
 * @property array<\App\Model\Entity\OrderItem> $order_items
 */
class Order extends Entity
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
        'user_id' => true,

        'order_date' => true,

        'total_price' => true,

        'payment_method' => true,

        'status' => true,


        /*
         * =========================================
         * ASSOCIATIONS
         * =========================================
         */
        'user' => true,

        'order_items' => true,
    ];
}