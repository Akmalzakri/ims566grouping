<?php
/**
 * Order Details
 *
 * Variables:
 * - $order
 */

$this->assign('title', 'Order Details');
?>

<div class="container py-4">

    <div class="row mb-4">

        <div class="col">

            <h2 class="fw-bold">

                <i class="bi bi-box-seam me-2"></i>

                Order Details

            </h2>

        </div>

    </div>

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <div class="row">

                <div class="col-md-6">

                    <h4 class="fw-bold">

                        Order #<?= h($order->order_id) ?>

                    </h4>

                    <div class="text-muted">

                        <?= $order->order_date
                            ? $order->order_date->format(
                                'd M Y h:i A'
                            )
                            : '-'
                        ?>

                    </div>

                </div>

                <div class="col-md-6 text-md-end">

                    <?php

                    $badge = 'secondary';

                    switch (strtolower((string)$order->status)) {

                        case 'completed':
                        case 'delivered':
                            $badge = 'success';
                            break;

                        case 'pending':
                            $badge = 'warning';
                            break;

                        case 'processing':
                            $badge = 'primary';
                            break;

                        case 'cancelled':
                            $badge = 'danger';
                            break;
                    }

                    ?>

                    <span
                        class="badge bg-<?= h($badge) ?> fs-6"
                    >

                        <?= h($order->status) ?>

                    </span>

                </div>

            </div>

        </div>

    </div>
    <div class="card shadow-sm mb-4">

    <div class="card-header bg-dark text-white">

        Customer Information

    </div>

    <div class="card-body">

        <h5>

            <?= h($order->user->fullname) ?>

        </h5>

        <div>

            <?= h($order->user->phone) ?>

        </div>

        <div>

            <?= nl2br(
                h($order->user->address)
            ) ?>

        </div>

    </div>

</div>
<div class="card shadow-sm mb-4">

    <div class="card-header bg-primary text-white">

        Purchased Products

    </div>

    <div class="card-body p-0">

        <?php foreach ($order->order_items as $item) : ?>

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
                            'style' => 'max-height:110px;object-fit:contain;'
                        ]
                    ) ?>

                </div>

                <!-- Product Details -->
                <div class="col-md-5">

                    <h5 class="fw-bold">

                        <?= h($item->product->product_name) ?>

                    </h5>

                    <?php if (!empty($item->product->category)) : ?>

                        <span class="badge bg-secondary">

                            <?= h($item->product->category->category_name) ?>

                        </span>

                    <?php endif; ?>

                    <div class="mt-2">

                        Unit Price :

                        <strong>

                            RM <?= number_format(
                                (float)$item->price,
                                2
                            ) ?>

                        </strong>

                    </div>

                </div>

                <!-- Quantity -->
                <div class="col-md-2 text-center">

                    <span class="badge bg-primary fs-6">

                        Qty :

                        <?= h($item->quantity) ?>

                    </span>

                </div>

                <!-- Subtotal -->
                <div class="col-md-3 text-end">

                    <h5 class="text-success fw-bold">

                        RM <?= number_format(
                            (float)$item->subtotal,
                            2
                        ) ?>

                    </h5>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>
<div class="row">

    <!-- =========================================
         PAYMENT INFORMATION
    ========================================== -->
    <div class="col-lg-6">

        <div class="card shadow-sm mb-4">

            <div class="card-header bg-dark text-white">

                Payment Information

            </div>

            <div class="card-body">

                <div class="mb-3">

                    <strong>

                        Payment Method

                    </strong>

                    <br>

                    <?= h($order->payment_method) ?>

                </div>

                <div>

                    <strong>

                        Order Status

                    </strong>

                    <br>

                    <span class="badge bg-success">

                        <?= h($order->status) ?>

                    </span>

                </div>

            </div>

        </div>

    </div>


    <!-- =========================================
         ORDER SUMMARY
    ========================================== -->
    <div class="col-lg-6">

        <div class="card shadow-sm border-success mb-4">

            <div class="card-header bg-success text-white">

                Order Summary

            </div>

            <div class="card-body">

                <div class="d-flex justify-content-between mb-3">

                    <span>

                        Shipping Fee

                    </span>

                    <strong class="text-success">

                        FREE

                    </strong>

                </div>

                <div class="d-flex justify-content-between mb-3">

                    <span>

                        Payment Method

                    </span>

                    <strong>

                        <?= h($order->payment_method) ?>

                    </strong>

                </div>

                <hr>

                <div class="d-flex justify-content-between">

                    <h4>

                        Grand Total

                    </h4>

                    <h4 class="text-success">

                        RM <?= number_format(
                            (float)$order->total_price,
                            2
                        ) ?>

                    </h4>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- =========================================
     ACTION BUTTONS
========================================== -->

<div class="text-center mt-4 mb-5">

    <?= $this->Html->link(
        '<i class="bi bi-arrow-left me-2"></i>Back To My Orders',
        [
            'controller' => 'Orders',
            'action' => 'index'
        ],
        [
            'class' => 'btn btn-secondary me-2',
            'escape' => false
        ]
    ) ?>

    <?= $this->Html->link(
        '<i class="bi bi-receipt me-2"></i>Receipt',
        [
            'controller' => 'Orders',
            'action' => 'receipt',
            $order->order_id
        ],
        [
            'class' => 'btn btn-success me-2',
            'escape' => false
        ]
    ) ?>

    <button
        class="btn btn-primary"
        onclick="window.print()"
    >

        <i class="bi bi-printer-fill me-2"></i>

        Print Order

    </button>

</div>

</div>