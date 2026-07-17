<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Orders Model
 *
 * Relationship:
 *
 * Users
 *   └── Orders
 *         └── OrderItems
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\OrderItemsTable&\Cake\ORM\Association\HasMany $OrderItems
 */
class OrdersTable extends Table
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
        $this->setTable('orders');

        $this->setDisplayField('order_id');

        $this->setPrimaryKey('order_id');


        /*
         * =========================================
         * ORDER BELONGS TO USER
         * =========================================
         *
         * orders.user_id
         *      ↓
         * users.user_id
         */
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);


        /*
         * =========================================
         * ORDER HAS MANY ORDER ITEMS
         * =========================================
         *
         * orders.order_id
         *      ↓
         * order_items.order_id
         */
        $this->hasMany('OrderItems', [
            'foreignKey' => 'order_id',

            /*
             * If Order entity is deleted through
             * CakePHP ORM, related OrderItems
             * are also handled as dependent data.
             */
            'dependent' => true,

            'cascadeCallbacks' => true,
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
         * USER ID
         * =========================================
         */
        $validator
            ->integer('user_id')
            ->requirePresence(
                'user_id',
                'create'
            )
            ->notEmptyString(
                'user_id'
            );


        /*
         * =========================================
         * ORDER DATE
         * =========================================
         */
        $validator
            ->dateTime('order_date')
            ->allowEmptyDateTime(
                'order_date'
            );


        /*
         * =========================================
         * TOTAL PRICE
         * =========================================
         */
        $validator
            ->decimal('total_price')
            ->requirePresence(
                'total_price',
                'create'
            )
            ->notEmptyString(
                'total_price'
            )
            ->greaterThanOrEqual(
                'total_price',
                0
            );


        /*
         * =========================================
         * PAYMENT METHOD
         * =========================================
         */
        $validator
            ->scalar('payment_method')
            ->maxLength(
                'payment_method',
                50
            )
            ->allowEmptyString(
                'payment_method'
            );


        /*
         * =========================================
         * STATUS
         * =========================================
         */
        $validator
            ->scalar('status')
            ->maxLength(
                'status',
                50
            )
            ->allowEmptyString(
                'status'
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
         * user_id inside orders
         * must exist inside users table.
         */
        $rules->add(
            $rules->existsIn(
                ['user_id'],
                'Users'
            ),
            [
                'errorField' => 'user_id'
            ]
        );

        return $rules;
    }
}