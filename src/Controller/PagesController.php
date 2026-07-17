<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Exception\NotFoundException;
use Cake\View\Exception\MissingTemplateException;

/**
 * Pages Controller
 */
class PagesController extends AppController
{
    /**
     * Before filter.
     *
     * Public:
     * - index
     *
     * Protected:
     * - home
     * - display
     *
     * @param \Cake\Event\EventInterface $event Event.
     * @return void
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        /*
         * Only public landing page
         * can be accessed without login.
         */
        $this->Authentication->allowUnauthenticated([
            'index'
        ]);
    }


    /**
     * Public Landing Page
     *
     * URL:
     * localhost/modstop_db/
     *
     * Guest:
     * - Show templates/Pages/index.php
     *
     * Logged-in user:
     * - Redirect to /home
     *
     * @return \Cake\Http\Response|null|void
     */
    public function index()
    {
        /*
         * Get current identity.
         */
        $identity = $this->request
            ->getAttribute('identity');

        /*
         * Logged-in users do not need
         * to see the public landing page.
         */
        if ($identity !== null) {
            return $this->redirect([
                'controller' => 'Pages',
                'action' => 'home'
            ]);
        }

        /*
         * Guest:
         * automatically render
         * templates/Pages/index.php
         */
    }


    /**
     * Protected Home Page
     *
     * URL:
     * localhost/modstop_db/home
     *
     * @return \Cake\Http\Response|null|void
     */
    public function home()
    {
        /*
         * Get current logged-in identity.
         */
        $identity = $this->request
            ->getAttribute('identity');

        /*
         * Extra safety check.
         */
        if ($identity === null) {

            $this->Flash->error(
                __('Please login first to access the Home page.')
            );

            return $this->redirect([
                'controller' => 'Users',
                'action' => 'login'
            ]);
        }

        /*
         * Homepage is now standalone.
         *
         * No need to query:
         * - Categories
         * - Featured Products
         *
         * because templates/Pages/home.php
         * no longer displays those dynamic sections.
         */
        $this->set(compact(
            'identity'
        ));
    }


    /**
     * Static Page Display Method
     *
     * Example:
     * /pages/about
     *
     * Protected by default.
     *
     * @param string ...$path Page path.
     * @return \Cake\Http\Response|null|void
     */
    public function display(string ...$path)
    {
        /*
         * No page path supplied.
         */
        if (!$path) {
            return $this->redirect([
                'action' => 'index'
            ]);
        }

        /*
         * Prevent path traversal.
         */
        if (
            in_array('..', $path, true) ||
            in_array('.', $path, true)
        ) {
            throw new NotFoundException();
        }

        /*
         * Set page variables.
         */
        $page = $path[0] ?? null;
        $subpage = $path[1] ?? null;

        $this->set(compact(
            'page',
            'subpage'
        ));

        /*
         * Render static template.
         */
        try {

            return $this->render(
                implode('/', $path)
            );

        } catch (MissingTemplateException $exception) {

            /*
             * Development:
             * show original error.
             */
            if (
                $this->getRequest()
                    ->getAttribute('environment') === 'development'
            ) {
                throw $exception;
            }

            /*
             * Production:
             * return 404.
             */
            throw new NotFoundException();
        }
    }
}