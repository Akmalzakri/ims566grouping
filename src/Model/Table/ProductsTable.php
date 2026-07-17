<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Products Model
 *
 * Relationships:
 * - Products belongsTo Categories
 * - Products hasMany OrderItems
 * - Products hasMany CartItems
 */
class ProductsTable extends Table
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
        $this->setTable('products');
        $this->setDisplayField('product_name');
        $this->setPrimaryKey('product_id');


        /*
         * =========================================
         * RELATIONSHIP: PRODUCTS -> CATEGORIES
         * =========================================
         *
         * products.category_id
         * ->
         * categories.category_id
         */
        $this->belongsTo('Categories', [
            'foreignKey' => 'category_id',
            'joinType' => 'INNER',
        ]);


        /*
         * =========================================
         * RELATIONSHIP: PRODUCTS -> ORDER ITEMS
         * =========================================
         *
         * products.product_id
         * ->
         * order_items.product_id
         *
         * One product can appear in
         * many order items.
         */
        $this->hasMany('OrderItems', [
            'foreignKey' => 'product_id',
        ]);


        /*
         * =========================================
         * RELATIONSHIP: PRODUCTS -> CART ITEMS
         * =========================================
         *
         * products.product_id
         * ->
         * cart_items.product_id
         *
         * One product can appear in
         * many users' carts.
         */
        $this->hasMany('CartItems', [
            'foreignKey' => 'product_id',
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
         * CATEGORY ID
         * =========================================
         */
        $validator
            ->integer(
                'category_id',
                'Category ID must be a valid number.'
            )
            ->notEmptyString(
                'category_id',
                'Please select a category.'
            );


        /*
         * =========================================
         * PRODUCT NAME
         * =========================================
         */
        $validator
            ->scalar('product_name')
            ->maxLength(
                'product_name',
                150,
                'Product name cannot exceed 150 characters.'
            )
            ->requirePresence(
                'product_name',
                'create',
                'Product name is required.'
            )
            ->notEmptyString(
                'product_name',
                'Please enter the product name.'
            );


        /*
         * =========================================
         * DESCRIPTION
         * =========================================
         */
        $validator
            ->scalar('description')
            ->allowEmptyString('description');


        /*
         * =========================================
         * PRICE
         * =========================================
         */
        $validator
            ->decimal(
                'price',
                null,
                'Price must be a valid decimal value.'
            )
            ->requirePresence(
                'price',
                'create',
                'Price is required.'
            )
            ->notEmptyString(
                'price',
                'Please enter the product price.'
            )
            ->greaterThanOrEqual(
                'price',
                0,
                'Price cannot be negative.'
            );


        /*
         * =========================================
         * STOCK
         * =========================================
         */
        $validator
            ->integer(
                'stock',
                'Stock must be a valid number.'
            )
            ->allowEmptyString('stock')
            ->greaterThanOrEqual(
                'stock',
                0,
                'Stock cannot be negative.'
            );


        /*
         * =========================================
         * IMAGE
         * =========================================
         *
         * Current database field stores
         * image filename/path.
         */
        $validator
            ->scalar('image')
            ->maxLength(
                'image',
                255,
                'Image filename is too long.'
            )
            ->allowEmptyString('image');


        /*
         * =========================================
         * STATUS
         * =========================================
         */
        $validator
            ->scalar('status')
            ->allowEmptyString('status');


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
         * CATEGORY MUST EXIST
         * =========================================
         *
         * products.category_id must exist
         * inside categories table.
         */
        $rules->add(
            $rules->existsIn(
                ['category_id'],
                'Categories',
                'The selected category does not exist.'
            ),
            [
                'errorField' => 'category_id',
            ]
        );


        return $rules;
    }
}