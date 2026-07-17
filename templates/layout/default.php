<?php
/**
 * @var \App\View\AppView $this
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <?= $this->Html->charset() ?>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= $this->fetch('title') ?> | ModStop
    </title>

    <?= $this->Html->meta('icon') ?>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<!-- SweetAlert2 -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?= $this->Html->css('style') ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>

</head>

<body class="d-flex flex-column min-vh-100">

    <?= $this->element('navbar') ?>

    <main class="flex-grow-1">

        <?= $this->Flash->render() ?>

        <?= $this->fetch('content') ?>

    </main>

    <?= $this->element('footer') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <?= $this->fetch('script') ?>
<style>

.swal2-popup.modstop-toast{

    font-size:15px;

    font-weight:600;

}

.swal2-title{

    margin:0 !important;

}

.swal2-icon{

    margin-right:8px;

}

</style>

</body>

</html>