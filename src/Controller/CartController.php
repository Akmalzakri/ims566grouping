<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\NotFoundException;

/**
 * Cart Controller
 *
 * Database tables:
 * - cart
 * - cart_items
 *
 * Main rules:
 * - Cart belongs to logged-in user
 * - One user has one cart
 * - Same product increases quantity
 * - User can update/remove only own cart items
 */
class CartController extends AppController
{
    /**
     * Cart table.
     *
     * @var \App\Model\Table\CartsTable
     */
    protected $Carts;

    /**
     * Cart items table.
     *
     * @var \App\Model\Table\CartItemsTable
     */
    protected $CartItems;

    /**
     * Products table.
     *
     * @var \App\Model\Table\ProductsTable
     */
    protected $Products;


    /**
     * Initialize controller.
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        /*
         * Load tables explicitly because
         * controller name is CartController
         * while model alias is Carts.
         */
        $this->Carts = $this->fetchTable('Carts');

        $this->CartItems = $this->fetchTable(
            'CartItems'
        );

        $this->Products = $this->fetchTable(
            'Products'
        );
    }


    /**
     * Display current logged-in user's cart.
     *
     * @return \Cake\Http\Response|null|void
     */
    public function index()
    {
        /*
         * =========================================
         * CURRENT LOGGED-IN USER
         * =========================================
         */
        $userId = $this->getCurrentUserId();


        /*
         * =========================================
         * FIND ONLY THIS USER'S CART
         * =========================================
         */
        $cart = $this->Carts
            ->find()
            ->contain([
                'CartItems' => [
                    'Products' => [
                        'Categories',
                    ],
                ],
            ])
            ->where([
                'Carts.user_id' => $userId,
            ])
            ->first();


        /*
         * No cart yet is normal.
         *
         * Cart will only be created when
         * user first adds a product.
         */
        $this->set(compact('cart'));
    }


    /**
     * Add product to current user's cart.
     *
     * @param string|null $productId Product ID.
     * @return \Cake\Http\Response
     */
    public function add($productId = null)
    {
        /*
         * Only POST requests allowed.
         */
        $this->request->allowMethod([
            'post',
        ]);


        /*
         * Current logged-in user.
         */
        $userId = $this->getCurrentUserId();


        /*
         * Validate product ID.
         */
        if (
            $productId === null ||
            !ctype_digit((string)$productId)
        ) {
            throw new NotFoundException(
                'Invalid product.'
            );
        }


        /*
         * =========================================
         * GET ACTIVE PRODUCT
         * =========================================
         *
         * Customer should not add inactive
         * product into cart.
         */
        $product = $this->Products
            ->find()
            ->where([
                'Products.product_id' =>
                    (int)$productId,

                'Products.status' =>
                    'active',
            ])
            ->first();


        if ($product === null) {
            throw new NotFoundException(
                'Product not found.'
            );
        }


        /*
         * Product must have stock.
         */
        if ((int)$product->stock < 1) {
            $this->Flash->error(
                __('This product is out of stock.')
            );

            return $this->redirect(
                $this->referer([
                    'controller' => 'Products',
                    'action' => 'index',
                ])
            );
        }


        /*
         * =========================================
         * GET REQUESTED QUANTITY
         * =========================================
         *
         * Product view page may submit quantity.
         *
         * Product index page may submit no
         * quantity, so default = 1.
         */
        $quantity = (int)$this->request
            ->getData('quantity', 1);


        if ($quantity < 1) {
            $quantity = 1;
        }


        /*
         * Cannot exceed available stock.
         */
        if ($quantity > (int)$product->stock) {
            $this->Flash->error(
                __(
                    'Requested quantity exceeds available stock.'
                )
            );

            return $this->redirect(
                $this->referer([
                    'controller' => 'Products',
                    'action' => 'index',
                ])
            );
        }


        /*
         * =========================================
         * FIND OR CREATE USER'S OWN CART
         * =========================================
         */
        $cart = $this->Carts
            ->find()
            ->where([
                'Carts.user_id' => $userId,
            ])
            ->first();


        /*
         * User has no cart yet.
         */
        if ($cart === null) {

            $cart = $this->Carts->newEntity([
                'user_id' => $userId,
            ]);


            if (!$this->Carts->save($cart)) {

                $this->Flash->error(
                    __(
                        'Unable to create your cart. Please try again.'
                    )
                );

                return $this->redirect(
                    $this->referer([
                        'controller' => 'Products',
                        'action' => 'index',
                    ])
                );
            }
        }


        /*
         * =========================================
         * CHECK EXISTING PRODUCT IN THIS CART
         * =========================================
         */
        $cartItem = $this->CartItems
            ->find()
            ->where([
                'CartItems.cart_id' =>
                    (int)$cart->cart_id,

                'CartItems.product_id' =>
                    (int)$product->product_id,
            ])
            ->first();


        /*
         * =========================================
         * PRODUCT ALREADY EXISTS
         * =========================================
         *
         * Increase quantity instead of
         * creating duplicate row.
         */
        if ($cartItem !== null) {

            $newQuantity =
                (int)$cartItem->quantity +
                $quantity;


            /*
             * Prevent quantity exceeding stock.
             */
            if (
                $newQuantity >
                (int)$product->stock
            ) {
                $this->Flash->error(
                    __(
                        'Total cart quantity exceeds available stock.'
                    )
                );

                return $this->redirect(
                    $this->referer([
                        'controller' => 'Products',
                        'action' => 'index',
                    ])
                );
            }


            /*
             * Update quantity.
             */
            $cartItem->quantity =
                $newQuantity;


            /*
             * Recalculate subtotal.
             */
            $cartItem->subtotal =
                (float)$product->price *
                $newQuantity;


            if ($this->CartItems->save($cartItem)) {

                $this->Flash->success(
                    __(
                        'Product quantity updated in your cart.'
                    )
                );

            } else {

                $this->Flash->error(
                    __(
                        'Unable to update cart item.'
                    )
                );
            }


            return $this->redirect(
                $this->referer([
                    'controller' => 'Products',
                    'action' => 'index',
                ])
            );
        }


        /*
         * =========================================
         * NEW CART ITEM
         * =========================================
         */
        $cartItem = $this->CartItems
            ->newEntity([
                'cart_id' =>
                    (int)$cart->cart_id,

                'product_id' =>
                    (int)$product->product_id,

                'quantity' =>
                    $quantity,

                'subtotal' =>
                    (float)$product->price *
                    $quantity,
            ]);


        /*
         * Save new cart item.
         */
        if ($this->CartItems->save($cartItem)) {

            $this->Flash->success(
                __('Product added to your cart.')
            );

        } else {

            $this->Flash->error(
                __('Unable to add product to cart.')
            );
        }


        /*
         * Return to previous page.
         */
        return $this->redirect(
            $this->referer([
                'controller' => 'Products',
                'action' => 'index',
            ])
        );
    }


    /**
     * Update quantity of one cart item.
     *
     * SECURITY:
     * Item must belong to current user's cart.
     *
     * @param string|null $cartItemId Cart item ID.
     * @return \Cake\Http\Response
     */
    public function update($cartItemId = null)
    {
        /*
         * Only POST or PATCH.
         */
        $this->request->allowMethod([
            'post',
            'patch',
        ]);


        /*
         * Current user.
         */
        $userId = $this->getCurrentUserId();


        /*
         * Validate ID.
         */
        if (
            $cartItemId === null ||
            !ctype_digit((string)$cartItemId)
        ) {
            throw new NotFoundException(
                'Invalid cart item.'
            );
        }


        /*
         * =========================================
         * GET ITEM OWNED BY CURRENT USER ONLY
         * =========================================
         */
        $cartItem = $this->findOwnedCartItem(
            (int)$cartItemId,
            $userId
        );


        /*
         * Get product.
         */
        $product = $this->Products->get(
            $cartItem->product_id
        );


        /*
         * Requested quantity.
         */
        $quantity = (int)$this->request
            ->getData('quantity', 1);


        /*
         * Quantity must be at least 1.
         */
        if ($quantity < 1) {
            $this->Flash->error(
                __('Quantity must be at least 1.')
            );

            return $this->redirect([
                'action' => 'index',
            ]);
        }


        /*
         * Quantity cannot exceed stock.
         */
        if ($quantity > (int)$product->stock) {
            $this->Flash->error(
                __(
                    'Quantity exceeds available stock.'
                )
            );

            return $this->redirect([
                'action' => 'index',
            ]);
        }


        /*
         * Update quantity.
         */
        $cartItem->quantity = $quantity;


        /*
         * Recalculate subtotal.
         */
        $cartItem->subtotal =
            (float)$product->price *
            $quantity;


        /*
         * Save.
         */
        if ($this->CartItems->save($cartItem)) {

            $this->Flash->success(
                __('Cart quantity updated.')
            );

        } else {

            $this->Flash->error(
                __('Unable to update cart quantity.')
            );
        }


        return $this->redirect([
            'action' => 'index',
        ]);
    }


    /**
     * Remove one item from current user's cart.
     *
     * SECURITY:
     * Item must belong to current user's cart.
     *
     * @param string|null $cartItemId Cart item ID.
     * @return \Cake\Http\Response
     */
    public function remove($cartItemId = null)
    {
        /*
         * Only POST or DELETE.
         */
        $this->request->allowMethod([
            'post',
            'delete',
        ]);


        /*
         * Current user.
         */
        $userId = $this->getCurrentUserId();


        /*
         * Validate ID.
         */
        if (
            $cartItemId === null ||
            !ctype_digit((string)$cartItemId)
        ) {
            throw new NotFoundException(
                'Invalid cart item.'
            );
        }


        /*
         * Get only owned item.
         */
        $cartItem = $this->findOwnedCartItem(
            (int)$cartItemId,
            $userId
        );


        /*
         * Delete item.
         */
        if ($this->CartItems->delete($cartItem)) {

            $this->Flash->success(
                __('Product removed from your cart.')
            );

        } else {

            $this->Flash->error(
                __('Unable to remove product from cart.')
            );
        }


        return $this->redirect([
            'action' => 'index',
        ]);
    }


    /**
     * Clear current logged-in user's cart items.
     *
     * Does not affect another user's cart.
     *
     * @return \Cake\Http\Response
     */
    public function clear()
    
    {
        
        /*
         * Only POST or DELETE.
         */
        $this->request->allowMethod([
            'post',
            'delete',
        ]);


        /*
         * Current user.
         */
        $userId = $this->getCurrentUserId();


        /*
         * Find only current user's cart.
         */
        $cart = $this->Carts
            ->find()
            ->where([
                'Carts.user_id' => $userId,
            ])
            ->first();


        /*
         * No cart means nothing to clear.
         */
        if ($cart === null) {

            $this->Flash->success(
                __('Your cart is already empty.')
            );

            return $this->redirect([
                'action' => 'index',
            ]);
        }


        /*
         * Delete items only from
         * current user's cart.
         */
        $this->CartItems->deleteAll([
            'CartItems.cart_id' =>
                (int)$cart->cart_id,
        ]);


        $this->Flash->success(
            __('Your cart has been cleared.')
        );


        return $this->redirect([
            'action' => 'index',
        ]);
    }

    /**
 * Proceed to checkout.
 *
 * Save selected cart items into session
 * before redirecting to Checkout page.
 *
 * @return \Cake\Http\Response
 */
