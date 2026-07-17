<?php
/**
 * My Account
 *
 * @var \App\Model\Entity\User $user
 */

$this->assign('title', 'My Account');
?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow border-0">

                <div class="card-header bg-dark text-white">

                    <h3 class="mb-0">

                        <i class="bi bi-person-circle me-2"></i>

                        My Account

                    </h3>

                </div>

                <div class="card-body">

                    <!-- Avatar -->
                    <div class="text-center mb-4">

                        <i
                            class="bi bi-person-circle"
                            style="font-size:90px;color:#ff6b00;"
                        ></i>

                        <h3 class="mt-3 fw-bold">

                            <?= h($user->fullname) ?>

                        </h3>

                    </div>

                    <table class="table table-bordered">

                        <tr>

                            <th width="30%">Full Name</th>

                            <td><?= h($user->fullname) ?></td>

                        </tr>

                        <tr>

                            <th>Email</th>

                            <td><?= h($user->email) ?></td>

                        </tr>

                        <tr>

                            <th>Phone</th>

                            <td>

                                <?= h($user->phone ?: '-') ?>

                            </td>

                        </tr>

                        <tr>

                            <th>Address</th>

                            <td>

                                <?= nl2br(h($user->address ?: '-')) ?>

                            </td>

                        </tr>

                    </table>

                    <div class="text-center mt-4">

                        <?= $this->Html->link(
                            '<i class="bi bi-pencil-square me-2"></i>Edit Profile',
                            [
                                'controller'=>'Users',
                                'action'=>'edit'
                            ],
                            [
                                'class'=>'btn btn-warning me-2',
                                'escape'=>false
                            ]
                        ) ?>

                        <?= $this->Html->link(
                            '<i class="bi bi-bag-check me-2"></i>My Orders',
                            [
                                'controller'=>'Orders',
                                'action'=>'index'
                            ],
                            [
                                'class'=>'btn btn-dark me-2',
                                'escape'=>false
                            ]
                        ) ?>

                       <?= $this->Form->postButton(
    '<i class="bi bi-trash me-2"></i>Delete Account',
    [
        'action' => 'deleteAccount'
    ],
    [
        'class' => 'btn btn-danger',
        'escapeTitle' => false,
        'id' => 'deleteAccountBtn'
    ]
) ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <?php $this->start('script'); ?>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.querySelector('#deleteAccountBtn').closest('form');

    form.addEventListener('submit', function(e){

        e.preventDefault();

        Swal.fire({

            title: 'Delete Account?',

            text: 'This action cannot be undone.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#dc3545',

            cancelButtonColor: '#6c757d',

            confirmButtonText: 'Yes, Delete',

            cancelButtonText: 'Cancel'

        }).then((result)=>{

            if(result.isConfirmed){

                form.submit();

            }

        });

    });

});

</script>

<?php $this->end(); ?>

</div>