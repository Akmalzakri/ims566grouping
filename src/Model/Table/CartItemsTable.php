<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * CartItems Model
 *
 * Database table:
 * cart_items
 *
 * Relationships:
 * CartItems belongsTo Carts
 * CartItems belongsTo Products
 */
class CartItemsTable extends Table
{
    /**
     * Initialize method.
     *
     * @param array<string, mixed> $config Configuration.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        /*
         * =========================================
         * TABLE CONFIGURATION
         * =========================================
         */
        $this->setTable('cart_items');

        $this->setPrimaryKey('cart_item_id');

        $this->setDisplayField('cart_item_id');


        /*
         * =========================================
         * CART ITEM BELONGS TO CART
         * =========================================
         *
         * cart_items.cart_id
         * ->
         * cart.cart_id
         *
         * IMPORTANT:
         * Alias kita guna "Carts"
         * walaupun nama database table ialah "cart".
         *
         * CartsTable.php akan handle:
         *
         * $this->setTable('cart');
         */
        $this->belongsTo('Carts', [
            'foreignKey' => 'cart_id',
            'joinType' => 'INNER',
        ]);


        /*
         * =========================================
         * CART ITEM BELONGS TO PRODUCT
         * =========================================
         *
         * cart_items.product_id
         * ->
         * products.product_id
         */
        $this->belongsTo('Products', [
            'foreignKey' => 'product_id',
            'joinType' => 'INNER',
        ]);
    }


    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(
        Validator $validator
    ): Validator {

        /*
         * =========================================
         * CART ID
         * =========================================
         */
        $validator
            ->integer(
                'cart_id',
                'Cart ID must be a valid number.'
            )
            ->requirePresence(
                'cart_id',
                'create',
                'Cart ID is required.'
            )
            ->notEmptyString(
                'cart_id',
                'Cart ID cannot be empty.'
            );


        /*
         * =========================================
         * PRODUCT ID
         * =========================================
         */
        $validator
            ->integer(
                'product_id',
                'Product ID must be a valid number.'
            )
            ->requirePresence(
                'product_id',
                'create',
                'Product ID is required.'
            )
            ->notEmptyString(
                'product_id',
                'Product ID cannot be empty.'
            );


        /*
         * =========================================
         * QUANTITY
         * =========================================
         *
         * Minimum quantity = 1
         */
        $validator
            ->integer(
                'quantity',
                'Quantity must be a valid number.'
            )
            ->requirePresence(
                'quantity',
                'create',
                'Quantity is required.'
            )
            ->notEmptyString(
                'quantity',
                'Quantity cannot be empty.'
            )
            ->greaterThanOrEqual(
                'quantity',
                1,
                'Quantity must be at least 1.'
            );


        /*
         * =========================================
         * SUBTOTAL
         * =========================================
         *
         * subtotal =
         * product price x quantity
         *
         * Controller akan calculate semula.
         */
        $validator
            ->decimal(
                'subtotal',
                null,
                'Subtotal must be a valid decimal value.'
            )
            ->requirePresence(
                'subtotal',
                'create',
                'Subtotal is required.'
            )
            ->notEmptyString(
                'subtotal',
                'Subtotal cannot be empty.'
            )
            ->greaterThanOrEqual(
                'subtotal',
                0,
                'Subtotal cannot be negative.'
            );


        return $validator;
    }


    /**
     * Application integrity rules.
     *
     * @param \Cake\ORM\RulesChecker $rules Rules checker.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(
        RulesChecker $rules
    ): RulesChecker {

        /*
         * =========================================
         * CART MUST EXIST
         * =========================================
         */
        $rules->add(
            $rules->existsIn(
                ['cart_id'],
                'Carts',
                'The selected cart does not exist.'
            ),
            [
                'errorField' => 'cart_id',
            ]
        );


        /*
         * =========================================
         * PRODUCT MUST EXIST
         * =========================================
         */
        $rules->add(
            $rules->existsIn(
                ['product_id'],
                'Products',
                'The selected product does not exist.'
            ),
            [
                'errorField' => 'product_id',
            ]
        );


        /*
         * =========================================
         * PREVENT DUPLICATE PRODUCT
         * IN SAME CART
         * =========================================
         *
         * Example:
         *
         * cart_id = 1
         * product_id = 5
         *
         * hanya boleh ada satu row.
         *
         * Jika user Add to Cart lagi,
         * nanti controller tambah quantity.
         */
        $rules->add(
            $rules->isUnique(
                [
                    'cart_id',
                    'product_id',
                ],
                'This product already exists in the cart.'
            ),
            [
                'errorField' => 'product_id',
            ]
        );


        return $rules;
    }
}