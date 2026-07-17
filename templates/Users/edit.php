<?php
/**
 * Edit My Profile
 *
 * @var \App\Model\Entity\User $user
 */

$this->assign('title', 'Edit Profile');
?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow border-0">

                <div class="card-header bg-warning">

                    <h3 class="mb-0">

                        <i class="bi bi-pencil-square me-2"></i>

                        Edit Profile

                    </h3>

                </div>

                <div class="card-body p-4">

                    <?= $this->Form->create($user) ?>

                    <div class="mb-3">

                        <?= $this->Form->control(
                            'fullname',
                            [
                                'label' => 'Full Name',
                                'class' => 'form-control'
                            ]
                        ) ?>

                    </div>

                    <div class="mb-3">

                        <?= $this->Form->control(
                            'email',
                            [
                                'label' => 'Email Address',
                                'class' => 'form-control'
                            ]
                        ) ?>

                    </div>

                    <div class="mb-3">

                        <?= $this->Form->control(
                            'phone',
                            [
                                'label' => 'Phone Number',
                                'class' => 'form-control'
                            ]
                        ) ?>

                    </div>

                    <div class="mb-3">

                        <?= $this->Form->control(
                            'address',
                            [
                                'type' => 'textarea',
                                'rows' => 4,
                                'label' => 'Address',
                                'class' => 'form-control'
                            ]
                        ) ?>

                    </div>

                    <hr>

                    <h5 class="mb-3">

                        Change Password (Optional)

                    </h5>

                    <div class="mb-3">

                        <?= $this->Form->control(
                            'password',
                            [
                                'type' => 'password',
                                'required' => false,
                                'value' => '',
                                'label' => 'New Password',
                                'class' => 'form-control',
                                'placeholder' => 'Leave blank to keep current password'
                            ]
                        ) ?>

                    </div>

                    <div class="mb-4">

                        <?= $this->Form->control(
                            'confirm_password',
                            [
                                'type' => 'password',
                                'required' => false,
                                'value' => '',
                                'label' => 'Confirm New Password',
                                'class' => 'form-control'
                            ]
                        ) ?>

                    </div>

                    <div class="text-center">

                        <?= $this->Html->link(
                            '<i class="bi bi-arrow-left me-2"></i>Cancel',
                            [
                                'action' => 'view'
                            ],
                            [
                                'class' => 'btn btn-secondary me-2',
                                'escape' => false
                            ]
                        ) ?>

                        <?= $this->Form->button(
                            '<i class="bi bi-check-circle me-2"></i>Save Changes',
                            [
                                'class' => 'btn btn-success',
                                'escapeTitle' => false
                            ]
                        ) ?>

                    </div>

                    <?= $this->Form->end() ?>

                </div>

            </div>

        </div>

    </div>

</div>