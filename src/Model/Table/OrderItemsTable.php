<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * OrderItems Model
 *
 * Relationship:
 *
 * Orders
 *   └── OrderItems
 *         └── Products
 *
 * @property \App\Model\Table\OrdersTable&\Cake\ORM\Association\BelongsTo $Orders
 * @property \App\Model\Table\ProductsTable&\Cake\ORM\Association\BelongsTo $Products
 */
class OrderItemsTable extends Table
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
        $this->setTable('order_items');

        $this->setDisplayField(
            'order_item_id'
        );

        $this->setPrimaryKey(
            'order_item_id'
        );


        /*
         * =========================================
         * ORDER ITEM BELONGS TO ORDER
         * =========================================
         *
         * order_items.order_id
         *      ↓
         * orders.order_id
         */
        $this->belongsTo('Orders', [
            'foreignKey' => 'order_id',
            'joinType' => 'INNER',
        ]);


        /*
         * =========================================
         * ORDER ITEM BELONGS TO PRODUCT
         * =========================================
         *
         * order_items.product_id
         *      ↓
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
         * ORDER ID
         * =========================================
         */
        $validator
            ->integer('order_id')
            ->requirePresence(
                'order_id',
                'create'
            )
            ->notEmptyString(
                'order_id'
            );


        /*
         * =========================================
         * PRODUCT ID
         * =========================================
         */
        $validator
            ->integer('product_id')
            ->requirePresence(
                'product_id',
                'create'
            )
            ->notEmptyString(
                'product_id'
            );


        /*
         * =========================================
         * QUANTITY
         * =========================================
         */
        $validator
            ->integer('quantity')
            ->requirePresence(
                'quantity',
                'create'
            )
            ->notEmptyString(
                'quantity'
            )
            ->greaterThan(
                'quantity',
                0
            );


        /*
         * =========================================
         * PRICE
         * =========================================
         *
         * IMPORTANT:
         * Your database column is:
         *
         * price
         *
         * NOT:
         *
         * unit_price
         */
        $validator
            ->decimal('price')
            ->requirePresence(
                'price',
                'create'
            )
            ->notEmptyString(
                'price'
            )
            ->greaterThanOrEqual(
                'price',
                0
            );


        /*
         * =========================================
         * SUBTOTAL
         * =========================================
         */
        $validator
            ->decimal('subtotal')
            ->requirePresence(
                'subtotal',
                'create'
            )
            ->notEmptyString(
                'subtotal'
            )
            ->greaterThanOrEqual(
                'subtotal',
                0
            );

        return $validator;
    }


    /**
     * Application integrity rules.
     *
     * @param \Cake\ORM\RulesChecker $rules Rules.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(
        RulesChecker $rules
    ): RulesChecker {

        /*
         * order_id must exist
         * inside orders table.
         */
        $rules->add(
            $rules->existsIn(
                ['order_id'],
                'Orders'
            ),
            [
                'errorField' =>
                    'order_id'
            ]
        );


        /*
         * product_id must exist
         * inside products table.
         */
        $rules->add(
            $rules->existsIn(
                ['product_id'],
                'Products'
            ),
            [
                'errorField' =>
                    'product_id'
            ]
        );

        return $rules;
    }
}