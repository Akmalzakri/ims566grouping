<?php
/**
 * ModStop Dynamic Navbar
 *
 * File:
 * templates/element/navbar.php
 */

use Cake\ORM\TableRegistry;


/*
 * =========================================
 * CURRENT PAGE
 * =========================================
 */
$currentController = (string)$this->request
    ->getParam('controller');

$currentAction = (string)$this->request
    ->getParam('action');


/*
 * =========================================
 * AUTHENTICATION
 * =========================================
 */
$identity = $this->request
    ->getAttribute('identity');

$isLoggedIn =
    $identity !== null;


/*
 * =========================================
 * CURRENT USER INFORMATION
 * =========================================
 */
$fullname = 'User';
$userId = null;
$roleId = null;

if (
    $isLoggedIn &&
    method_exists($identity, 'get')
) {
    $fullname = (string)(
        $identity->get('fullname')
        ?? 'User'
    );

    $userId = $identity->get('user_id');

    $roleId = $identity->get('role_id');
}


/*
 * =========================================
 * HOME DESTINATION
 * =========================================
 *
 * Admin:
 * -> Admin Dashboard
 *
 * Customer:
 * -> Home
 *
 * Guest:
 * -> Landing Page
 */
if (
    $isLoggedIn &&
    (int)$roleId === 1
) {
    $homeUrl = [
        'controller' => 'Admin',
        'action' => 'dashboard',
    ];

} elseif ($isLoggedIn) {

    $homeUrl = [
        'controller' => 'Pages',
        'action' => 'home',
    ];

} else {

    $homeUrl = [
        'controller' => 'Pages',
        'action' => 'index',
    ];
}


/*
 * =========================================
 * ACTIVE PAGE CHECKS
 * =========================================
 */
$isHomeActive =
    (
        $currentController === 'Pages' &&
        in_array(
            $currentAction,
            [
                'index',
                'home',
            ],
            true
        )
    ) ||
    (
        $currentController === 'Admin' &&
        $currentAction === 'dashboard'
    );


$isStoreActive =
    $currentController === 'Products';


$isCartActive =
    $currentController === 'Cart';


$isOrdersActive =
    $currentController === 'Orders';


$isLoginActive =
    $currentController === 'Users' &&
    $currentAction === 'login';


$isRegisterActive =
    $currentController === 'Users' &&
    $currentAction === 'register';


/*
 * =========================================
 * DATABASE CART COUNT
 * =========================================
 *
 * IMPORTANT:
 *
 * No longer reads:
 *
 * Session->read('Cart')
 *
 * Instead:
 *
 * Logged-in user_id
 *      ↓
 * carts.user_id
 *      ↓
 * cart_items.cart_id
 *      ↓
 * SUM(cart_items.quantity)
 *
 * Therefore:
 *
 * User 1 sees User 1 cart count only.
 * User 2 sees User 2 cart count only.
 */
$cartCount = 0;


/*
 * Only customer accounts need
 * shopping cart information.
 */
