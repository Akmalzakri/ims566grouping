<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Users Model
 *
 * Relationships:
 * - Users belongsTo Roles
 * - Users hasMany Orders
 * - Users hasMany AuditLogs
 * - Users hasOne Carts
 */
class UsersTable extends Table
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
        $this->setTable('users');
        $this->setPrimaryKey('user_id');
        $this->setDisplayField('fullname');


        /*
         * =========================================
         * RELATIONSHIP: USERS -> ROLES
         * =========================================
         *
         * users.role_id
         * ->
         * roles.role_id
         */
        $this->belongsTo('Roles', [
            'foreignKey' => 'role_id',
            'joinType' => 'INNER',
        ]);


        /*
         * =========================================
         * RELATIONSHIP: USERS -> ORDERS
         * =========================================
         *
         * users.user_id
         * ->
         * orders.user_id
         *
         * One user can have many orders.
         */
        $this->hasMany('Orders', [
            'foreignKey' => 'user_id',
        ]);


        /*
         * =========================================
         * RELATIONSHIP: USERS -> AUDIT LOGS
         * =========================================
         *
         * users.user_id
         * ->
         * audit_logs.user_id
         *
         * One user can have many audit logs.
         */
        $this->hasMany('AuditLogs', [
            'foreignKey' => 'user_id',
        ]);


        /*
         * =========================================
         * RELATIONSHIP: USER -> CART
         * =========================================
         *
         * users.user_id
         * ->
         * cart.user_id
         *
         * One user = one cart.
         *
         * IMPORTANT:
         * Association alias is "Carts".
         *
         * Actual database table is still:
         * cart
         *
         * CartsTable.php handles this using:
         *
         * $this->setTable('cart');
         */
        $this->hasOne('Carts', [
            'foreignKey' => 'user_id',

            /*
             * If user is deleted,
             * their cart can also be deleted.
             */
            'dependent' => true,

            /*
             * Run ORM callbacks during
             * associated deletion.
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
         * FULL NAME
         * =========================================
         */
        $validator
            ->scalar('fullname')
            ->maxLength(
                'fullname',
                100,
                'Full name cannot exceed 100 characters.'
            )
            ->requirePresence(
                'fullname',
                'create',
                'Full name is required.'
            )
            ->notEmptyString(
                'fullname',
                'Please enter your full name.'
            );


        /*
         * =========================================
         * EMAIL
         * =========================================
         */
        $validator
            ->email(
                'email',
                false,
                'Please enter a valid email address.'
            )
            ->requirePresence(
                'email',
                'create',
                'Email address is required.'
            )
            ->notEmptyString(
                'email',
                'Please enter your email address.'
            )
            ->maxLength(
                'email',
                255,
                'Email address is too long.'
            );


        /*
         * =========================================
         * PASSWORD
         * =========================================
         */
        $validator
            ->scalar('password')
            ->minLength(
                'password',
                6,
                'Password must contain at least 6 characters.'
            )
            ->requirePresence(
                'password',
                'create',
                'Password is required.'
            )
            ->notEmptyString(
                'password',
                'Please enter a password.'
            );


        /*
         * =========================================
         * CONFIRM PASSWORD
         * =========================================
         *
         * This field does not need to exist
         * inside the users database table.
         *
         * It is used only during validation.
         */
        $validator
            ->scalar('confirm_password')
            ->requirePresence(
                'confirm_password',
                'create',
                'Please confirm your password.'
            )
            ->notEmptyString(
                'confirm_password',
                'Please confirm your password.'
            )
            ->sameAs(
                'confirm_password',
                'password',
                'Password and confirm password do not match.'
            );


        /*
         * =========================================
         * PHONE
         * =========================================
         */
        $validator
            ->scalar('phone')
            ->maxLength(
                'phone',
                20,
                'Phone number cannot exceed 20 characters.'
            )
            ->allowEmptyString('phone');


        /*
         * =========================================
         * ADDRESS
         * =========================================
         */
        $validator
            ->scalar('address')
            ->allowEmptyString('address');


        /*
         * =========================================
         * ROLE ID
         * =========================================
         */
        $validator
            ->integer(
                'role_id',
                'Role must be a valid number.'
            )
            ->allowEmptyString('role_id');


        return $validator;
    }


    /**
     * Application rules.
     *
     * @param \Cake\ORM\RulesChecker $rules Rules checker.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(
        RulesChecker $rules
    ): RulesChecker {

        /*
         * =========================================
         * UNIQUE EMAIL
         * =========================================
         *
         * Prevent duplicate user accounts.
         */
        $rules->add(
            $rules->isUnique(
                ['email'],
                'This email address is already registered.'
            ),
            [
                'errorField' => 'email',
            ]
        );


        /*
         * =========================================
         * ROLE MUST EXIST
         * =========================================
         */
        $rules->add(
            $rules->existsIn(
                ['role_id'],
                'Roles',
                'The selected role does not exist.'
            ),
            [
                'errorField' => 'role_id',
            ]
        );


        return $rules;
    }
}