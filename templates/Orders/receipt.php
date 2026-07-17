<?php
/**
 * Printable Receipt
 *
 * Variables:
 * - $order
 */

$this->assign('title', 'Receipt');
?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-9">

            <div
                class="card shadow-lg border-0"
                id="receipt"
            >

                <div class="card-body p-5">

                    <div class="text-center mb-4">

                        <h1 class="fw-bold">

                            MODSTOP

                        </h1>

                        <p class="text-muted">

                            Official Automotive Parts Store

                        </p>

                        <hr>

                        <h3>

                            SALES RECEIPT

                        </h3>

                    </div>
                    <div class="row mb-4">

    <div class="col-md-6">

        <strong>

            Receipt No

        </strong>

        <br>

        RCPT-<?= str_pad(
            (string)$order->order_id,
            6,
            '0',
            STR_PAD_LEFT
        ) ?>

        <br><br>

        <strong>

            Order ID

        </strong>

        <br>

        #<?= h($order->order_id) ?>

    </div>


    <div class="col-md-6 text-md-end">

        <strong>

            Order Date

        </strong>

        <br>

        <?= $order->order_date
            ? $order->order_date->format(
                'd M Y h:i A'
            )
            : '-'
        ?>

        <br><br>

        <strong>

            Status

        </strong>

        <br>

        <span class="badge bg-success">

            <?= h($order->status) ?>

        </span>

    </div>

</div>
<div class="card bg-light mb-4">

    <div class="card-body">

        <h5>

            Customer Information

        </h5>

        <hr>

        <strong>

            <?= h($order->user->fullname) ?>

        </strong>

        <br>

        <?= h($order->user->phone) ?>

        <br>

        <?= nl2br(
            h($order->user->address)
        ) ?>

    </div>

</div>
<div class="table-responsive mb-4">

    <table class="table table-bordered align-middle">

        <thead class="table-dark">

            <tr>

                <th width="15%">

                    Image

                </th>

                <th>

                    Product

                </th>

                <th class="text-center">

                    Qty

                </th>

                <th class="text-end">

                    Unit Price

                </th>

                <th class="text-end">

                    Subtotal

                </th>

            </tr>

        </thead>

        <tbody>

        <?php foreach ($order->order_items as $item) : ?>

            <tr>

                <td class="text-center">

                    <?php
                    $image = !empty($item->product->image)
                        ? '/img/products/' . $item->product->image
                        : '/img/no-image.png';
                    ?>

                    <?= $this->Html->image(
                        $image,
                        [
                            'style' => 'max-width:80px; max-height:80px;',
                            'class' => 'img-fluid rounded'
                        ]
                    ) ?>

                </td>

                <td>

                    <strong>

                        <?= h($item->product->product_name) ?>

                    </strong>

                    <?php if (!empty($item->product->category)) : ?>

                        <br>

                        <small class="text-muted">

                            <?= h($item->product->category->category_name) ?>

                        </small>

                    <?php endif; ?>

                </td>

                <td class="text-center">

                    <?= h($item->quantity) ?>

                </td>

                <td class="text-end">

                    RM <?= number_format(
                        (float)$item->price,
                        2
                    ) ?>

                </td>

                <td class="text-end fw-bold">

                    RM <?= number_format(
                        (float)$item->subtotal,
                        2
                    ) ?>

                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

</div>
<div class="row">

    <!-- Payment -->
    <div class="col-md-6">

        <div class="card bg-light mb-4">

            <div class="card-body">

                <h5>

                    Payment Information

                </h5>

                <hr>

                <strong>

                    Payment Method

                </strong>

                <br>

                <?= h($order->payment_method) ?>

                <br><br>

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


    <!-- Total -->
    <div class="col-md-6">

        <div class="card border-success mb-4">

            <div class="card-body">

                <div
                    class="d-flex justify-content-between mb-2"
                >

                    <span>

                        Shipping

                    </span>

                    <strong>

                        FREE

                    </strong>

                </div>

                <div
                    class="d-flex justify-content-between mb-2"
                >

                    <span>

                        Payment

                    </span>

                    <strong>

                        <?= h($order->payment_method) ?>

                    </strong>

                </div>

                <hr>

                <div
                    class="d-flex justify-content-between"
                >

                    <h4>

                        GRAND TOTAL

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
<div
    class="text-center mt-5 no-print"
>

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

    <button
        type="button"
        class="btn btn-success"
        onclick="window.print()"
    >

        <i class="bi bi-printer-fill me-2"></i>

        Print Receipt

    </button>

</div>

                </div>

            </div>

        </div>

    </div>

</div>
<style>

@media print {

    .navbar,
    .no-print {

        display:none !important;

    }

    body{

        background:#fff;

    }

    .card{

        border:none !important;

        box-shadow:none !important;

    }

}

</style>