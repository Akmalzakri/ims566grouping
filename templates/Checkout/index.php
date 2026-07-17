<?php
/**
 * Checkout Page
 *
 * Variables:
 * - $user
 * - $cartItems
 * - $grandTotal
 * - $paymentMethods
 */

$this->assign('title', 'Checkout');

?>

<div class="container py-4">

    <div class="row">

        <div class="col-12">

            <h2 class="fw-bold mb-4">

                <i class="bi bi-credit-card me-2"></i>

                Checkout

            </h2>

        </div>

    </div>

    <?= $this->Form->create(
        null,
        [
            'url' => [
                'controller' => 'Checkout',
                'action' => 'placeOrder'
            ]
        ]
    ) ?>
    <div class="card shadow-sm mb-4">

    <div class="card-header bg-dark text-white">

        <h5 class="mb-0">

            <i class="bi bi-geo-alt-fill me-2"></i>

            Shipping Address

        </h5>

    </div>

    <div class="card-body">

        <h5 class="fw-bold">

            <?= h($user->fullname) ?>

        </h5>

        <p class="mb-1">

            <?= h($user->phone) ?>

        </p>

        <p class="mb-0">

            <?= nl2br(h($user->address)) ?>

        </p>

    </div>

</div>
<div class="card shadow-sm">

    <div class="card-header bg-primary text-white">

        <h5 class="mb-0">

            <i class="bi bi-cart-check me-2"></i>

            Selected Products

        </h5>

    </div>

    <div class="card-body p-0">
        <?php if ($cartItems->isEmpty()) : ?>

    <div class="p-4 text-center">

        <h5>No selected products.</h5>

    </div>

<?php else : ?>

    <?php foreach ($cartItems as $item) : ?>

        <div class="row align-items-center p-3 border-bottom">

            <!-- Product Image -->
            <div class="col-md-2 text-center">

                <?php
                $image = !empty($item->product->image)
                    ? '/img/products/' . $item->product->image
                    : '/img/no-image.png';
                ?>

                <?= $this->Html->image(
                    $image,
                    [
                        'class' => 'img-fluid rounded',
                        'style' => 'max-height:120px;object-fit:contain;'
                    ]
                ) ?>

            </div>

            <!-- Product Details -->
            <div class="col-md-5">

                <h5 class="fw-bold mb-2">

                    <?= h($item->product->product_name) ?>

                </h5>

                <?php if (!empty($item->product->category)) : ?>

                    <span class="badge bg-secondary mb-2">

                        <?= h($item->product->category->category_name) ?>

                    </span>

                <?php endif; ?>

                <div>

                    Price :

                    <strong>

                        RM <?= number_format(
                            $item->product->price,
                            2
                        ) ?>

                    </strong>

                </div>

            </div>

            <!-- Quantity -->
            <div class="col-md-2 text-center">

                <span class="badge bg-primary fs-6">

                    Qty :
                    <?= $item->quantity ?>

                </span>

            </div>

            <!-- Subtotal -->
            <div class="col-md-3 text-end">

                <h5 class="text-success fw-bold">

                    RM <?= number_format(
                        $item->subtotal,
                        2
                    ) ?>

                </h5>

            </div>

        </div>

    <?php endforeach; ?>

<?php endif; ?>

    </div>

</div>
<div class="row mt-4">

    <!-- =========================================
         PAYMENT METHOD
    ========================================== -->
    <div class="col-lg-7">

        <div class="card shadow-sm mb-4">

            <div class="card-header bg-dark text-white">

                <h5 class="mb-0">

                    <i class="bi bi-wallet2 me-2"></i>

                    Payment Method

                </h5>

            </div>

            <div class="card-body">

                <?php foreach ($paymentMethods as $value => $label) : ?>

                    <div class="form-check mb-3">

                        <input
                            class="form-check-input"
                            type="radio"
                            name="payment_method"
                            id="<?= h(md5($value)) ?>"
                            value="<?= h($value) ?>"
                            <?= $value === 'Cash On Delivery' ? 'checked' : '' ?>
                        >

                        <label
                            class="form-check-label"
                            for="<?= h(md5($value)) ?>"
                        >

                            <?= h($label) ?>

                        </label>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </div>


    <!-- =========================================
         ORDER SUMMARY
    ========================================== -->
    <div class="col-lg-5">

        <div class="card shadow-sm sticky-top">

            <div class="card-header bg-success text-white">

                <h5 class="mb-0">

                    <i class="bi bi-receipt me-2"></i>

                    Order Summary

                </h5>

            </div>

            <div class="card-body">

                <div
                    class="d-flex justify-content-between mb-3"
                >

                    <span>

                        Subtotal

                    </span>

                    <strong>

                        RM <?= number_format(
                            $grandTotal,
                            2
                        ) ?>

                    </strong>

                </div>


                <div
                    class="d-flex justify-content-between mb-3"
                >

                    <span>

                        Shipping Fee

                    </span>

                    <span class="text-success">

                        FREE

                    </span>

                </div>


                <hr>


                <div
                    class="d-flex justify-content-between mb-4"
                >

                    <h4>

                        Total

                    </h4>

                    <h4 class="text-success">

                        RM <?= number_format(
                            $grandTotal,
                            2
                        ) ?>

                    </h4>

                </div>


                <button
                    type="submit"
                    class="btn btn-success w-100 btn-lg"
                >

                    <i class="bi bi-bag-check-fill me-2"></i>

                    PLACE ORDER

                </button>

            </div>

        </div>

    </div>

</div>

<?= $this->Form->end() ?>

</div>