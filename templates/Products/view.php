<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 */

$this->assign(
    'title',
    $product->product_name
);

/*
 * =========================================
 * PRODUCT VALUES
 * =========================================
 */
$productId = (int)$product->product_id;
$stock = (int)$product->stock;
$price = (float)$product->price;

/*
 * Product image fallback.
 */
$imageName = !empty($product->image)
    ? $product->image
    : 'product-placeholder.jpg';
?>

<div class="container py-5">

    <div class="row g-5">

        <!-- =====================================
             PRODUCT IMAGE
        ====================================== -->
        <div class="col-lg-6">

            <div class="card border-0 shadow-sm">

                <div class="card-body p-3">

                    <?= $this->Html->image(
                        'products/' . $imageName,
                        [
                            'class' =>
                                'img-fluid rounded',

                            'alt' =>
                                $product->product_name,

                            'style' =>
                                'width:100%;' .
                                'height:500px;' .
                                'object-fit:cover;',
                        ]
                    ) ?>

                </div>

            </div>

        </div>


        <!-- =====================================
             PRODUCT INFORMATION
        ====================================== -->
        <div class="col-lg-6">

            <!-- CATEGORY -->
            <?php if (!empty($product->category)): ?>

                <span
                    class="badge bg-light
                           text-dark border mb-3"
                >
                    <?= h(
                        $product
                            ->category
                            ->category_name
                    ) ?>
                </span>

            <?php endif; ?>


            <!-- PRODUCT NAME -->
            <h1 class="fw-bold mb-3">

                <?= h(
                    $product->product_name
                ) ?>

            </h1>


            <!-- RATING DISPLAY -->
            <div class="mb-3">

                <span
                    class="text-warning fs-5"
                >
                    ★★★★★
                </span>

            </div>


            <!-- PRICE -->
            <h2
                class="text-danger
                       fw-bold mb-3"
            >
                RM <?= number_format(
                    $price,
                    2
                ) ?>
            </h2>


            <!-- STOCK STATUS -->
            <div class="mb-4">

                <?php if ($stock > 0): ?>

                    <span
                        class="badge bg-success fs-6"
                    >
                        In Stock
                        (<?= h((string)$stock) ?>)
                    </span>

                <?php else: ?>

                    <span
                        class="badge bg-danger fs-6"
                    >
                        Out Of Stock
                    </span>

                <?php endif; ?>

            </div>


            <hr>


            <!-- DESCRIPTION -->
            <div class="mb-4">

                <h5 class="fw-bold">
                    Description
                </h5>

                <p class="text-muted">

                    <?php if (
                        !empty($product->description)
                    ): ?>

                        <?= nl2br(
                            h($product->description)
                        ) ?>

                    <?php else: ?>

                        No description available.

                    <?php endif; ?>

                </p>

            </div>


            <!-- =================================
                 ADD TO CART FORM
            ================================== -->
            <?php if ($stock > 0): ?>

                <?= $this->Form->create(
                    null,
                    [
                        'url' => [
                            'controller' => 'Cart',
                            'action' => 'add',
                            $productId,
                        ],
                    ]
                ) ?>


                <div class="row g-3 align-items-end">

                    <!-- QUANTITY -->
                    <div class="col-sm-4">

                        <label
                            for="product-quantity"
                            class="form-label fw-semibold"
                        >
                            Quantity
                        </label>

                        <?= $this->Form->control(
                            'quantity',
                            [
                                'type' => 'number',

                                'label' => false,

                                'id' =>
                                    'product-quantity',

                                'value' => 1,

                                'min' => 1,

                                'max' => $stock,

                                'class' =>
                                    'form-control ' .
                                    'form-control-lg',

                                'required' => true,
                            ]
                        ) ?>

                    </div>


                    <!-- ADD TO CART -->
                    <div class="col-sm-8">

                        <button
                            type="submit"
                            class="btn btn-warning
                                   btn-lg w-100"
                        >
                            <i
                                class="bi
                                       bi-cart-plus me-1"
                            ></i>

                            Add To Cart
                        </button>

                    </div>

                </div>


                <?= $this->Form->end() ?>

            <?php else: ?>

                <!-- OUT OF STOCK BUTTON -->
                <button
                    type="button"
                    class="btn btn-secondary
                           btn-lg w-100"
                    disabled
                >
                    <i
                        class="bi bi-cart-x me-1"
                    ></i>

                    Out Of Stock
                </button>

            <?php endif; ?>


            <!-- BACK TO STORE -->
            <div class="mt-3">

                <?= $this->Html->link(
                    '<i class="bi bi-arrow-left me-1"></i>' .
                    'Back To Store',
                    [
                        'controller' => 'Products',
                        'action' => 'index',
                    ],
                    [
                        'class' =>
                            'btn btn-outline-dark',

                        'escape' => false,
                    ]
                ) ?>

            </div>

        </div>

    </div>


    <!-- =========================================
         PRODUCT INFORMATION TABLE
    ========================================== -->
    <div class="row mt-5">

        <div class="col-12">

            <div
                class="card border-0 shadow-sm"
            >

                <div
                    class="card-header
                           bg-dark text-white
                           py-3"
                >
                    <h5 class="mb-0">
                        Product Information
                    </h5>
                </div>


                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table
                            class="table
                                   table-bordered
                                   mb-0"
                        >

                            <tbody>

                                <!-- CATEGORY -->
                                <tr>

                                    <th width="220">
                                        Category
                                    </th>

                                    <td>

                                        <?php if (
                                            !empty(
                                                $product->category
                                            )
                                        ): ?>

                                            <?= h(
                                                $product
                                                    ->category
                                                    ->category_name
                                            ) ?>

                                        <?php else: ?>

                                            -

                                        <?php endif; ?>

                                    </td>

                                </tr>


                                <!-- STATUS -->
                                <tr>

                                    <th>
                                        Product Status
                                    </th>

                                    <td>
                                        <?= h(
                                            ucfirst(
                                                (string)
                                                $product->status
                                            )
                                        ) ?>
                                    </td>

                                </tr>


                                <!-- STOCK -->
                                <tr>

                                    <th>
                                        Available Stock
                                    </th>

                                    <td>
                                        <?= h(
                                            (string)$stock
                                        ) ?>
                                    </td>

                                </tr>


                                <!-- PRICE -->
                                <tr>

                                    <th>
                                        Price
                                    </th>

                                    <td>
                                        RM <?= number_format(
                                            $price,
                                            2
                                        ) ?>
                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>