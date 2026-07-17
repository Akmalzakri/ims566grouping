<?php
/**
 * Public Landing Page
 *
 * File:
 * templates/Pages/index.php
 */

$this->assign('title', 'Welcome');
?>

<section
    class="
        hero
        d-flex
        align-items-center
        position-relative
        overflow-hidden
    "
>

    <div class="container py-4 py-lg-5">

        <div class="row align-items-center">

            <!-- =========================
                 LEFT CONTENT
            ========================== -->
            <div class="col-lg-6 text-white">

                <!-- Brand Badge -->
                <span
                    class="badge bg-warning text-dark
                           px-3 py-2 mb-4"
                >
                    <i class="bi bi-gear-fill me-2"></i>
                    Premium Automotive Parts
                </span>


                <!-- Main Heading -->
                <h1
                    class="hero-title fw-bold mb-4"
                    style="line-height: 1.1;"
                >
                    Upgrade Your Ride
                    <span class="text-warning">
                        With ModStop
                    </span>
                </h1>


                <!-- Description -->
                <p
                    class="hero-description text-light mb-4"
                    style="max-width: 600px;"
                >
                    Your trusted destination for premium
                    automotive spare parts, performance
                    components and vehicle accessories.
                </p>


                <!-- Features -->
                <div class="row g-3 mb-4 mb-lg-5">

                    <div class="col-md-4">

                        <div class="d-flex align-items-center">

                            <div
                                class="bg-warning text-dark
                                       rounded-circle
                                       d-flex align-items-center
                                       justify-content-center
                                       me-3"
                                style="
                                    width: 45px;
                                    height: 45px;
                                    min-width: 45px;
                                "
                            >
                                <i class="bi bi-shield-check"></i>
                            </div>

                            <span>
                                Quality Parts
                            </span>

                        </div>

                    </div>


                    <div class="col-md-4">

                        <div class="d-flex align-items-center">

                            <div
                                class="bg-warning text-dark
                                       rounded-circle
                                       d-flex align-items-center
                                       justify-content-center
                                       me-3"
                                style="
                                    width: 45px;
                                    height: 45px;
                                    min-width: 45px;
                                "
                            >
                                <i class="bi bi-truck"></i>
                            </div>

                            <span>
                                Fast Delivery
                            </span>

                        </div>

                    </div>


                    <div class="col-md-4">

                        <div class="d-flex align-items-center">

                            <div
                                class="bg-warning text-dark
                                       rounded-circle
                                       d-flex align-items-center
                                       justify-content-center
                                       me-3"
                                style="
                                    width: 45px;
                                    height: 45px;
                                    min-width: 45px;
                                "
                            >
                                <i class="bi bi-lock-fill"></i>
                            </div>

                            <span>
                                Secure Order
                            </span>

                        </div>

                    </div>

                </div>


                <!-- Action Buttons -->
                <div
    class="
        d-flex
        flex-column
        flex-sm-row
        gap-3
    "
>

                    <?= $this->Html->link(
                        '<i class="bi bi-box-arrow-in-right me-2"></i> Login to Continue',
                        [
                            'controller' => 'Users',
                            'action' => 'login'
                        ],
                        [
                            'class' =>
'btn btn-warning btn-lg rounded-pill px-5 fw-semibold shadow',
                            'escape' => false
                        ]
                    ) ?>


                    <?= $this->Html->link(
                        '<i class="bi bi-person-plus me-2"></i> Create Account',
                        [
                            'controller' => 'Users',
                            'action' => 'register'
                        ],
                        [
                           'class' =>
'btn btn-outline-light btn-lg rounded-pill px-5',
                            'escape' => false
                        ]
                    ) ?>

                </div>

            </div>


            <!-- =========================
                 RIGHT VISUAL CARD
            ========================== -->
            <div
    class="
        col-lg-6
        mt-4
        mt-lg-0
    "
>

                <div
                    class="card border-0 shadow-lg"
                    style="
                        background:
                            rgba(255, 255, 255, 0.08);
                        backdrop-filter:
                            blur(12px);
                        border-radius:
                            24px !important;
                    "
                >

                    <div class="card-body p-4 p-lg-5 text-center">

                        <!-- Main Icon -->
                        <div
                            class="d-inline-flex
                                   align-items-center
                                   justify-content-center
                                   bg-warning
                                   rounded-circle
                                   mb-4"
                            style="
                                width: 140px;
                                height: 140px;
                            "
                        >
                            <i
                                class="bi bi-car-front-fill
                                       text-dark"
                                style="font-size: 4rem;"
                            ></i>
                        </div>


                        <h2 class="text-white fw-bold mb-3">
                            Welcome to ModStop
                        </h2>


                        <p class="text-light mb-4">
                            Login to access our complete automotive
                            store, browse categories, manage orders
                            and track your purchases.
                        </p>


                        <!-- Mini Stats -->
                        <div class="row g-3">

                            <div class="col-4">

                                <div
                                    class="p-3 rounded"
                                    style="
                                        background:
                                            rgba(255,255,255,0.08);
                                    "
                                >
                                    <h4 class="text-warning fw-bold mb-1">
                                        100+
                                    </h4>

                                    <small class="text-light">
                                        Products
                                    </small>
                                </div>

                            </div>


                            <div class="col-4">

                                <div
                                    class="p-3 rounded"
                                    style="
                                        background:
                                            rgba(255,255,255,0.08);
                                    "
                                >
                                    <h4 class="text-warning fw-bold mb-1">
                                        10+
                                    </h4>

                                    <small class="text-light">
                                        Categories
                                    </small>
                                </div>

                            </div>


                            <div class="col-4">

                                <div
                                    class="p-3 rounded"
                                    style="
                                        background:
                                            rgba(255,255,255,0.08);
                                    "
                                >
                                    <h4 class="text-warning fw-bold mb-1">
                                        24/7
                                    </h4>

                                    <small class="text-light">
                                        Access
                                    </small>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>