<?php
/**
 * ModStop Store Page
 *
 * File:
 * templates/Products/index.php
 *
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\ResultSetInterface|\App\Model\Entity\Product[] $products
 * @var iterable $categories
 * @var string $search
 * @var mixed $categoryId
 */

$this->assign('title', 'Store');

$this->Paginator->setTemplates([

    'number' =>
        '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',

    'current' =>
        '<li class="page-item active"><span class="page-link">{{text}}</span></li>',

    'first' =>
        '<li class="page-item"><a class="page-link" href="{{url}}">&laquo;</a></li>',

    'last' =>
        '<li class="page-item"><a class="page-link" href="{{url}}">&raquo;</a></li>',

    'prevActive' =>
        '<li class="page-item"><a class="page-link" href="{{url}}">&lsaquo;</a></li>',

    'prevDisabled' =>
        '<li class="page-item disabled"><span class="page-link">&lsaquo;</span></li>',

    'nextActive' =>
        '<li class="page-item"><a class="page-link" href="{{url}}">&rsaquo;</a></li>',

    'nextDisabled' =>
        '<li class="page-item disabled"><span class="page-link">&rsaquo;</span></li>',

]);

/*
 * =========================================
 * CURRENT FILTER VALUES
 * =========================================
 */
$currentSearch = $search
    ?? (string)$this->request->getQuery(
        'search',
        ''
    );

$currentCategory = $categoryId
    ?? $this->request->getQuery(
        'category',
        ''
    );


/*
 * =========================================
 * CATEGORY OPTIONS
 * =========================================
 */
$categoryOptions = [];

if (isset($categories)) {

    foreach ($categories as $key => $value) {

        $categoryOptions[
            (string)$key
        ] = (string)$value;
    }
}
?>


<!-- ==================================================
     STORE HEADER
================================================== -->
<section class="store-header py-5 bg-dark text-white">

    <div class="container py-4">

        <div class="row align-items-center">


            <!-- HEADER TEXT -->
            <div class="col-lg-8">

                <span
                    class="
                        badge
                        bg-warning
                        text-dark
                        px-3
                        py-2
                        mb-3
                    "
                >

                    <i class="bi bi-tools me-1"></i>

                    ModStop Automotive Store

                </span>


                <h1 class="display-5 fw-bold mb-3">

                    Find the Right Parts
                    for Your Vehicle

                </h1>


                <p class="lead text-light mb-0">

                    Browse available automotive spare parts,
                    search products, and filter items by category.

                </p>

            </div>


            <!-- PRODUCT COUNT -->
            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">

                <div
                    class="
                        d-inline-flex
                        align-items-center
                        bg-white
                        text-dark
                        rounded
                        px-4
                        py-3
                    "
                >

                    <i
                        class="
                            bi
                            bi-box-seam
                            fs-3
                            text-warning
                            me-3
                        "
                    ></i>


                    <div class="text-start">

                        <small class="text-muted d-block">

                            Available Store Items

                        </small>


                        <strong>

                            <?= $this->Paginator->counter(
                                '{{count}} Product(s)'
                            ) ?>

                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ==================================================
     STORE CONTENT
