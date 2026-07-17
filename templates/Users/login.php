<?php
/**
 * @var \App\View\AppView $this
 */

$this->assign('title', 'Login');
?>

<section class="py-5 bg-light">

    <div class="container py-4">

        <div class="row justify-content-center">

            <div class="col-xl-5 col-lg-6 col-md-8">

                <div class="card border-0 shadow-lg">

                    <div class="card-body p-4 p-md-5">

                        <!-- Header -->
                        <div class="text-center mb-4">

                            <div
                                class="d-inline-flex
                                       align-items-center
                                       justify-content-center
                                       bg-warning
                                       rounded-circle
                                       mb-3"
                                style="
                                    width: 80px;
                                    height: 80px;
                                "
                            >
                                <i
                                    class="bi bi-person-lock
                                           fs-1
                                           text-dark"
                                ></i>
                            </div>

                            <h2 class="fw-bold mb-2">
                                Welcome Back
                            </h2>

                            <p class="text-muted mb-0">
                                Login to your ModStop account.
                            </p>

                        </div>


                        <!-- Login Form -->
                        <?= $this->Form->create(
    null,
    [
        'url' => [
            '_name' => 'login'
        ]
    ]
) ?>


                        <!-- Email -->
                        <div class="mb-3">

                            <label
                                for="email"
                                class="form-label fw-semibold"
                            >
                                Email Address
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-envelope"></i>
                                </span>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    class="form-control"
                                    placeholder="Enter your email"
                                    value="<?= h(
                                        $this->request
                                            ->getData('email', '')
                                    ) ?>"
                                    required
                                    autocomplete="email"
                                >

                            </div>

                        </div>


                        <!-- Password -->
                        <div class="mb-4">

                            <label
                                for="password"
                                class="form-label fw-semibold"
                            >
                                Password
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control"
                                    placeholder="Enter your password"
                                    required
                                    autocomplete="current-password"
                                >

                            </div>

                        </div>


                        <!-- Login Button -->
                        <div class="d-grid mb-4">

                            <button
                                type="submit"
                                class="btn btn-warning btn-lg fw-semibold"
                            >
                                <i class="bi bi-box-arrow-in-right me-2"></i>
                                Login
                            </button>

                        </div>


                        <?= $this->Form->end() ?>


                        <!-- Register Link -->
                        <div class="text-center">

                            <p class="text-muted mb-2">
                                Don't have an account?
                            </p>

                            <?= $this->Html->link(
                                '<i class="bi bi-person-plus me-1"></i> Create Account',
                                [
                                    'controller' => 'Users',
                                    'action' => 'register'
                                ],
                                [
                                    'class' => 'btn btn-outline-dark',
                                    'escape' => false
                                ]
                            ) ?>

                        </div>

                    </div>

                </div>


                <!-- Back Home -->
                <div class="text-center mt-4">

                    <?= $this->Html->link(
                        '<i class="bi bi-arrow-left me-1"></i> Back to Home',
                        '/',
                        [
                            'class' => 'text-decoration-none text-dark',
                            'escape' => false
                        ]
                    ) ?>

                </div>

            </div>

        </div>

    </div>

</section>