<?php
/**
 * My Orders
 *
 * Variables:
 * - $orders
 */

$this->assign('title', 'My Orders');

?>

<div class="container py-4">

    <div class="row mb-4">

        <div class="col">

            <h2 class="fw-bold">

                <i class="bi bi-bag-check-fill me-2"></i>

                My Orders

            </h2>

        </div>

    </div>

<?php if ($orders->isEmpty()) : ?>

    <div class="card shadow-sm">

        <div class="card-body text-center py-5">

            <i
                class="bi bi-bag-x"
                style="font-size:60px;"
            ></i>

            <h4 class="mt-3">

                No Orders Yet

            </h4>

            <p class="text-muted">

                Start shopping and place your first order.

            </p>

            <?= $this->Html->link(
                'Go To Store',
                [
                    'controller'=>'Products',
                    'action'=>'index'
                ],
                [
                    'class'=>'btn btn-primary'
                ]
            ) ?>

        </div>

    </div>

<?php else : ?>
    <?php foreach ($orders as $order) : ?>

<div class="card shadow-sm mb-4">

    <div class="card-body">

        <div class="row align-items-center">

            <div class="col-lg-3">

                <h5 class="fw-bold">

                    Order #<?= h($order->order_id) ?>

                </h5>

                <div class="text-muted">

                    <?= $order->order_date
                        ? $order->order_date->format(
                            'd M Y h:i A'
                        )
                        : '-'
                    ?>

                </div>

            </div>

            <div class="col-lg-3">
                                <?php

                /*
                 * Order Status Badge
                 */
                $badge = 'secondary';

                switch (strtolower((string)$order->status)) {

                    case 'pending':
                        $badge = 'warning';
                        break;

                    case 'processing':
                        $badge = 'primary';
                        break;

                    case 'shipped':
                        $badge = 'info';
                        break;

                    case 'completed':
                    case 'delivered':
                        $badge = 'success';
                        break;

                    case 'cancelled':
                        $badge = 'danger';
                        break;
                }

                ?>

                <span class="badge bg-<?= h($badge) ?> fs-6">

                    <?= h($order->status ?? 'Pending') ?>

                </span>

            </div>

            <div class="col-lg-3">

                <h5 class="text-success fw-bold">

                    RM <?= number_format(
                        (float)$order->total_price,
                        2
                    ) ?>

                </h5>

            </div>

            <div class="col-lg-3 text-lg-end mt-3 mt-lg-0">

    <?= $this->Html->link(
        '<i class="bi bi-eye-fill me-2"></i>View Details',
        [
            'controller' => 'Orders',
            'action' => 'view',
            $order->order_id,
        ],
        [
            'class' => 'btn btn-dark btn-sm',
            'escape' => false,
        ]
    ) ?>

    <?= $this->Html->link(
        '<i class="bi bi-receipt me-2"></i>Receipt',
        [
            'controller' => 'Orders',
            'action' => 'receipt',
            $order->order_id,
        ],
        [
            'class' => 'btn btn-success btn-sm ms-2',
            'escape' => false,
        ]
    ) ?>

</div>

        </div>

    </div>

</div>

<?php endforeach; ?>
<?php if ($this->Paginator->total() > 1) : ?>

<div class="d-flex justify-content-center mt-4">

    <ul class="pagination">

        <?= $this->Paginator->first('<<') ?>
        <?= $this->Paginator->prev('<') ?>
        <?= $this->Paginator->numbers() ?>
        <?= $this->Paginator->next('>') ?>
        <?= $this->Paginator->last('>>') ?>

    </ul>

</div>

<?php endif; ?>

<?php endif; ?>

</div>