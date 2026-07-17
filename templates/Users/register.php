<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */

$this->assign('title', 'Register');
?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-6 col-md-8">

            <div class="card border-0 shadow-lg">

                <!-- Header -->
                <div class="card-header bg-dark text-white text-center py-4">

                    <div class="mb-3">
                        <i class="bi bi-person-plus-fill display-4 text-warning"></i>
                    </div>

                    <h2 class="fw-bold mb-1">
                        Create Account
                    </h2>

                    <p class="text-light mb-0">
                        Join ModStop and start shopping
                    </p>

                </div>


                <!-- Form Body -->
                <div class="card-body p-4 p-md-5">

                    <?= $this->Form->create($user) ?>


                    <!-- Full Name -->
                    <div class="mb-3">

                        <label
                            for="fullname"
                            class="form-label fw-semibold"
                        >
                            Full Name
                        </label>

                        <?= $this->Form->control(
                            'fullname',
                            [
                                'label' => false,
                                'class' => 'form-control',
                                'placeholder' => 'Enter your full name',
                                'required' => true,
                                'id' => 'fullname'
                            ]
                        ) ?>

                    </div>


                    <!-- Email -->
                    <div class="mb-3">

                        <label
                            for="email"
                            class="form-label fw-semibold"
                        >
                            Email Address
                        </label>

                        <?= $this->Form->control(
                            'email',
                            [
                                'label' => false,
                                'type' => 'email',
                                'class' => 'form-control',
                                'placeholder' => 'Enter your email',
                                'required' => true,
                                'id' => 'email'
                            ]
                        ) ?>

                    </div>


                    <!-- Password -->
                    <div class="mb-3">

                        <label
                            for="password"
                            class="form-label fw-semibold"
                        >
                            Password
                        </label>

                        <?= $this->Form->control(
                            'password',
                            [
                                'label' => false,
                                'type' => 'password',
                                'class' => 'form-control',
                                'placeholder' => 'Minimum 6 characters',
                                'required' => true,
                                'id' => 'password',
                                'autocomplete' => 'new-password'
                            ]
                        ) ?>

                        <div class="form-text">
                            Password must contain at least 6 characters.
                        </div>

                    </div>


                    <!-- Confirm Password -->
                    <div class="mb-3">

                        <label
                            for="confirm-password"
                            class="form-label fw-semibold"
                        >
                            Confirm Password
                        </label>

                        <?= $this->Form->control(
                            'confirm_password',
                            [
                                'label' => false,
                                'type' => 'password',
                                'class' => 'form-control',
                                'placeholder' => 'Enter password again',
                                'required' => true,
                                'id' => 'confirm-password',
                                'autocomplete' => 'new-password'
                            ]
                        ) ?>

                    </div>


                    <!-- Phone -->
                    <div class="mb-3">

                        <label
                            for="phone"
                            class="form-label fw-semibold"
                        >
                            Phone Number
                        </label>

                        <?= $this->Form->control(
                            'phone',
                            [
                                'label' => false,
                                'class' => 'form-control',
                                'placeholder' => 'Example: 0123456789',
                                'id' => 'phone'
                            ]
                        ) ?>

                    </div>


                    <!-- Address -->
                    <div class="mb-4">

                        <label
                            for="address"
                            class="form-label fw-semibold"
                        >
                            Address
                        </label>

                        <?= $this->Form->control(
                            'address',
                            [
                                'label' => false,
                                'type' => 'textarea',
                                'class' => 'form-control',
                                'placeholder' => 'Enter your address',
                                'rows' => 3,
                                'id' => 'address'
                            ]
                        ) ?>

                    </div>


                    <!-- Submit -->
                    <div class="d-grid">

                        <?= $this->Form->button(
                            '<i class="bi bi-person-plus me-2"></i> Create Account',
                            [
                                'class' => 'btn btn-warning btn-lg fw-semibold',
                                'escapeTitle' => false
                            ]
                        ) ?>

                    </div>


                    <?= $this->Form->end() ?>


                    <!-- Divider -->
                    <div class="text-center my-4">

                        <span class="text-muted">
                            Already have an account?
                        </span>

                    </div>


                    <!-- Login -->
                    <div class="d-grid">

                        <?= $this->Html->link(
                            '<i class="bi bi-box-arrow-in-right me-2"></i> Login',
                            [
                                'controller' => 'Users',
                                'action' => 'login'
                            ],
                            [
                                'class' => 'btn btn-outline-dark',
                                'escape' => false
                            ]
                        ) ?>

                    </div>

                </div>


                <!-- Footer -->
                <div class="card-footer bg-light text-center py-3">

                    <?= $this->Html->link(
                        '<i class="bi bi-arrow-left me-2"></i> Back to ModStop',
                        [
                            'controller' => 'Pages',
                            'action' => 'index'
                        ],
                        [
                            'class' => 'text-decoration-none text-dark',
                            'escape' => false
                        ]
                    ) ?>

                </div>

            </div>

        </div>

    </div>

</div>