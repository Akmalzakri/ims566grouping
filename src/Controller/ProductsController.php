<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Datasource\Exception\RecordNotFoundException;

/**
 * Products Controller
 *
 * @property \App\Model\Table\ProductsTable $Products
 */
class ProductsController extends AppController
{
    /**
     * Index method
     *
     * Main Store Page
     *
     * Features:
     * - Product listing
     * - Search
     * - Category filter
     * - Search + category together
     * - Active products only
     * - Pagination
     *
     * @return \Cake\Http\Response|null|void
     */
    public function index()
    {
        /*
         * =========================================
         * GET SEARCH VALUE
         * =========================================
         */
        $search = trim(
            (string)$this->request->getQuery(
                'search',
                ''
            )
        );


        /*
         * =========================================
         * GET CATEGORY FILTER
         * =========================================
         */
        $categoryId = $this->request->getQuery(
            'category',
            ''
        );


        /*
         * =========================================
         * BASE PRODUCT QUERY
         * =========================================
         *
         * Include category information.
         *
         * Only active products are shown
         * in the customer Store.
         */
        $query = $this->Products
            ->find()
            ->contain([
                'Categories'
            ])
            ->where([
                'Products.status' => 'active'
            ]);


        /*
         * =========================================
         * SEARCH FILTER
         * =========================================
         *
         * Search:
         * - product name
         * - description
         * - category name
         */
        if ($search !== '') {

            $query->where([
                'OR' => [
                    'Products.product_name LIKE' =>
                        '%' . $search . '%',

                    'Products.description LIKE' =>
                        '%' . $search . '%',

                    'Categories.category_name LIKE' =>
                        '%' . $search . '%'
                ]
            ]);
        }


        /*
         * =========================================
         * CATEGORY FILTER
         * =========================================
         *
         * Example:
         * /store?category=1
         */
        if (
            $categoryId !== null &&
            $categoryId !== '' &&
            ctype_digit((string)$categoryId)
        ) {

            $categoryId = (int)$categoryId;

            $query->where([
                'Products.category_id' =>
                    $categoryId
            ]);

        } else {

            /*
             * Invalid or empty category.
             */
            $categoryId = '';
        }


        /*
         * =========================================
         * PRODUCT ORDER
         * =========================================
         */
        $query->orderBy([
            'Products.product_name' => 'ASC'
        ]);


        /*
         * =========================================
         * PAGINATION
         * =========================================
         */
        $products = $this->paginate(
            $query,
            [
                'limit' => 12
            ]
        );


        /*
         * =========================================
         * CATEGORY FILTER OPTIONS
         * =========================================
         */
        $categories = $this->Products
            ->Categories
            ->find(
                'list',
                keyField: 'category_id',
                valueField: 'category_name'
            )
            ->orderBy([
                'Categories.category_name' => 'ASC'
            ])
            ->all();


        /*
         * =========================================
         * SEND DATA TO TEMPLATE
         * =========================================
         */
        $this->set(compact(
            'products',
            'categories',
            'search',
            'categoryId'
        ));
    }


    /**
     * View method
     *
     * Display one active product.
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null|void
     */
    public function view($id = null)
    {
        /*
         * Validate product ID.
         */
        if (
            $id === null ||
            !ctype_digit((string)$id)
        ) {
            throw new RecordNotFoundException(
                'Product not found.'
            );
        }


        /*
         * Find active product.
         *
         * This prevents customers from opening
         * inactive products directly by URL.
         */
        $product = $this->Products
            ->find()
            ->contain([
                'Categories'
            ])
            ->where([
                'Products.product_id' => (int)$id,
                'Products.status' => 'active'
            ])
            ->firstOrFail();


        /*
         * Send product to template.
         */
        $this->set(compact(
            'product'
        ));
    }


