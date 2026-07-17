<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\NotFoundException;

/**
 * Checkout Controller
 *
 * Responsible for:
 * - Display checkout page
 * - Place order
 */
class CheckoutController extends AppController
{
    /**
     * Orders table.
     *
     * @var \App\Model\Table\OrdersTable
     */
    protected $Orders;

    /**
     * OrderItems table.
     *
     * @var \App\Model\Table\OrderItemsTable
     */
    protected $OrderItems;

    /**
     * Products table.
     *
     * @var \App\Model\Table\ProductsTable
     */
    protected $Products;

    /**
     * Cart table.
     *
     * @var \App\Model\Table\CartsTable
     */
    protected $Carts;

    /**
     * CartItems table.
     *
     * @var \App\Model\Table\CartItemsTable
     */
    protected $CartItems;

    /**
     * Users table.
     *
     * @var \App\Model\Table\UsersTable
     */
    protected $Users;

    /**
     * Initialize controller.
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->Orders = $this->fetchTable('Orders');

        $this->OrderItems = $this->fetchTable(
            'OrderItems'
        );

        $this->Products = $this->fetchTable(
            'Products'
        );

        $this->Carts = $this->fetchTable(
            'Carts'
        );

        $this->CartItems = $this->fetchTable(
            'CartItems'
        );

        $this->Users = $this->fetchTable(
            'Users'
        );
    }
    /**
     * Display checkout page.
     *
     * Shows only the selected cart items.
     *
     * @return \Cake\Http\Response|null|void
     */
    public function index()
    {
        /*
         * Current logged-in user.
         */
        $userId = $this->getCurrentUserId();

        /*
         * Selected cart item IDs
         * stored in session.
         */
        $selectedItems = $this->request
            ->getSession()
            ->read(
                'Checkout.SelectedItems',
                []
            );

        /*
         * Nothing selected.
         */
        if (empty($selectedItems)) {

            $this->Flash->error(
                __('Please select at least one item.')
            );

            return $this->redirect([
                'controller' => 'Cart',
                'action' => 'index',
            ]);
        }

        /*
         * Find current user's cart.
         */
        $cart = $this->Carts
            ->find()
            ->where([
                'user_id' => $userId,
            ])
            ->first();

        if ($cart === null) {

            $this->Flash->error(
                __('Your cart is empty.')
            );

            return $this->redirect([
                'controller' => 'Cart',
                'action' => 'index',
            ]);
        }

        /*
         * Get selected cart items.
         */
        $cartItems = $this->CartItems
            ->find()
            ->contain([
    'Products' => [
        'Categories'
    ]
])
            ->where([
                'CartItems.cart_id' => $cart->cart_id,
                'CartItems.cart_item_id IN' => $selectedItems,
            ])
            ->all();

        /*
         * Calculate total.
         */
        $grandTotal = 0;

        foreach ($cartItems as $item) {

            $grandTotal +=
                (float)$item->subtotal;
        }

        /*
         * Get current user.
         */
        $user = $this->Users->get(
            $userId
        );

        /*
         * Payment methods.
         */
        $paymentMethods = [
            'Cash On Delivery' => 'Cash On Delivery',
            'Online Banking'   => 'Online Banking',
            'Debit Card'       => 'Debit Card',
        ];

        /*
         * Send data to view.
         */
        $this->set(compact(
            'user',
            'cartItems',
            'grandTotal',
            'paymentMethods'
        ));
    }
        /**
     * Place Order.
     *
     * Save selected cart items into orders.
     *
     * @return \Cake\Http\Response|null
     */
    public function placeOrder()
    {
        /*
         * Only POST request allowed.
         */
        $this->request->allowMethod([
            'post',
        ]);

        /*
         * Current logged-in user.
         */
        $userId = $this->getCurrentUserId();

        /*
         * Selected cart items from session.
         */
        $selectedItems = $this->request
            ->getSession()
            ->read(
                'Checkout.SelectedItems',
                []
            );

        /*
         * Nothing selected.
         */
        if (empty($selectedItems)) {

            $this->Flash->error(
                __('Please select at least one product.')
            );

            return $this->redirect([
                'controller' => 'Cart',
                'action' => 'index',
            ]);
        }

        /*
         * Find current user's cart.
         */
        $cart = $this->Carts
            ->find()
            ->where([
                'user_id' => $userId,
            ])
            ->first();

        if ($cart === null) {

            $this->Flash->error(
                __('Your cart is empty.')
            );

            return $this->redirect([
                'controller' => 'Cart',
                'action' => 'index',
            ]);
        }

        /*
         * Get selected cart items.
         */
        $cartItems = $this->CartItems
            ->find()
           ->contain([
    'Products' => [
        'Categories'
    ]
])
            ->where([
                'CartItems.cart_id' => $cart->cart_id,
                'CartItems.cart_item_id IN' => $selectedItems,
            ])
            ->all();

        if ($cartItems->isEmpty()) {

            $this->Flash->error(
                __('Selected products not found.')
            );

            return $this->redirect([
                'controller' => 'Cart',
                'action' => 'index',
            ]);
        }

        /*
         * Calculate order total.
         */
        $grandTotal = 0;

        foreach ($cartItems as $item) {

            $grandTotal +=
                (float)$item->subtotal;
        }

        /*
         * Create Order.
         */
        $order = $this->Orders->newEmptyEntity();

        $order->user_id = $userId;
        $order->total_price = $grandTotal;
        $order->status = 'Completed';
        $order->payment_method = (string)$this->request->getData(
            'payment_method'
        );

        /*
         * Start database transaction.
         */
        $connection = $this->Orders->getConnection();

        $connection->begin();

        /*
         * Save Order.
         */
        if (!$this->Orders->save($order)) {

            $connection->rollback();

            $this->Flash->error(
                __('Unable to create order.')
            );

            return $this->redirect([
                'action' => 'index',
            ]);
        }
                /*
         * =========================================
         * SAVE ORDER ITEMS
         * =========================================
         */
        foreach ($cartItems as $item) {

            /*
             * Get latest product.
             */
            $product = $this->Products->get(
                $item->product_id
            );

            /*
             * Check stock again.
             */
            if (
                (int)$product->stock <
                (int)$item->quantity
            ) {

                $connection->rollback();

                $this->Flash->error(
                    __(
                        $product->product_name .
                        ' does not have enough stock.'
                    )
                );

                return $this->redirect([
                    'controller' => 'Cart',
                    'action' => 'index',
                ]);
            }

            /*
             * Create Order Item.
             */
            $orderItem = $this->OrderItems
                ->newEmptyEntity();

            $orderItem->order_id =
                $order->order_id;

            $orderItem->product_id =
                $item->product_id;

            $orderItem->quantity =
                $item->quantity;

            $orderItem->price =
                $product->price;

            $orderItem->subtotal =
                $item->subtotal;

            /*
             * Save Order Item.
             */
            if (
                !$this->OrderItems->save(
                    $orderItem
                )
            ) {

                $connection->rollback();

                $this->Flash->error(
                    __('Unable to save order item.')
                );

                return $this->redirect([
                    'action' => 'index',
                ]);
            }

            /*
             * Reduce product stock.
             */
            $product->stock =
                (int)$product->stock -
                (int)$item->quantity;

            if (
                !$this->Products->save(
                    $product
                )
            ) {

                $connection->rollback();

                $this->Flash->error(
                    __('Unable to update stock.')
                );

                return $this->redirect([
                    'action' => 'index',
                ]);
            }

            /*
             * Delete purchased cart item.
             */
            if (
                !$this->CartItems->delete(
                    $item
                )
            ) {

                $connection->rollback();

                $this->Flash->error(
                    __('Unable to update cart.')
                );

                return $this->redirect([
                    'action' => 'index',
                ]);
            }
        }
                /*
         * =========================================
         * COMMIT TRANSACTION
         * =========================================
         */
        $connection->commit();

        /*
         * Clear checkout session.
         */
        $this->request
            ->getSession()
            ->delete(
                'Checkout.SelectedItems'
            );

        /*
         * Success message.
         */
        $this->Flash->success(
            __('Your order has been placed successfully.')
        );

        /*
         * Redirect to My Orders.
         */
        return $this->redirect([
            'controller' => 'Orders',
            'action' => 'index',
        ]);
    }

    /**
     * Get current logged-in user ID.
     *
     * @return int
     */
    private function getCurrentUserId(): int
    {
        $identity = $this->request
            ->getAttribute('identity');

        if ($identity === null) {
            throw new NotFoundException(
                'User not authenticated.'
            );
        }

        $userId = (int)$identity->get(
            'user_id'
        );

        if ($userId < 1) {
            throw new NotFoundException(
                'Invalid user.'
            );
        }

        return $userId;
    }
}