================================================== -->
<main class="container py-5">


    <!-- ==================================================
         SEARCH AND FILTER
    ================================================== -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4">

            <form
                method="get"
                action="<?= h(
                    $this->Url->build([
                        'controller' => 'Products',
                        'action' => 'index',
                    ])
                ) ?>"
            >

                <div class="row g-3 align-items-end">


                    <!-- SEARCH -->
                    <div class="col-lg-6 col-md-12">

                        <label
                            for="product-search"
                            class="form-label fw-semibold"
                        >

                            Search Products

                        </label>


                        <div class="input-group">

                            <span class="input-group-text bg-white">

                                <i class="bi bi-search"></i>

                            </span>


                            <input
                                type="text"
                                id="product-search"
                                name="search"
                                class="form-control"
                                placeholder="Search product name, description or category..."
                                value="<?= h($currentSearch) ?>"
                            >

                        </div>

                    </div>


                    <!-- CATEGORY -->
                    <div class="col-lg-3 col-md-6">

                        <label
                            for="category-filter"
                            class="form-label fw-semibold"
                        >

                            Filter by Category

                        </label>


                        <select
                            id="category-filter"
                            name="category"
                            class="form-select"
                        >

                            <option value="">

                                All Categories

                            </option>


                            <?php foreach (
                                $categoryOptions
                                as $categoryKey => $categoryName
                            ) : ?>

                                <option
                                    value="<?= h($categoryKey) ?>"
                                    <?= (string)$currentCategory ===
                                        (string)$categoryKey
                                            ? 'selected'
                                            : '' ?>
                                >

                                    <?= h($categoryName) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- APPLY -->
                    <div class="col-lg-2 col-md-3">

                        <button
                            type="submit"
                            class="btn btn-warning w-100"
                        >

                            <i class="bi bi-funnel me-1"></i>

                            Apply

                        </button>

                    </div>


                    <!-- RESET -->
                    <div class="col-lg-1 col-md-3">

                        <?= $this->Html->link(
                            '<i class="bi bi-arrow-counterclockwise"></i>',
                            [
                                'controller' => 'Products',
                                'action' => 'index',
                            ],
                            [
                                'class' =>
                                    'btn btn-outline-secondary w-100',

                                'escape' => false,

                                'title' =>
                                    'Reset all filters',

                                'aria-label' =>
                                    'Reset all filters',
                            ]
                        ) ?>

                    </div>

                </div>

            </form>

        </div>

    </div>


    <!-- ==================================================
         QUICK CATEGORY FILTER
    ================================================== -->
    <?php if (!empty($categoryOptions)) : ?>

        <div class="mb-5">

            <div
                class="
                    d-flex
                    flex-column
                    flex-lg-row
                    align-items-lg-center
                    gap-3
                "
            >

                <span class="fw-semibold">

                    <i class="bi bi-funnel me-1"></i>

                    Quick Filter:

                </span>


                <div class="d-flex flex-wrap gap-2">

                    <?php
                    $allProductsQuery = [];

                    if ($currentSearch !== '') {

                        $allProductsQuery['search'] =
                            $currentSearch;
                    }
                    ?>


                    <!-- ALL PRODUCTS -->
                    <?= $this->Html->link(
                        'All Products',
                        [
                            'controller' => 'Products',
                            'action' => 'index',
                            '?' => $allProductsQuery,
                        ],
                        [
                            'class' =>
                                $currentCategory === ''
                                    ? 'btn btn-dark btn-sm'
                                    : 'btn btn-outline-dark btn-sm',
                        ]
                    ) ?>


                    <!-- CATEGORY BUTTONS -->
                    <?php foreach (
                        $categoryOptions
                        as $categoryKey => $categoryName
                    ) : ?>

                        <?php
                        $categoryQuery = [
                            'category' => $categoryKey,
                        ];

                        if ($currentSearch !== '') {

                            $categoryQuery['search'] =
                                $currentSearch;
                        }
                        ?>


                        <?= $this->Html->link(
                            $categoryName,
                            [
                                'controller' => 'Products',
                                'action' => 'index',
                                '?' => $categoryQuery,
                            ],
                            [
                                'class' =>
                                    (string)$currentCategory ===
                                    (string)$categoryKey

                                        ? 'btn btn-warning btn-sm'

                                        : 'btn btn-outline-secondary btn-sm',
                            ]
                        ) ?>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

    <?php endif; ?>


    <!-- ==================================================
         ACTIVE FILTERS
    ================================================== -->
    <?php if (
        $currentSearch !== '' ||
        $currentCategory !== ''
    ) : ?>

        <div
            class="
                d-flex
                flex-wrap
                align-items-center
                gap-2
                mb-4
            "
        >

            <span class="text-muted">

                Active filters:

            </span>


            <!-- SEARCH BADGE -->
            <?php if ($currentSearch !== '') : ?>

                <span
                    class="
                        badge
                        rounded-pill
                        bg-dark
                        px-3
                        py-2
                    "
                >

                    <i class="bi bi-search me-1"></i>

                    <?= h($currentSearch) ?>

                </span>

            <?php endif; ?>


            <!-- CATEGORY BADGE -->
            <?php if ($currentCategory !== '') : ?>

                <?php
                $selectedCategoryName =
                    $categoryOptions[
                        (string)$currentCategory
                    ] ?? 'Selected Category';
                ?>


                <span
                    class="
                        badge
                        rounded-pill
                        bg-warning
                        text-dark
                        px-3
                        py-2
                    "
                >

                    <i class="bi bi-tag me-1"></i>

                    <?= h($selectedCategoryName) ?>

                </span>

            <?php endif; ?>


            <!-- CLEAR -->
            <?= $this->Html->link(
                '<i class="bi bi-x-circle me-1"></i> Clear Filters',
                [
                    'controller' => 'Products',
                    'action' => 'index',
                ],
                [
                    'class' =>
                        'btn btn-sm btn-link text-danger text-decoration-none',

                    'escape' => false,
                ]
            ) ?>

        </div>

    <?php endif; ?>


    <!-- ==================================================
         PRODUCT SECTION HEADER
    ================================================== -->
    <div
        class="
            d-flex
            flex-column
            flex-md-row
            justify-content-between
            align-items-md-center
            mb-4
        "
    >

        <div>

            <h2 class="fw-bold mb-1">

                Available Products

            </h2>


            <p class="text-muted mb-0">

                Browse products or use the filters
                to find suitable automotive parts.

            </p>

        </div>


        <div class="mt-3 mt-md-0">

            <span
                class="
                    badge
                    bg-light
                    text-dark
                    border
                    px-3
                    py-2
                "
            >

                <i class="bi bi-box-seam me-1"></i>


                <?= $this->Paginator->counter(
                    '{{count}} Product(s)'
                ) ?>

            </span>

        </div>

    </div>


    <!-- ==================================================
         PRODUCT GRID
    ================================================== -->
    <div class="row g-4">

        <?php if (!$products->isEmpty()) : ?>

            <?php foreach ($products as $product) : ?>

                <?php
                /*
                 * =========================================
                 * PRODUCT VALUES
                 * =========================================
                 */
                $productId = (int)$product->product_id;

                $stock = (int)(
                    $product->stock ?? 0
                );

                $status = strtolower(
                    trim(
                        (string)(
                            $product->status ?? ''
                        )
                    )
                );

                $isActive =
                    $status === 'active';

                $isAvailable =
                    $isActive &&
                    $stock > 0;


                /*
                 * =========================================
                 * CATEGORY
                 * =========================================
                 */
                $hasCategory = $product->hasValue(
                    'category'
                );

                $categoryName = $hasCategory
                    ? (string)$product
                        ->category
                        ->category_name
                    : 'Uncategorized';


                /*
                 * =========================================
                 * PRODUCT IMAGE
                 * =========================================
                 */
                $imageName = !empty($product->image)
                    ? (string)$product->image
                    : 'product-placeholder.jpg';
                ?>


                <div class="col-xl-3 col-lg-4 col-md-6">

                    <article
                        class="
                            product-card
                            h-100
                            position-relative
                            d-flex
                            flex-column
                        "
                    >


                        <!-- STOCK BADGE -->
                        <div
                            class="
                                position-absolute
                                top-0
                                end-0
                                m-3
                            "
                            style="z-index: 2;"
                        >

                            <?php if ($isAvailable) : ?>

                                <span class="badge bg-success">

                                    In Stock

                                </span>


                            <?php elseif (!$isActive) : ?>

                                <span class="badge bg-secondary">

                                    Inactive

                                </span>


                            <?php else : ?>

                                <span class="badge bg-danger">

                                    Out of Stock

                                </span>

                            <?php endif; ?>

                        </div>


                        <!-- PRODUCT IMAGE -->
                        <div class="product-image-wrapper">