if (
    $isLoggedIn &&
    $userId !== null &&
    (int)$roleId === 2
) {
    try {

        /*
         * =========================================
         * GET TABLE LOCATOR
         * =========================================
         */
        $tableLocator =
            TableRegistry::getTableLocator();


        /*
         * =========================================
         * GET CARTS TABLE
         * =========================================
         */
        $cartsTable =
            $tableLocator->get('Carts');


        /*
         * =========================================
         * FIND CURRENT USER CART
         * =========================================
         *
         * Critical condition:
         *
         * Carts.user_id = logged-in user_id
         */
        $currentUserCart =
            $cartsTable
                ->find()
                ->select([
                    'cart_id',
                ])
                ->where([
                    'Carts.user_id' =>
                        (int)$userId,
                ])
                ->orderBy([
                    'Carts.cart_id' => 'DESC',
                ])
                ->first();


        /*
         * =========================================
         * CART FOUND
         * =========================================
         */
        if ($currentUserCart !== null) {

            /*
             * Get CartItems table.
             */
            $cartItemsTable =
                $tableLocator->get(
                    'CartItems'
                );


            /*
             * =====================================
             * SUM QUANTITY
             * =====================================
             *
             * Example:
             *
             * Product A quantity = 2
             * Product B quantity = 3
             *
             * Badge:
             *
             * 5
             */
            $quantityExpression =
                $cartItemsTable
                    ->find()
                    ->func()
                    ->sum(
                        'CartItems.quantity'
                    );


            $countResult =
                $cartItemsTable
                    ->find()
                    ->select([
                        'total_quantity' =>
                            $quantityExpression,
                    ])
                    ->where([
                        'CartItems.cart_id' =>
                            (int)$currentUserCart
                                ->cart_id,
                    ])
                    ->disableHydration()
                    ->first();


            /*
             * Read total safely.
             */
            if (
                is_array($countResult) &&
                isset(
                    $countResult[
                        'total_quantity'
                    ]
                )
            ) {
                $cartCount = (int)(
                    $countResult[
                        'total_quantity'
                    ] ?? 0
                );
            }
        }

    } catch (\Throwable $exception) {

        /*
         * Navbar should never crash
         * the whole website.
         *
         * If database cart query fails,
         * simply display zero count.
         */
        $cartCount = 0;
    }
}
?>


<nav
    class="
        navbar
        navbar-expand-lg
        navbar-dark
        bg-dark
        shadow-sm
        sticky-top
    "
>

   <div class="container-fluid px-lg-5">


        <!-- =========================================
             BRAND
        ========================================== -->
        <?= $this->Html->link(
            '<i class="bi bi-car-front-fill me-2"></i> ModStop',
            $homeUrl,
            [
                'class' =>
                    'navbar-brand fw-bold',

                'escape' =>
                    false,
            ]
        ) ?>


       <!-- =========================================
     MOBILE ACTIONS
========================================== -->

<div class="d-flex align-items-center d-lg-none">

    <?php if (
        $isLoggedIn &&
        (int)$roleId === 2
    ) : ?>

        <?= $this->Html->link(

            '<span class="position-relative">

                <i class="bi bi-cart3 fs-4"></i>' .

                (
                    $cartCount > 0

                    ? '<span
                            class="
                                position-absolute
                                top-0
                                start-100
                                translate-middle
                                badge
                                rounded-pill
                                bg-warning
                                text-dark
                            "
                        >' .

                            h((string)$cartCount) .

                        '</span>'

                    : ''
                ) .

            '</span>',

            [
                'controller' => 'Cart',
                'action' => 'index',
            ],
            [
'class' => 'mobile-cart me-2',
                'escape' => false,
                'title' => 'Shopping Cart',
            ]
        ) ?>

    <?php endif; ?>

    <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#modstopNavbar"
        aria-controls="modstopNavbar"
        aria-expanded="false"
        aria-label="Toggle navigation"
    >

        <span class="navbar-toggler-icon"></span>

    </button>

