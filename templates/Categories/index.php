<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Category> $categories
 */

$this->assign('title', 'Categories');
?>

<!-- =========================
     CATEGORY HERO
========================= -->
<section class="py-5 bg-dark text-white">

    <div class="container py-4">

        <div class="row align-items-center">

            <div class="col-lg-8">

                <span class="badge bg-warning text-dark px-3 py-2 mb-3">
                    <i class="bi bi-grid me-1"></i>
                    ModStop Categories
                </span>

                <h1 class="display-5 fw-bold mb-3">
                    Shop by Category
                </h1>

                <p class="lead text-light mb-0">
                    Find automotive spare parts faster by browsing
                    through our available product categories.
                </p>

            </div>

            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">

                <?= $this->Html->link(
                    '<i class="bi bi-shop me-2"></i> View All Products',
                    [
                        'controller' => 'Products',
                        'action' => 'index'
                    ],
                    [
                        'class' => 'btn btn-warning btn-lg',
                        'escape' => false
                    ]
                ) ?>

            </div>

        </div>

    </div>

</section>


<!-- =========================
     CATEGORY CONTENT
========================= -->
<div class="container py-5">

    <!-- Section Header -->
    <div class="row mb-5">

        <div class="col-lg-8">

            <h2 class="fw-bold mb-2">
                Product Categories
            </h2>

            <p class="text-muted mb-0">
                Choose a category to explore available
                automotive spare parts.
            </p>

        </div>

        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">

            <span class="badge bg-light text-dark border px-3 py-2">

                <i class="bi bi-grid me-1"></i>

                <?= $this->Paginator->counter(
                    '{{count}} Category(s)'
                ) ?>

            </span>

        </div>

    </div>


    <!-- =========================
         CATEGORY GRID
    ========================= -->
    <?php if (!$categories->isEmpty()) : ?>

        <div class="row g-4">

            <?php foreach ($categories as $category) : ?>

                <div class="col-xl-3 col-lg-4 col-md-6">

                    <div
                        class="card border-0 shadow-sm h-100
                               text-center category-card"
                    >

                        <div class="card-body p-4 d-flex flex-column">

                            <!-- Category Icon -->
                            <div class="mb-4">

                                <div
                                    class="d-inline-flex
                                           align-items-center
                                           justify-content-center
                                           bg-warning
                                           rounded-circle"
                                    style="
                                        width: 90px;
                                        height: 90px;
                                    "
                                >

                                    <i
                                        class="bi bi-tools
                                               fs-1
                                               text-dark"
                                    ></i>

                                </div>

                            </div>


                            <!-- Category Name -->
                            <h4 class="fw-bold mb-3">

                                <?= h($category->category_name) ?>

                            </h4>


                            <!-- Category Description -->
                            <p class="text-muted mb-4">

                                Browse automotive products
                                available under the
                                <?= h($category->category_name) ?>
                                category.

                            </p>


                            <!-- Actions -->
                            <div class="mt-auto">

                                <div class="d-grid gap-2">

                                    <!-- View Category -->
                                    <?= $this->Html->link(
                                        '<i class="bi bi-eye me-1"></i> View Category',
                                        [
                                            'controller' => 'Categories',
                                            'action' => 'view',
                                            $category->category_id
                                        ],
                                        [
                                            'class' =>
                                                'btn btn-warning',
                                            'escape' => false
                                        ]
                                    ) ?>


                                    <!-- Shop Products -->
                                    <?= $this->Html->link(
                                        '<i class="bi bi-shop me-1"></i> Shop Products',
                                        [
                                            'controller' => 'Products',
                                            'action' => 'index',
                                            '?' => [
                                                'category' =>
                                                    $category->category_id
                                            ]
                                        ],
                                        [
                                            'class' =>
                                                'btn btn-outline-dark',
                                            'escape' => false
                                        ]
                                    ) ?>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>


        <!-- =========================
             PAGINATION
        ========================= -->
        <div class="row mt-5">

            <div class="col-12">

                <div
                    class="d-flex flex-column
                           flex-lg-row
                           justify-content-between
                           align-items-center
                           gap-3"
                >

                    <!-- Counter -->
                    <div class="text-muted">

                        <i class="bi bi-info-circle me-1"></i>

                        <?= $this->Paginator->counter(
                            'Page {{page}} of {{pages}}, showing {{current}} category(s) out of {{count}} total'
                        ) ?>

                    </div>


                    <!-- Pagination -->
                    <nav aria-label="Category pagination">

                        <ul class="pagination mb-0">

                            <?= $this->Paginator->first(
                                '<i class="bi bi-chevron-double-left"></i>',
                                [
                                    'escape' => false
                                ]
                            ) ?>

                            <?= $this->Paginator->prev(
                                '<i class="bi bi-chevron-left"></i>',
                                [
                                    'escape' => false
                                ]
                            ) ?>

                            <?= $this->Paginator->numbers([
                                'modulus' => 4
                            ]) ?>

                            <?= $this->Paginator->next(
                                '<i class="bi bi-chevron-right"></i>',
                                [
                                    'escape' => false
                                ]
                            ) ?>

                            <?= $this->Paginator->last(
                                '<i class="bi bi-chevron-double-right"></i>',
                                [
                                    'escape' => false
                                ]
                            ) ?>

                        </ul>

                    </nav>

                </div>

            </div>

        </div>

    <?php else : ?>

        <!-- =========================
             EMPTY STATE
        ========================= -->
        <div class="card border-0 shadow-sm">

            <div class="card-body text-center py-5">

                <div class="mb-4">

                    <i
                        class="bi bi-grid
                               display-1
                               text-muted"
                    ></i>

                </div>

                <h3 class="fw-bold">
                    No Categories Available
                </h3>

                <p class="text-muted mb-4">
                    There are currently no product
                    categories available.
                </p>

                <?= $this->Html->link(
                    '<i class="bi bi-house me-1"></i> Back to Home',
                    '/',
                    [
                        'class' => 'btn btn-warning',
                        'escape' => false
                    ]
                ) ?>

            </div>

        </div>

    <?php endif; ?>

</div>


<!-- =========================
     CATEGORY CTA
========================= -->
<section class="py-5 bg-light">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-8">

                <h2 class="fw-bold mb-2">
                    Not Sure Which Category to Choose?
                </h2>

                <p class="text-muted mb-0">
                    Browse the complete ModStop store
                    and search for the automotive part
                    you need.
                </p>

            </div>

            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">

                <?= $this->Html->link(
                    '<i class="bi bi-search me-2"></i> Search Products',
                    [
                        'controller' => 'Products',
                        'action' => 'index'
                    ],
                    [
                        'class' => 'btn btn-dark btn-lg',
                        'escape' => false
                    ]
                ) ?>

            </div>

        </div>

    </div>

</section>