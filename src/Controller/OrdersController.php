<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\NotFoundException;

/**
 * Orders Controller
 *
 * Customer only.
 *
 * Functions:
 * - My Orders
 * - View Order Details
 */
class OrdersController extends AppController
{
    /**
     * Orders table.
     *
     * @var \App\Model\Table\OrdersTable
     */
    protected $Orders;

    /**
     * Initialize controller.
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->Orders = $this->fetchTable(
            'Orders'
        );
    }

    /**
     * =========================================
     * MY ORDERS
     * =========================================
     *
     * Show only current user's orders.
     *
     * @return void
     */
    public function index()
    {
        /*
         * Current logged-in user.
         */
        $userId = $this->getCurrentUserId();

        /*
         * Find only this user's orders.
         */
        $query = $this->Orders
            ->find()
            ->where([
                'Orders.user_id' => $userId,
            ])
            ->orderBy([
                'Orders.order_date' => 'DESC',
            ]);

        /*
         * Pagination.
         */
        $orders = $this->paginate(
            $query,
            [
                'limit' => 10,
            ]
        );

        /*
         * Send to template.
         */
        $this->set(compact('orders'));
    }
        /**
     * =========================================
     * VIEW ORDER DETAILS
     * =========================================
     *
     * Customer can only view
     * his own order.
     *
     * @param string|null $id Order ID.
     * @return void
     */
    public function view($id = null)
    {
        /*
         * Current logged-in user.
         */
        $userId = $this->getCurrentUserId();

        /*
         * Validate ID.
         */
        if (
            $id === null ||
            !ctype_digit((string)$id)
        ) {
            throw new NotFoundException(
                'Invalid order.'
            );
        }

        /*
         * Get only current user's order.
         */
        $order = $this->Orders
            ->find()
           ->contain([
    'Users',
    'OrderItems' => [
        'Products' => [
            'Categories'
        ]
    ]
])
            ->where([
                'Orders.order_id' => (int)$id,
                'Orders.user_id' => $userId,
            ])
            ->first();

        /*
         * Order not found
         * or belongs to another user.
         */
        if ($order === null) {

            throw new NotFoundException(
                'Order not found.'
            );
        }

        /*
         * Send to template.
         */
        $this->set(compact('order'));
    }

        /**
     * =========================================
     * RECEIPT
     * =========================================
     *
     * Display printable receipt.
     *
     * Customer can only access
     * his own receipt.
     *
     * @param string|null $id Order ID.
     * @return void
     */
    public function receipt($id = null)
    {
        /*
         * Current logged-in user.
         */
        $userId = $this->getCurrentUserId();

        /*
         * Validate Order ID.
         */
        if (
            $id === null ||
            !ctype_digit((string)$id)
        ) {
            throw new NotFoundException(
                'Invalid order.'
            );
        }

        /*
         * Get current user's order
         * together with products.
         */
        $order = $this->Orders
            ->find()
           ->contain([
    'Users',
    'OrderItems' => [
        'Products' => [
            'Categories',
        ],
    ],
])
            ->where([
                'Orders.order_id' => (int)$id,
                'Orders.user_id' => $userId,
            ])
            ->first();

        /*
         * Order not found.
         */
        if ($order === null) {

            throw new NotFoundException(
                'Receipt not found.'
            );
        }

        /*
         * Send to receipt template.
         */
        $this->set(compact('order'));
    }
        /**
     * =========================================
     * GET CURRENT USER ID
     * =========================================
     *
     * Returns authenticated user's ID.
     *
     * @return int
     */
    private function getCurrentUserId(): int
    {
        /*
         * Get authenticated identity.
         */
        $identity = $this->request
            ->getAttribute('identity');

        /*
         * User not logged in.
         */
        if ($identity === null) {

            throw new NotFoundException(
                'Authenticated user not found.'
            );
        }

        /*
         * Get user ID.
         */
        $userId = (int)$identity->get(
            'user_id'
        );

        /*
         * Invalid user.
         */
        if ($userId < 1) {

            throw new NotFoundException(
                'Invalid authenticated user.'
            );
        }

        return $userId;
    }
}