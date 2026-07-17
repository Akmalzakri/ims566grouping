<?php
declare(strict_types=1);

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {

    /*
     * =========================================
     * DEFAULT ROUTE CLASS
     * =========================================
     */
    $routes->setRouteClass(DashedRoute::class);

    /*
     * =========================================
     * MAIN APPLICATION ROUTES
     * =========================================
     */
    $routes->scope('/', function (RouteBuilder $builder): void {

        /*
         * =========================================
         * LANDING PAGE
         * =========================================
         */
        $builder->connect(
            '/',
            [
                'controller' => 'Pages',
                'action' => 'index',
            ],
            [
                '_name' => 'landing',
            ]
        );

        /*
         * =========================================
         * HOME
         * =========================================
         */
        $builder->connect(
            '/home',
            [
                'controller' => 'Pages',
                'action' => 'home',
            ],
            [
                '_name' => 'home',
            ]
        );

        /*
         * =========================================
         * LOGIN
         * =========================================
         */
        $builder->connect(
            '/login',
            [
                'controller' => 'Users',
                'action' => 'login',
            ],
            [
                '_name' => 'login',
            ]
        );

        /*
         * =========================================
         * REGISTER
         * =========================================
         */
        $builder->connect(
            '/register',
            [
                'controller' => 'Users',
                'action' => 'register',
            ],
            [
                '_name' => 'register',
            ]
        );

        /*
         * =========================================
         * LOGOUT
         * =========================================
         */
        $builder->connect(
            '/logout',
            [
                'controller' => 'Users',
                'action' => 'logout',
            ],
            [
                '_name' => 'logout',
            ]
        );

        /*
         * =========================================
         * STORE
         * =========================================
         */
        $builder->connect(
            '/store',
            [
                'controller' => 'Products',
                'action' => 'index',
            ],
            [
                '_name' => 'store',
            ]
        );

        /*
         * =========================================
         * PRODUCT DETAILS
         * =========================================
         */
        $builder->connect(
            '/store/product/{id}',
            [
                'controller' => 'Products',
                'action' => 'view',
            ],
            [
                'pass' => ['id'],
                'id' => '\d+',
                '_name' => 'productView',
            ]
        );

        /*
         * =========================================
         * CART
         * =========================================
         */

        // Cart page
        $builder->connect(
            '/cart',
            [
                'controller' => 'Cart',
                'action' => 'index',
            ],
            [
                '_name' => 'cart',
            ]
        );

        // Add product
        $builder->connect(
            '/cart/add/{productId}',
            [
                'controller' => 'Cart',
                'action' => 'add',
            ],
            [
                'pass' => ['productId'],
                'productId' => '\d+',
                '_name' => 'cartAdd',
            ]
        );

        // Update quantity
        $builder->connect(
            '/cart/update/{cartItemId}',
            [
                'controller' => 'Cart',
                'action' => 'update',
            ],
            [
                'pass' => ['cartItemId'],
                'cartItemId' => '\d+',
                '_name' => 'cartUpdate',
            ]
        );

        // Remove item
        $builder->connect(
            '/cart/remove/{cartItemId}',
            [
                'controller' => 'Cart',
                'action' => 'remove',
            ],
            [
                'pass' => ['cartItemId'],
                'cartItemId' => '\d+',
                '_name' => 'cartRemove',
            ]
        );

        // Clear cart
        $builder->connect(
            '/cart/clear',
            [
                'controller' => 'Cart',
                'action' => 'clear',
            ],
            [
                '_name' => 'cartClear',
            ]
        );

        // Proceed to checkout
        $builder->connect(
            '/cart/checkout',
            [
                'controller' => 'Cart',
                'action' => 'checkout',
            ],
            [
                '_name' => 'cartCheckout',
            ]
        );

/*
 * =========================================
 * CHECKOUT
 * =========================================
 */

// Checkout page
$builder->connect(
    '/checkout',
    [
        'controller' => 'Checkout',
        'action' => 'index',
    ],
    [
        '_name' => 'checkout',
    ]
);

// Place Order
$builder->connect(
    '/checkout/place-order',
    [
        'controller' => 'Checkout',
        'action' => 'placeOrder',
    ],
    [
        '_name' => 'placeOrder',
    ]
);

/*
 * =========================================
 * ORDERS
 * =========================================
 */

// My Orders
$builder->connect(
    '/orders',
    [
        'controller' => 'Orders',
        'action' => 'index',
    ],
    [
        '_name' => 'orders',
    ]
);

// View Order Details
$builder->connect(
    '/orders/view/{id}',
    [
        'controller' => 'Orders',
        'action' => 'view',
    ],
    [
        'pass' => ['id'],
        'id' => '\d+',
        '_name' => 'orderView',
    ]
);

// Printable Receipt
$builder->connect(
    '/orders/receipt/{id}',
    [
        'controller' => 'Orders',
        'action' => 'receipt',
    ],
    [
        'pass' => ['id'],
        'id' => '\d+',
        '_name' => 'orderReceipt',
    ]
);

        /*
         * =========================================
         * CATEGORIES
         * =========================================
         */
        $builder->connect(
            '/categories',
            [
                'controller' => 'Categories',
                'action' => 'index',
            ],
            [
                '_name' => 'categories',
            ]
        );

        /*
         * =========================================
         * FALLBACK
         * =========================================
         */
        $builder->fallbacks(DashedRoute::class);
    });
};