<?php
declare(strict_types=1);

namespace App;

use App\Middleware\HostHeaderMiddleware;
use Authentication\AuthenticationService;
use Authentication\AuthenticationServiceInterface;
use Authentication\AuthenticationServiceProviderInterface;
use Authentication\Identifier\PasswordIdentifier;
use Authentication\Middleware\AuthenticationMiddleware;
use Cake\Core\Configure;
use Cake\Core\ContainerInterface;
use Cake\Datasource\FactoryLocator;
use Cake\Error\Middleware\ErrorHandlerMiddleware;
use Cake\Event\EventManagerInterface;
use Cake\Http\BaseApplication;
use Cake\Http\Middleware\BodyParserMiddleware;
use Cake\Http\Middleware\CsrfProtectionMiddleware;
use Cake\Http\MiddlewareQueue;
use Cake\ORM\Locator\TableLocator;
use Cake\Routing\Middleware\AssetMiddleware;
use Cake\Routing\Middleware\RoutingMiddleware;
use Psr\Http\Message\ServerRequestInterface;

class Application extends BaseApplication
    implements AuthenticationServiceProviderInterface
{
    public function bootstrap(): void
    {
        parent::bootstrap();

        $this->addPlugin('Authentication');

        FactoryLocator::add(
            'Table',
            (new TableLocator())
                ->allowFallbackClass(true)
        );
    }

    public function middleware(
        MiddlewareQueue $middlewareQueue
    ): MiddlewareQueue {
        $middlewareQueue
            ->add(
                new ErrorHandlerMiddleware(
                    Configure::read('Error'),
                    $this
                )
            )
            ->add(
                new HostHeaderMiddleware()
            )
            ->add(
                new AssetMiddleware([
                    'cacheTime' =>
                        Configure::read('Asset.cacheTime'),
                ])
            )
            ->add(
                new RoutingMiddleware($this)
            )
            ->add(
                new BodyParserMiddleware()
            )
            ->add(
                new AuthenticationMiddleware($this)
            )
            ->add(
                new CsrfProtectionMiddleware([
                    'httponly' => true,
                ])
            );

        return $middlewareQueue;
    }

    public function getAuthenticationService(
        ServerRequestInterface $request
    ): AuthenticationServiceInterface {
        $service = new AuthenticationService([
            'unauthenticatedRedirect' =>
                '/modstop_db/login',

            'queryParam' =>
                'redirect',
        ]);

        $fields = [
            PasswordIdentifier::CREDENTIAL_USERNAME =>
                'email',

            PasswordIdentifier::CREDENTIAL_PASSWORD =>
                'password',
        ];

        /*
         * Read existing login session first.
         */
        $service->loadAuthenticator(
            'Authentication.Session'
        );

        /*
         * Process login form.
         */
        $service->loadAuthenticator(
            'Authentication.Form',
            [
                'urlChecker' =>
                    'Authentication.String',

                'loginUrl' =>
                    '/modstop_db/login',

                'fields' =>
                    $fields,

                'identifier' => [
                    'className' =>
                        'Authentication.Password',

                    'fields' =>
                        $fields,

                    'resolver' => [
                        'className' =>
                            'Authentication.Orm',

                        'userModel' =>
                            'Users',
                    ],
                ],
            ]
        );

        return $service;
    }

    public function services(
        ContainerInterface $container
    ): void {
    }

    public function events(
        EventManagerInterface $eventManager
    ): EventManagerInterface {
        return $eventManager;
    }
}