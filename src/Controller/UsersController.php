<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;

/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{
    /**
     * Public actions.
     *
     * Only login and register
     * can be accessed without authentication.
     *
     * @param \Cake\Event\EventInterface $event Event.
     * @return void
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $this->Authentication->allowUnauthenticated([
            'login',
            'register',
        ]);
    }


   /**
 * =========================================
 * MY ACCOUNT
 * =========================================
 *
 * Display current logged-in user's profile.
 *
 * @return void
 */
public function view()
{
    $identity = $this->request->getAttribute('identity');

if ($identity === null) {
    return $this->redirect(['action' => 'login']);
}

$user = $this->Users->get((int)$identity->get('user_id'));

$this->set(compact('user'));

    /*
     * Get current user's ID.
     */
    $userId = (int)$identity->get('user_id');

    /*
     * Get current user's data.
     */
    $user = $this->Users->get($userId);

    /*
     * Send to template.
     */
    $this->set(compact('user'));
}


    /**
     * Login.
     *
     * role_id = 1
     * -> Admin dashboard
     *
     * role_id = 2
     * -> Customer home page
     *
     * @return \Cake\Http\Response|null|void
     */
    public function login()
    {
        /*
         * Get Authentication service
         * created by AuthenticationMiddleware.
         */
        $authentication = $this->request
            ->getAttribute('authentication');

        /*
         * Safety check.
         */
        if ($authentication === null) {
            $this->Flash->error(
                __('Authentication service is not available.')
            );

            return;
        }

       // Authentication result
        $result = $authentication->getResult();


        /*
         * =========================================
         * ALREADY LOGGED IN
         * =========================================
         *
         * If a logged-in user manually opens
         * the login page, redirect according
         * to their role.
         */
        if (
            !$this->request->is('post') &&
            $result !== null &&
            $result->isValid()
        ) {
            $identity = $this->request
                ->getAttribute('identity');

            return $this->redirectByRole(
                $identity
            );
        }


        /*
         * =========================================
         * LOGIN FORM SUBMITTED
         * =========================================
         */
        if ($this->request->is('post')) {

            /*
             * =====================================
             * LOGIN SUCCESSFUL
             * =====================================
             */
            if (
                $result !== null &&
                $result->isValid()
            ) {
                /*
                 * Get authenticated identity.
                 */
                $identity = $this->request
                    ->getAttribute('identity');

                /*
                 * Safety check.
                 */
                if ($identity === null) {
                    $this->Flash->error(
                        __('Unable to load user identity.')
                    );

                    return;
                }

                /*
                 * Get role ID.
                 */
                $roleId = (int)$identity->get(
                    'role_id'
                );


                /*
                 * =================================
                 * ADMIN LOGIN
                 * =================================
                 */
                if ($roleId === 1) {
                    $this->Flash->success(
                        __(
                            'Login successful. Welcome Admin!'
                        )
                    );

                    return $this->redirect([
                        'controller' => 'Admin',
                        'action' => 'dashboard',
                    ]);
                }


                /*
                 * =================================
                 * CUSTOMER LOGIN
                 * =================================
                 */
                if ($roleId === 2) {
                    $this->Flash->success(
                        __(
                            'Login successful. Welcome to ModStop!'
                        )
                    );

                    return $this->redirect([
                        'controller' => 'Pages',
                        'action' => 'home',
                    ]);
                }


                /*
                 * =================================
                 * UNKNOWN ROLE
                 * =================================
                 */
                $this->Flash->error(
                    __(
                        'Your account role is not recognized.'
                    )
                );

                return $this->redirect([
                    'controller' => 'Pages',
                    'action' => 'index',
                ]);
            }


            /*
             * =====================================
             * LOGIN FAILED
             * =====================================
             */
            $this->Flash->error(
                __('Invalid email or password.')
            );
        }
    }


    /**
     * Redirect authenticated user
     * according to role.
     *
     * @param mixed $identity Authenticated identity.
     * @return \Cake\Http\Response
     */
    private function redirectByRole($identity)
    {
        /*
         * No identity.
         */
        if ($identity === null) {
            return $this->redirect([
                'controller' => 'Pages',
                'action' => 'index',
            ]);
        }

        /*
         * Get role ID.
         */
        $roleId = (int)$identity->get(
            'role_id'
        );


        /*
         * =========================================
         * ADMIN
         * =========================================
         */
        if ($roleId === 1) {
            return $this->redirect([
                'controller' => 'Admin',
                'action' => 'dashboard',
            ]);
        }


        /*
         * =========================================
         * CUSTOMER
         * =========================================
         */
        if ($roleId === 2) {
            return $this->redirect([
                'controller' => 'Pages',
                'action' => 'home',
            ]);
        }


        /*
         * =========================================
         * UNKNOWN ROLE
         * =========================================
         */
        return $this->redirect([
            'controller' => 'Pages',
            'action' => 'index',
        ]);
    }


    /**
     * Logout.
     *
     * Authentication 4.x clearIdentity()
     * requires:
     *
     * - Request
     * - Response
     *
     * @return \Cake\Http\Response|null
     */
    public function logout()
    {
        /*
         * Logout only accepts POST.
         */
        $this->request->allowMethod([
            'post',
        ]);

        /*
         * Get Authentication service.
         */
        $authentication = $this->request
            ->getAttribute('authentication');


        /*
         * Prepare redirect response.
         */
        $response = $this->redirect([
            'controller' => 'Pages',
            'action' => 'index',
        ]);


        /*
         * =========================================
         * CLEAR AUTHENTICATED IDENTITY
         * =========================================
         */
        if ($authentication !== null) {
            $result = $authentication->clearIdentity(
                $this->request,
                $response
            );

            /*
             * Authentication 4.x returns:
             *
             * [
             *     'request' => Request,
             *     'response' => Response
             * ]
             */
            $this->request = $result['request'];

            $response = $result['response'];
        }


        /*
         * Logout message.
         */
        $this->Flash->success(
            __(
                'You have been logged out successfully.'
            )
        );

        return $response;
    }


    /**
     * Customer registration.
     *
     * Public registration always creates:
     *
     * role_id = 2
     *
     * @return \Cake\Http\Response|null|void
     */
    public function register()
    {
        /*
         * Get current identity.
         */
        $identity = $this->request
            ->getAttribute('identity');


        /*
         * =========================================
         * ALREADY LOGGED IN
         * =========================================
         */
        if ($identity !== null) {
            return $this->redirectByRole(
                $identity
            );
        }


        /*
         * Create empty User entity.
         */
        $user = $this->Users
            ->newEmptyEntity();


        /*
         * =========================================
         * REGISTRATION FORM SUBMITTED
         * =========================================
         */
        if ($this->request->is('post')) {

            /*
             * Get submitted form data.
             */
            $data = $this->request
                ->getData();


            /*
             * =====================================
             * SECURITY
             * =====================================
             *
             * Public users cannot choose role_id.
             *
             * This prevents someone manually
             * submitting:
             *
             * role_id = 1
             *
             * and creating an Admin account.
             */
            unset($data['role_id']);


            /*
             * Patch submitted data.
             *
             * IMPORTANT:
             *
             * User::_setPassword()
             * automatically hashes the password.
             */
            $user = $this->Users->patchEntity(
                $user,
                $data
            );


/*
            * Get authenticated user.
            */ 


            /*
             * =====================================
             * SAVE USER
             * =====================================
             */
            if ($this->Users->save($user)) {

                $this->Flash->success(
                    __(
                        'Registration successful. You can now login.'
                    )
                );

                return $this->redirect([
                    'action' => 'login',
                ]);
            }


            /*
             * Registration failed.
             */
            $this->Flash->error(
                __(
                    'Registration failed. Please check the form and try again.'
                )
            );
        }


        /*
         * Send user entity to:
         *
         * templates/Users/register.php
         */
        $this->set(compact('user'));
    }


/**
 * =========================================
 * EDIT MY PROFILE
 * =========================================
 *
 * Customer edits their own profile.
 *
 * @return \Cake\Http\Response|null|void
 */
public function edit()
{
    /*
     * Get logged-in user.
     */
    $identity = $this->request
        ->getAttribute('identity');

   if ($identity === null) {
    return $this->redirect(['action' => 'login']);
}

    /*
     * Current user ID.
     */
    $userId = (int)$identity->get('user_id');

    /*
     * Get current user's data.
     */
    $user = $this->Users->get($userId);

    /*
     * Form submitted.
     */
    if ($this->request->is([
        'patch',
        'post',
        'put'
    ])) {

        $data = $this->request->getData();

        /*
         * Keep old password if empty.
         */
        if (
            empty($data['password'])
        ) {

            unset($data['password']);
        }

        if (
            empty($data['confirm_password'])
        ) {

            unset($data['confirm_password']);
        }

        $user = $this->Users->patchEntity(
            $user,
            $data
        );

        if ($this->Users->save($user)) {

            $this->Flash->success(
                __('Profile updated successfully.')
            );

            return $this->redirect([
                'action' => 'view'
            ]);
        }

        $this->Flash->error(
            __('Unable to update profile.')
        );
    }

    $this->set(compact('user'));
}

/**
 * =========================================
 * DELETE MY ACCOUNT
 * =========================================
 *
 * Delete current logged-in user's account.
 *
 * @return \Cake\Http\Response|null
 */
public function deleteAccount()
{
    $this->request->allowMethod(['post']);

    /*
     * Get logged-in user.
     */
    $identity = $this->request
        ->getAttribute('identity');

   if ($identity === null) {
    return $this->redirect(['action' => 'login']);
}

    $userId = (int)$identity->get('user_id');

    /*
     * Get user.
     */
    $user = $this->Users->get($userId);

    /*
     * Delete account.
     */
    if ($this->Users->delete($user)) {

        $this->Flash->success(
            __('Your account has been deleted successfully.')
        );

    } else {

        $this->Flash->error(
            __('Unable to delete your account.')
        );

        return $this->redirect([
            'action' => 'view'
        ]);
    }

    /*
     * Logout user.
     */
    $this->Authentication->logout();

    return $this->redirect([
        'controller' => 'Pages',
        'action' => 'index'
    ]);
}
}