    /**
     * Add method
     *
     * Create a new product.
     *
     * Later:
     * restrict to Admin only.
     *
     * @return \Cake\Http\Response|null|void
     */
    public function add()
    {
        /*
         * Create empty entity.
         */
        $product = $this->Products
            ->newEmptyEntity();


        /*
         * Process submitted form.
         */
        if ($this->request->is('post')) {

            /*
             * Get submitted data.
             */
            $data = $this->request->getData();


            /*
             * Default status.
             */
            if (
                !isset($data['status']) ||
                !in_array(
                    $data['status'],
                    [
                        'active',
                        'inactive'
                    ],
                    true
                )
            ) {
                $data['status'] = 'active';
            }


            /*
             * Patch entity.
             */
            $product = $this->Products
                ->patchEntity(
                    $product,
                    $data
                );


            /*
             * Save product.
             */
            if ($this->Products->save($product)) {

                $this->Flash->success(
                    __('The product has been saved.')
                );

                return $this->redirect([
                    'action' => 'index'
                ]);
            }


            /*
             * Save failed.
             */
            $this->Flash->error(
                __(
                    'The product could not be saved. Please, try again.'
                )
            );
        }


        /*
         * Category options.
         */
        $categories = $this->Products
            ->Categories
            ->find(
                'list',
                keyField: 'category_id',
                valueField: 'category_name'
            )
            ->orderBy([
                'Categories.category_name' => 'ASC'
            ])
            ->all();


        /*
         * Send data to template.
         */
        $this->set(compact(
            'product',
            'categories'
        ));
    }


    /**
     * Edit method
     *
     * Update existing product.
     *
     * Later:
     * restrict to Admin only.
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null|void
     */
    public function edit($id = null)
    {
        /*
         * Validate product ID.
         */
        if (
            $id === null ||
            !ctype_digit((string)$id)
        ) {
            throw new RecordNotFoundException(
                'Product not found.'
            );
        }


        /*
         * Get existing product.
         */
        $product = $this->Products->get(
            (int)$id,
            contain: []
        );


        /*
         * Process submitted form.
         */
        if (
            $this->request->is([
                'patch',
                'post',
                'put'
            ])
        ) {

            /*
             * Get submitted data.
             */
            $data = $this->request->getData();


            /*
             * Validate status value.
             */
            if (
                isset($data['status']) &&
                !in_array(
                    $data['status'],
                    [
                        'active',
                        'inactive'
                    ],
                    true
                )
            ) {
                unset($data['status']);
            }


            /*
             * Patch entity.
             */
            $product = $this->Products
                ->patchEntity(
                    $product,
                    $data
                );


            /*
             * Save updated product.
             */
            if ($this->Products->save($product)) {

                $this->Flash->success(
                    __('The product has been saved.')
                );

                return $this->redirect([
                    'action' => 'index'
                ]);
            }


            /*
             * Update failed.
             */
            $this->Flash->error(
                __(
                    'The product could not be saved. Please, try again.'
                )
            );
        }


        /*
         * Category options.
         */
        $categories = $this->Products
            ->Categories
            ->find(
                'list',
                keyField: 'category_id',
                valueField: 'category_name'
            )
            ->orderBy([
                'Categories.category_name' => 'ASC'
            ])
            ->all();


        /*
         * Send data to template.
         */
        $this->set(compact(
            'product',
            'categories'
        ));
    }


    /**
     * Delete method
     *
     * Delete a product.
     *
     * Later:
     * restrict to Admin only.
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null
     */
    public function delete($id = null)
    {
        /*
         * Only POST or DELETE.
         */
        $this->request->allowMethod([
            'post',
            'delete'
        ]);


        /*
         * Validate product ID.
         */
        if (
            $id === null ||
            !ctype_digit((string)$id)
        ) {
            throw new RecordNotFoundException(
                'Product not found.'
            );
        }


        /*
         * Get product.
         */
        $product = $this->Products->get(
            (int)$id
        );


        /*
         * Delete product.
         */
        if ($this->Products->delete($product)) {

            $this->Flash->success(
                __('The product has been deleted.')
            );

        } else {

            $this->Flash->error(
                __(
                    'The product could not be deleted. Please, try again.'
                )
            );
        }


        /*
         * Return to Store.
         */
        return $this->redirect([
            'action' => 'index'
        ]);
    }
}