</div>

        <!-- =========================================
             NAVBAR CONTENT
        ========================================== -->
        <div
            class="collapse navbar-collapse"
            id="modstopNavbar"
        >


            <!-- =====================================
                 LEFT NAVIGATION
            ====================================== -->
            <ul
                class="
                    navbar-nav
                    me-auto
                    mb-2
                    mb-lg-0
                "
            >


                <!-- HOME -->
                <li class="nav-item">

                    <?= $this->Html->link(
                        '<i class="bi bi-house-door me-1"></i> Home',
                        $homeUrl,
                        [
                            'class' =>
                                'nav-link' .
                                (
                                    $isHomeActive
                                        ? ' active'
                                        : ''
                                ),

                            'escape' =>
                                false,
                        ]
                    ) ?>

                </li>


                <!-- =================================
                     STORE
                ================================== -->
                <?php if (
                    !$isLoggedIn ||
                    (int)$roleId === 2
                ) : ?>

                    <li class="nav-item">

                        <?= $this->Html->link(
                            '<i class="bi bi-shop me-1"></i> Store',
                            [
                                'controller' =>
                                    'Products',

                                'action' =>
                                    'index',
                            ],
                            [
                                'class' =>
                                    'nav-link' .
                                    (
                                        $isStoreActive
                                            ? ' active'
                                            : ''
                                    ),

                                'escape' =>
                                    false,
                            ]
                        ) ?>

                    </li>

                <?php endif; ?>


                <!-- =================================
                     MY ORDERS
                ================================== -->
                <?php if (
                    $isLoggedIn &&
                    (int)$roleId === 2
                ) : ?>

                    <li class="nav-item">

                        <?= $this->Html->link(
                            '<i class="bi bi-bag-check me-1"></i> My Orders',
                            [
                                'controller' =>
                                    'Orders',

                                'action' =>
                                    'index',
                            ],
                            [
                                'class' =>
                                    'nav-link' .
                                    (
                                        $isOrdersActive
                                            ? ' active'
                                            : ''
                                    ),

                                'escape' =>
                                    false,
                            ]
                        ) ?>

                    </li>

                <?php endif; ?>

            </ul>


            <!-- =====================================
                 PRODUCT SEARCH
            ====================================== -->
           <?php if (
    $isLoggedIn &&
    (int)$roleId === 2
) : ?>

    <form
    class="
        d-flex
        flex-grow-1
        w-100
        w-lg-auto
        mx-lg-4
        mt-3
        mt-lg-0
        mb-3
        mb-lg-0
    "
        method="get"
        action="<?= h(
            $this->Url->build([
                'controller' => 'Products',
                'action' => 'index',
            ])
        ) ?>"
        role="search"
    >

        <div
   <div
    class="input-group w-100"
    style="max-width:420px;"
>

            <input
                class="form-control shadow-none"
                type="search"
                name="search"
                placeholder="Search products..."
                value="<?= h(
                    $this->request->getQuery(
                        'search',
                        ''
                    )
                ) ?>"
            >

            <button
                class="btn btn-warning flex-shrink-0"
                type="submit"
            >

                <i class="bi bi-search"></i>

            </button>

        </div>

    </form>

<?php endif; ?>


            <!-- =====================================
                 RIGHT NAVIGATION
            ====================================== -->
            <ul
                class="
                    navbar-nav
                    align-items-lg-center
                "
            >


                <!-- =================================
                     CART
                ================================== -->
                <?php if (
                    $isLoggedIn &&
                    (int)$roleId === 2
                ) : ?>

                    <li class="nav-item me-lg-2 d-none d-lg-block">

                        <?= $this->Html->link(
                            '<span class="position-relative">' .

                                '<i class="bi bi-cart3 fs-5"></i>' .

                                (
                                    $cartCount > 0

                                    ? '<span
                                            class="
                                                position-absolute
                                                top-0
                                                start-100
                                                translate-middle
                                                badge
                                                rounded-pill
                                                bg-warning
                                                text-dark
                                            "
                                        >' .

                                            h(
                                                (string)$cartCount
                                            ) .

                                        '</span>'

                                    : ''
                                ) .

                            '</span>' .

                            '<span class="ms-2 d-lg-none">' .
                                'Cart' .
                            '</span>',

                            [
                                'controller' =>
                                    'Cart',

                                'action' =>
                                    'index',
                            ],

                            [
                                'class' =>
                                    'nav-link px-lg-3' .
                                    (
                                        $isCartActive
                                            ? ' active'
                                            : ''
                                    ),

                                'escape' =>
                                    false,

                                'title' =>
                                    'Shopping Cart',

                                'aria-label' =>
                                    'Shopping Cart',
                            ]
                        ) ?>

                    </li>

                <?php endif; ?>


                <!-- =================================
                     GUEST MENU
                ================================== -->
                <?php if (!$isLoggedIn) : ?>


                    <!-- LOGIN -->
                    <li class="nav-item">

                        <?= $this->Html->link(
                            '<i class="bi bi-box-arrow-in-right me-1"></i> Login',
                            [
                                'controller' =>
                                    'Users',

                                'action' =>
                                    'login',
                            ],
                            [
                                'class' =>
                                    'nav-link' .
                                    (
                                        $isLoginActive
                                            ? ' active'
                                            : ''
                                    ),

                                'escape' =>
                                    false,
                            ]
                        ) ?>

                    </li>


                    <!-- REGISTER -->
                    <li class="nav-item ms-lg-2">

                        <?= $this->Html->link(
                            '<i class="bi bi-person-plus me-1"></i> Register',
                            [
                                'controller' =>
                                    'Users',

                                'action' =>
                                    'register',
                            ],
                            [
                                'class' =>
    'btn btn-warning rounded-pill px-4'
    .
                                    (
                                        $isRegisterActive
                                            ? ' active'
                                            : ''
                                    ),

                                'escape' =>
                                    false,
                            ]
                        ) ?>

                    </li>


                <?php else : ?>


                    <!-- =================================
                         LOGGED-IN ACCOUNT DROPDOWN
                    ================================== -->
                   <li class="nav-item dropdown mt-2 mt-lg-0">

                        <a
                            class="
                                nav-link
                                dropdown-toggle
                            "
                            href="#"
                            id="accountDropdown"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >

                            <i
                                class="
                                    bi
                                    bi-person-circle
                                    me-1
                                "
                            ></i>

                            <?= h($fullname) ?>

                        </a>


                        <ul
                            class="
                                dropdown-menu
                                dropdown-menu-end
                                shadow
                            "
                            aria-labelledby="accountDropdown"
                        >


                            <!-- ACCOUNT HEADER -->
                            <li>

                                <div class="dropdown-header">

                                    Signed in as

                                    <br>

                                    <strong>

                                        <?= h($fullname) ?>

                                    </strong>

                                </div>

                            </li>


                            <li>
                                <hr class="dropdown-divider">
                            </li>


                           <!-- MY ACCOUNT -->
