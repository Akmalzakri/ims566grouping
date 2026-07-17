<?php
/**
 * ModStop Home Page
 *
 * File:
 * templates/Pages/home.php
 *
 * @var \App\View\AppView $this
 */

$this->assign('title', 'Home');
?>


<!-- ==================================================
     HERO SECTION
================================================== -->
<section class="hero">

    <div class="container">

        <div class="row align-items-center">

            <!-- HERO CONTENT -->
            <div class="col-lg-6">

                <span
                    class="
                        badge
                        bg-warning
                        text-dark
                        mb-3
                        px-3
                        py-2
                    "
                >
                    <i class="bi bi-tools me-1"></i>
                    Automotive Spare Parts Store
                </span>

                <h1 class="display-4 fw-bold mb-4">

                    Find the Right Parts
                    <br>
                    for Your Vehicle

                </h1>

                <p class="lead text-light mb-4">

                    Browse quality automotive spare parts,
                    compare available products, check stock,
                    and find suitable components for your vehicle.

                </p>

                <!-- ONLY ONE HERO BUTTON -->
                <?= $this->Html->link(
                    '<i class="bi bi-shop me-2"></i> Shop Now',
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


<!-- ==================================================
     ABOUT MODSTOP + FEATURES
================================================== -->
<section class="py-5 bg-light">

    <div class="container py-4">

        <div class="row align-items-center g-5">

            <!-- ABOUT CONTENT -->
            <div class="col-lg-7">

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
                    <i class="bi bi-info-circle me-1"></i>
                    About ModStop
                </span>

                <h2 class="fw-bold mb-3">

                    Simple Automotive
                    Parts Shopping

                </h2>

                <p class="text-muted mb-3">

                    ModStop helps customers browse automotive
                    spare parts through a simple and organized
                    online store.

                </p>

                <p class="text-muted mb-0">

                    Search available products, filter items by
                    category, check stock availability, view prices,
                    and read detailed product information before
                    making your selection.

                </p>

            </div>


            <!-- FEATURE CARDS -->
            <div class="col-lg-6">

                <div class="row g-3">


                    <!-- FEATURE 1 -->
                    <div class="col-sm-6">

                        <div class="card border-0 shadow-sm h-100">

                            <div class="card-body p-4">

                                <i
                                    class="
                                        bi
                                        bi-search
                                        fs-1
                                        text-warning
                                    "
                                ></i>

                                <h5 class="fw-bold mt-3">
                                    Easy Search
                                </h5>

                                <p class="text-muted mb-0">

                                    Search automotive products
                                    quickly by product name
                                    or description.

                                </p>

                            </div>

                        </div>

                    </div>


                    <!-- FEATURE 2 -->
                    <div class="col-sm-6">

                        <div class="card border-0 shadow-sm h-100">

                            <div class="card-body p-4">

                                <i
                                    class="
                                        bi
                                        bi-funnel
                                        fs-1
                                        text-warning
                                    "
                                ></i>

                                <h5 class="fw-bold mt-3">
                                    Category Filter
                                </h5>

                                <p class="text-muted mb-0">

                                    Filter available products
                                    by automotive category
                                    directly in the Store.

                                </p>

                            </div>

                        </div>

                    </div>


                    <!-- FEATURE 3 -->
                    <div class="col-sm-6">

                        <div class="card border-0 shadow-sm h-100">

                            <div class="card-body p-4">

                                <i
                                    class="
                                        bi
                                        bi-box-seam
                                        fs-1
                                        text-warning
                                    "
                                ></i>

                                <h5 class="fw-bold mt-3">
                                    Stock Information
                                </h5>

                                <p class="text-muted mb-0">

                                    Check current product
                                    availability before
                                    selecting spare parts.

                                </p>

                            </div>

                        </div>

                    </div>


                    <!-- FEATURE 4 -->
                    <div class="col-sm-6">

                        <div class="card border-0 shadow-sm h-100">

                            <div class="card-body p-4">

                                <i
                                    class="
                                        bi
                                        bi-card-text
                                        fs-1
                                        text-warning
                                    "
                                ></i>

                                <h5 class="fw-bold mt-3">
                                    Product Details
                                </h5>

                                <p class="text-muted mb-0">

                                    View descriptions, prices,
                                    categories and availability
                                    information clearly.

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ==================================================
     HOW MODSTOP WORKS
================================================== -->
<section class="py-5">

    <div class="container py-4">

        <!-- SECTION HEADER -->
        <div class="text-center mb-5">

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
                <i class="bi bi-signpost-split me-1"></i>
                Simple Shopping Process
            </span>

            <h2 class="fw-bold">
                How ModStop Works
            </h2>

            <p class="text-muted mb-0">

                Find suitable automotive parts
                in three simple steps.

            </p>

        </div>


        <div class="row g-4">


            <!-- STEP 1 -->
            <div class="col-lg-4">

                <div
                    class="
                        card
                        border-0
                        shadow-sm
                        h-100
                        text-center
                    "
                >

                    <div class="card-body p-5">

                        <div
                            class="
                                d-inline-flex
                                align-items-center
                                justify-content-center
                                bg-warning
                                rounded-circle
                                mb-4
                            "
                            style="
                                width: 80px;
                                height: 80px;
                            "
                        >
                            <span class="fs-2 fw-bold">
                                1
                            </span>
                        </div>

                        <h4 class="fw-bold">
                            Browse Products
                        </h4>

                        <p class="text-muted mb-0">

                            Explore available automotive
                            spare parts from the
                            organized Store page.

                        </p>

                    </div>

                </div>

            </div>


            <!-- STEP 2 -->
            <div class="col-lg-4">

                <div
                    class="
                        card
                        border-0
                        shadow-sm
                        h-100
                        text-center
                    "
                >

                    <div class="card-body p-5">

                        <div
                            class="
                                d-inline-flex
                                align-items-center
                                justify-content-center
                                bg-warning
                                rounded-circle
                                mb-4
                            "
                            style="
                                width: 80px;
                                height: 80px;
                            "
                        >
                            <span class="fs-2 fw-bold">
                                2
                            </span>
                        </div>

                        <h4 class="fw-bold">
                            Search or Filter
                        </h4>

                        <p class="text-muted mb-0">

                            Search for specific products
                            or narrow down results
                            using category filters.

                        </p>

                    </div>

                </div>

            </div>


            <!-- STEP 3 -->
            <div class="col-lg-4">

                <div
                    class="
                        card
                        border-0
                        shadow-sm
                        h-100
                        text-center
                    "
                >

                    <div class="card-body p-5">

                        <div
                            class="
                                d-inline-flex
                                align-items-center
                                justify-content-center
                                bg-warning
                                rounded-circle
                                mb-4
                            "
                            style="
                                width: 80px;
                                height: 80px;
                            "
                        >
                            <span class="fs-2 fw-bold">
                                3
                            </span>
                        </div>

                        <h4 class="fw-bold">
                            View Details
                        </h4>

                        <p class="text-muted mb-0">

                            Review the selected product's
                            price, stock availability
                            and detailed information.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ==================================================
     WHY CHOOSE MODSTOP
================================================== -->
<section class="py-5 bg-dark text-white">

    <div class="container py-4">

        <!-- SECTION HEADER -->
        <div class="text-center mb-5">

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
                <i class="bi bi-stars me-1"></i>
                Why ModStop?
            </span>

            <h2 class="fw-bold">

                A Better Way to Browse
                Automotive Parts

            </h2>

            <p class="text-light opacity-75 mb-0">

                Simple navigation, useful filters
                and clear product information.

            </p>

        </div>


        <div class="row g-4 text-center">


            <!-- BENEFIT 1 -->
            <div class="col-lg-4 col-md-6">

                <div class="p-4">

                    <i
                        class="
                            bi
                            bi-box-seam
                            display-4
                            text-warning
                        "
                    ></i>

                    <h4 class="fw-bold mt-3">
                        Organized Products
                    </h4>

                    <p class="text-light opacity-75 mb-0">

                        Browse available automotive
                        spare parts from one clear
                        and organized Store page.

                    </p>

                </div>

            </div>


            <!-- BENEFIT 2 -->
            <div class="col-lg-4 col-md-6">

                <div class="p-4">

                    <i
                        class="
                            bi
                            bi-funnel
                            display-4
                            text-warning
                        "
                    ></i>

                    <h4 class="fw-bold mt-3">
                        Smart Filtering
                    </h4>

                    <p class="text-light opacity-75 mb-0">

                        Narrow down products quickly
                        using category filters
                        based on your needs.

                    </p>

                </div>

            </div>


            <!-- BENEFIT 3 -->
            <div class="col-lg-4 col-md-6">

                <div class="p-4">

                    <i
                        class="
                            bi
                            bi-eye
                            display-4
                            text-warning
                        "
                    ></i>

                    <h4 class="fw-bold mt-3">
                        Clear Information
                    </h4>

                    <p class="text-light opacity-75 mb-0">

                        Review prices, stock levels,
                        categories and product
                        descriptions clearly.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ==================================================
     FINAL CALL TO ACTION
================================================== -->
<section class="py-5 bg-warning">

    <div class="container py-4">

        <div class="row align-items-center">

            <!-- CTA TEXT -->
            <div class="col-lg-8">

                <h2 class="fw-bold mb-2">

                    Ready to Find the Right Parts?

                </h2>

                <p class="mb-0">

                    Browse available automotive spare parts
                    and use category filters to find
                    suitable products faster.

                </p>

            </div>


            <!-- SECOND AND FINAL STORE BUTTON -->
            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">

                <?= $this->Html->link(
                    '<i class="bi bi-box-seam me-2"></i> Browse Products',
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