<?= $this->Html->image(
    'products/' . $product->image,
    [
        'class' => 'product-image',
        'alt' => $product->product_name,
    ]
) ?>

                        </div>


                        <!-- PRODUCT INFO -->
                        <div
                            class="
                                product-info
                                d-flex
                                flex-column
                                flex-grow-1
                            "
                        >


                            <!-- CATEGORY -->
                            <div class="mb-2">

                                <span class="small text-muted">

                                    <i class="bi bi-tag me-1"></i>

                                    <?= h($categoryName) ?>

                                </span>

                            </div>


                            <!-- NAME -->
                            <h5 class="product-title mb-2">

                                <?= h(
                                    $product->product_name
                                ) ?>

                            </h5>


                            <!-- PRICE -->
                            <h4 class="product-price mb-3">

                                RM <?= number_format(
                                    (float)$product->price,
                                    2
                                ) ?>

                            </h4>


                            <!-- STOCK DETAILS -->
                            <div class="mb-3">

                                <?php if (!$isActive) : ?>

                                    <small
                                        class="
                                            text-secondary
                                            fw-semibold
                                        "
                                    >

                                        <i
                                            class="
                                                bi
                                                bi-slash-circle-fill
                                                me-1
                                            "
                                        ></i>

                                        Product unavailable

                                    </small>


                                <?php elseif ($stock > 10) : ?>

                                    <small
                                        class="
                                            text-success
                                            fw-semibold
                                        "
                                    >

                                        <i
                                            class="
                                                bi
                                                bi-check-circle-fill
                                                me-1
                                            "
                                        ></i>

                                        In Stock
                                        (<?= h((string)$stock) ?> available)

                                    </small>


                                <?php elseif ($stock > 0) : ?>

                                    <small
                                        class="
                                            text-warning
                                            fw-semibold
                                        "
                                    >

                                        <i
                                            class="
                                                bi
                                                bi-exclamation-circle-fill
                                                me-1
                                            "
                                        ></i>

                                        Only
                                        <?= h((string)$stock) ?>
                                        left

                                    </small>


                                <?php else : ?>

                                    <small
                                        class="
                                            text-danger
                                            fw-semibold
                                        "
                                    >

                                        <i
                                            class="
                                                bi
                                                bi-x-circle-fill
                                                me-1
                                            "
                                        ></i>

                                        Currently unavailable

                                    </small>

                                <?php endif; ?>

                            </div>


                            <!-- ACTIONS -->
                            <div class="mt-auto">

                                <div class="d-grid gap-2">


                                    <!-- VIEW DETAILS -->
                                    <?= $this->Html->link(
                                        '<i class="bi bi-eye me-1"></i> View Details',
                                        [
                                            'controller' =>
                                                'Products',

                                            'action' =>
                                                'view',

                                            $productId,
                                        ],
                                        [
                                            'class' =>
                                                'btn btn-warning',

                                            'escape' =>
                                                false,
                                        ]
                                    ) ?>


                                    <!-- =================================
                                         ADD TO CART
                                    ================================== -->
                                    <?php if ($isAvailable) : ?>

                                        <?= $this->Form->create(
                                            null,
                                            [
                                                'url' => [
                                                    'controller' =>
                                                        'Cart',

                                                    'action' =>
                                                        'add',

                                                    $productId,
                                                ],

                                                /*
                                                 * Explicit POST request.
                                                 */
                                                'type' => 'post',
                                            ]
                                        ) ?>


                                            <!-- DEFAULT QUANTITY = 1 -->
                                            <?= $this->Form->hidden(
                                                'quantity',
                                                [
                                                    'value' => 1,
                                                ]
                                            ) ?>


                                            <!-- ADD BUTTON -->
                                            <button
                                                type="submit"
                                                class="
                                                    btn
                                                    btn-outline-dark
                                                    w-100
                                                "
                                            >

                                                <i
                                                    class="
                                                        bi
                                                        bi-cart-plus
                                                        me-1
                                                    "
                                                ></i>

                                                Add To Cart

                                            </button>


                                        <?= $this->Form->end() ?>


                                    <?php else : ?>

                                        <!-- DISABLED CART BUTTON -->
                                        <button
                                            type="button"
                                            class="
                                                btn
                                                btn-outline-secondary
                                                w-100
                                            "
                                            disabled
                                        >

                                            <i
                                                class="
                                                    bi
                                                    bi-cart-x
                                                    me-1
                                                "
                                            ></i>

                                            <?= !$isActive
                                                ? 'Unavailable'
                                                : 'Out of Stock'
                                            ?>

                                        </button>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>

                    </article>

                </div>

            <?php endforeach; ?>


        <?php else : ?>


            <!-- ==================================================
                 EMPTY STATE
            ================================================== -->
            <div class="col-12">

                <div class="card border-0 shadow-sm">

                    <div class="card-body text-center py-5">

                        <div class="mb-4">

                            <i
                                class="
                                    bi
                                    bi-search
                                    display-1
                                    text-muted
                                "
                            ></i>

                        </div>


                        <h3 class="fw-bold">

                            No Products Found

                        </h3>


                        <p class="text-muted mb-4">

                            <?php if (
                                $currentSearch !== '' ||
                                $currentCategory !== ''
                            ) : ?>

                                We could not find products
                                matching your current filters.

                            <?php else : ?>

                                There are currently no products
                                available in the store.

                            <?php endif; ?>

                        </p>


                        <?php if (
                            $currentSearch !== '' ||
                            $currentCategory !== ''
                        ) : ?>

                            <?= $this->Html->link(
                                '<i class="bi bi-arrow-counterclockwise me-1"></i> Clear Filters',
                                [
                                    'controller' =>
                                        'Products',

                                    'action' =>
                                        'index',
                                ],
                                [
                                    'class' =>
                                        'btn btn-warning',

                                    'escape' =>
                                        false,
                                ]
                            ) ?>


                        <?php else : ?>

                            <?= $this->Html->link(
                                '<i class="bi bi-house me-1"></i> Back To Home',
                                [
                                    'controller' =>
                                        'Pages',

                                    'action' =>
                                        'home',
                                ],
                                [
                                    'class' =>
                                        'btn btn-warning',

                                    'escape' =>
                                        false,
                                ]
                            ) ?>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        <?php endif; ?>

    </div>


    <!-- ==================================================
         PAGINATION
    ================================================== -->
    <?php if (!$products->isEmpty()) : ?>

        <div class="row mt-5">

            <div class="col-12">

                <div
                    class="
                        d-flex
                        flex-column
                        flex-lg-row
                        justify-content-between
                        align-items-center
                        gap-3
                    "
                >


                    <!-- COUNTER -->
                    <div class="text-muted">

                        <i class="bi bi-info-circle me-1"></i>


                        <?= $this->Paginator->counter(
                            'Page {{page}} of {{pages}}, showing {{current}} product(s) out of {{count}} total'
                        ) ?>

                    </div>


                    <!-- PAGINATION -->
                    <?php if (
                        $this->Paginator->total() > 1
                    ) : ?>

                        <nav
                            aria-label="Product pagination"
                        >

                            <ul class="pagination mb-0">

                              <?= $this->Paginator->first() ?>

<?= $this->Paginator->prev() ?>

<?= $this->Paginator->numbers([
    'modulus' => 2,
]) ?>

<?= $this->Paginator->next() ?>

<?= $this->Paginator->last() ?>
                            </ul>

                        </nav>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    <?php endif; ?>

</main>