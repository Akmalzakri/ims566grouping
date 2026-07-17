<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Carts Model
 *
 * Database table:
 * cart
 *
 * Relationships:
 * Cart belongsTo Users
 * Cart hasMany CartItems
 */
class CartsTable extends Table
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
         * IMPORTANT:
         *
         * Database table awak bernama:
         * cart
         *
         * BUKAN:
         * carts
         */
        $this->setTable('cart');

        /*
         * Primary key.
         */
        $this->setPrimaryKey('cart_id');

        /*
         * Display field.
         */
        $this->setDisplayField('cart_id');


        /*
         * =========================================
         * CART BELONGS TO USER
         * =========================================
         *
         * Setiap cart dimiliki oleh seorang user.
         */
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);


        /*
         * =========================================
         * CART HAS MANY CART ITEMS
         * =========================================
         *
         * Satu cart boleh mempunyai
         * banyak product items.
         */
        $this->hasMany('CartItems', [
            'foreignKey' => 'cart_id',

            /*
             * Jika cart dipadam,
             * cart_items berkaitan turut dipadam.
             */
            'dependent' => true,

            /*
             * Pastikan delete berkaitan
             * dijalankan melalui ORM.
             */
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
            ->integer(
                'user_id',
                'User ID must be a valid number.'
            )
            ->requirePresence(
                'user_id',
                'create',
                'User ID is required.'
            )
            ->notEmptyString(
                'user_id',
                'User ID cannot be empty.'
            );


        /*
         * =========================================
         * CREATED AT
         * =========================================
         */
        $validator
            ->dateTime('created_at')
            ->allowEmptyDateTime('created_at');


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
         * USER MUST EXIST
         * =========================================
         *
         * user_id dalam cart mesti wujud
         * dalam table users.
         */
        $rules->add(
            $rules->existsIn(
                ['user_id'],
                'Users',
                'The selected user does not exist.'
            ),
            [
                'errorField' => 'user_id',
            ]
        );


        /*
         * =========================================
         * ONE USER = ONE CART
         * =========================================
         *
         * Elakkan seorang user mempunyai
         * banyak cart.
         */
        $rules->add(
            $rules->isUnique(
                ['user_id'],
                'This user already has a cart.'
            ),
            [
                'errorField' => 'user_id',
            ]
        );


        return $rules;
    }
}