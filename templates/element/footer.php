<?php

$identity = $this->request->getAttribute('identity');

?>

<footer class="bg-dark text-white">

    <div class="container py-4">

        <div class="row">

            <!-- =========================================
                 BRAND
            ========================================== -->

            <div class="col-md-4 mb-4 mb-md-0">

                <h4>ModStop</h4>

                <p>

                    Premium Automotive Spare Parts

                </p>

            </div>


            <!-- =========================================
                 QUICK LINKS
            ========================================== -->

            <div class="col-md-4 mb-4 mb-md-0">

                <h5>Quick Links</h5>

                <ul class="list-unstyled">

                    <li class="mb-2">

                        <?= $this->Html->link(
                            'Home',
                            [
                                'controller' => 'Pages',
                                'action' => 'index'
                            ],
                            [
                                'class' => 'footer-link'
                            ]
                        ) ?>

                    </li>

                    <li class="mb-2">

                        <?= $this->Html->link(
                            'Store',
                            [
                                'controller' => 'Products',
                                'action' => 'index'
                            ],
                            [
                                'class' => 'footer-link'
                            ]
                        ) ?>

                    </li>

                    <?php if ($identity) : ?>

                        <li class="mb-2">

                            <?= $this->Html->link(
                                'My Orders',
                                [
                                    'controller' => 'Orders',
                                    'action' => 'index'
                                ],
                                [
                                    'class' => 'footer-link'
                                ]
                            ) ?>

                        </li>

                        <li class="mb-2">

                            <?= $this->Html->link(
                                'My Account',
                                [
                                    'controller' => 'Users',
                                    'action' => 'view'
                                ],
                                [
                                    'class' => 'footer-link'
                                ]
                            ) ?>

                        </li>

                        <li class="mb-2">

                            <?= $this->Html->link(
                                'Logout',
                                [
                                    'controller' => 'Users',
                                    'action' => 'logout'
                                ],
                                [
                                    'class' => 'footer-link'
                                ]
                            ) ?>

                        </li>

                    <?php else : ?>

                        <li class="mb-2">

                            <?= $this->Html->link(
                                'Login',
                                [
                                    'controller' => 'Users',
                                    'action' => 'login'
                                ],
                                [
                                    'class' => 'footer-link'
                                ]
                            ) ?>

                        </li>

                        <li class="mb-2">

                            <?= $this->Html->link(
                                'Register',
                                [
                                    'controller' => 'Users',
                                    'action' => 'register'
                                ],
                                [
                                    'class' => 'footer-link'
                                ]
                            ) ?>

                        </li>

                    <?php endif; ?>

                </ul>

            </div>


            <!-- =========================================
                 CONTACT
            ========================================== -->

            <div class="col-md-4">

                <h5>Contact</h5>

                <p>

                    Email :
                    info@modstop.com

                </p>

                <p>

                    Phone :
                    +60 12-3456789

                </p>

            </div>

        </div>

        <hr>

        <div class="text-center">

            © <?= date('Y') ?>

            ModStop.

            All Rights Reserved.

        </div>

    </div>

</footer>