public function checkout()
{
    /*
     * Only POST request.
     */
    $this->request->allowMethod([
        'post',
    ]);

    /*
     * Current logged-in user.
     */
    $userId = $this->getCurrentUserId();

    /*
     * Selected cart item IDs.
     */
    $selectedItems = $this->request->getData(
        'selected_items',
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
            'action' => 'index',
        ]);
    }

    /*
     * Validate ownership.
     */
    $validItems = [];

    foreach ($selectedItems as $cartItemId) {

        if (!ctype_digit((string)$cartItemId)) {
            continue;
        }

        try {

            $cartItem = $this->findOwnedCartItem(
                (int)$cartItemId,
                $userId
            );

            $validItems[] =
                (int)$cartItem->cart_item_id;

        } catch (\Exception $e) {
            /*
             * Ignore invalid item.
             */
        }
    }

    /*
     * No valid cart item.
     */
    if (empty($validItems)) {

        $this->Flash->error(
            __('Invalid cart selection.')
        );

        return $this->redirect([
            'action' => 'index',
        ]);
    }

    /*
     * Save selected items into session.
     */
    $this->request
        ->getSession()
        ->write(
            'Checkout.SelectedItems',
            $validItems
        );

    /*
     * Redirect to Checkout page.
     */
    return $this->redirect([
        'controller' => 'Checkout',
        'action' => 'index',
    ]);
}

    /**
     * Get authenticated user's user_id.
     *
     * IMPORTANT:
     * Never trust user_id from form or URL.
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
         * Authentication should already block
         * guest users, but keep safety check.
         */
        if ($identity === null) {
            throw new NotFoundException(
                'Authenticated user not found.'
            );
        }


        /*
         * Read user_id from authenticated account.
         */
        $userId = (int)$identity->get(
            'user_id'
        );


        /*
         * Invalid identity.
         */
        if ($userId < 1) {
            throw new NotFoundException(
                'Invalid authenticated user.'
            );
        }


        return $userId;
    }


    /**
     * Find a cart item that belongs specifically
     * to the current logged-in user.
     *
     * Prevents:
     * User 2 editing/deleting User 1 cart item.
     *
     * @param int $cartItemId Cart item ID.
     * @param int $userId Current user ID.
     * @return \App\Model\Entity\CartItem
     */
    private function findOwnedCartItem(
        int $cartItemId,
        int $userId
    ) {
        /*
         * Find item through Cart ownership.
         */
        $cartItem = $this->CartItems
            ->find()
            ->matching(
                'Carts',
                function ($query) use ($userId) {
                    return $query->where([
                        'Carts.user_id' =>
                            $userId,
                    ]);
                }
            )
            ->where([
                'CartItems.cart_item_id' =>
                    $cartItemId,
            ])
            ->first();


        /*
         * Item does not exist or belongs
         * to another user.
         */
        if ($cartItem === null) {
            throw new NotFoundException(
                'Cart item not found.'
            );
        }


        return $cartItem;
    }
}