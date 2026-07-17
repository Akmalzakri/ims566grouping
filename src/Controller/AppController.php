<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Event\EventInterface;

/**
 * Application Controller
 *
 * Base controller for all application controllers.
 */
class AppController extends Controller
{
    /**
     * Initialization hook method.
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        /*
         * =========================================
         * FLASH COMPONENT
         * =========================================
         *
         * Used for success/error messages.
         */
        $this->loadComponent('Flash');

        /*
         * =========================================
         * AUTHENTICATION COMPONENT
         * =========================================
         *
         * Provides:
         * $this->Authentication
         *
         * By default, actions require authentication
         * unless explicitly allowed in each controller.
         */
        $this->loadComponent(
            'Authentication.Authentication'
        );
    }


    /**
     * Before filter hook.
     *
     * IMPORTANT:
     * Do not globally allow actions here.
     *
     * Public actions will be configured inside
     * their own controllers.
     *
     * @param \Cake\Event\EventInterface $event Event.
     * @return void
     */
    public function beforeFilter(
        EventInterface $event
    ): void {
        parent::beforeFilter($event);

        /*
         * Intentionally empty.
         *
         * We DO NOT use:
         *
         * $this->Authentication->allowUnauthenticated([
         *     'index',
         *     'view'
         * ]);
         *
         * because that would make every controller's
         * index/view action public.
         */
    }
}