<li>

    <?= $this->Html->link(
        '<i class="bi bi-person me-2"></i> My Account',
        [
            'controller' => 'Users',
            'action' => 'view',
        ],
        [
            'class' => 'dropdown-item',
            'escape' => false,
        ]
    ) ?>

</li>


                            <!-- =========================
                                 CUSTOMER MENU
                            ========================== -->
                            <?php if (
                                (int)$roleId === 2
                            ) : ?>


                                <!-- MY ORDERS -->
                                <li>

                                    <?= $this->Html->link(
                                        '<i class="bi bi-bag-check me-2"></i> My Orders',
                                        [
                                            'controller' =>
                                                'Orders',

                                            'action' =>
                                                'index',
                                        ],
                                        [
                                            'class' =>
                                                'dropdown-item',

                                            'escape' =>
                                                false,
                                        ]
                                    ) ?>

                                </li>

                            <?php endif; ?>


                            <!-- =========================
                                 ADMIN MENU
                            ========================== -->
                            <?php if (
                                (int)$roleId === 1
                            ) : ?>

                                <li>

                                    <?= $this->Html->link(
                                        '<i class="bi bi-speedometer2 me-2"></i> Admin Dashboard',
                                        [
                                            'controller' =>
                                                'Admin',

                                            'action' =>
                                                'dashboard',
                                        ],
                                        [
                                            'class' =>
                                                'dropdown-item',

                                            'escape' =>
                                                false,
                                        ]
                                    ) ?>

                                </li>

                            <?php endif; ?>


                            <li>
                                <hr class="dropdown-divider">
                            </li>


                            <!-- =========================
                                 LOGOUT
                            ========================== -->
                            <li>

                                <?= $this->Form->postLink(
                                    '<i class="bi bi-box-arrow-right me-2"></i> Logout',
                                    [
                                        'controller' =>
                                            'Users',

                                        'action' =>
                                            'logout',
                                    ],
                                    [
                                        'class' =>
                                            'dropdown-item text-danger',

                                        'escape' =>
                                            false,

                                        'confirm' =>
                                            'Are you sure you want to logout?',
                                    ]
                                ) ?>

                            </li>

                        </ul>

                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>

</nav>