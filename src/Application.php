<?php
declare(strict_types=1);

namespace App;

use Cake\Core\Configure;
use Cake\Core\ContainerInterface;
use Cake\Datasource\FactoryLocator;
use Cake\Error\Middleware\ErrorHandlerMiddleware;
use Cake\Http\BaseApplication;
use Cake\Http\Middleware\BodyParserMiddleware;
use Cake\Http\Middleware\CsrfProtectionMiddleware;
use Cake\Http\MiddlewareQueue;
use Cake\ORM\Locator\TableLocator;
use Cake\Routing\Middleware\AssetMiddleware;
use Cake\Routing\Middleware\RoutingMiddleware;

use Authentication\AuthenticationService;
use Authentication\AuthenticationServiceInterface;
use Authentication\AuthenticationServiceProviderInterface;
use Authentication\Middleware\AuthenticationMiddleware;
use Authentication\Identifier\IdentifierInterface;

use Psr\Http\Message\ServerRequestInterface;

class Application extends BaseApplication implements AuthenticationServiceProviderInterface
{
    /**
     * Load all the application configuration and bootstrap logic.
     */
    public function bootstrap(): void
    {
        parent::bootstrap();

        if (PHP_SAPI !== 'cli') {
            // Bake requires this to prevent fallback classes.
            FactoryLocator::add('Table', (new TableLocator())->allowFallbackClass(false));
        }
    }

    /**
     * Setup the middleware queue your application will use.
     */
    public function middleware(MiddlewareQueue $middlewareQueue): MiddlewareQueue
    {
        $middlewareQueue
            // Global error handler
            ->add(new ErrorHandlerMiddleware(Configure::read('Error'), $this))

            // Serve plugin/theme assets
            ->add(new AssetMiddleware([
                'cacheTime' => Configure::read('Asset.cacheTime'),
            ]))

            // Router
            ->add(new RoutingMiddleware($this))

            // Parse JSON/form bodies
            ->add(new BodyParserMiddleware())

            // Authentication should come before CSRF so redirects work cleanly
            ->add(new AuthenticationMiddleware($this))

            // CSRF protection
            ->add(new CsrfProtectionMiddleware([
                'httponly' => true,
            ]));

        return $middlewareQueue;
    }

    /**
     * Register application container services.
     */
    public function services(ContainerInterface $container): void
    {
    }

    /**
     * Configure the Authentication service.
     *
     * Uses the Admins model (which should setTable('admin')) and email+password.
     */
    public function getAuthenticationService(ServerRequestInterface $request): AuthenticationServiceInterface
    {
        $service = new AuthenticationService([
            'unauthenticatedRedirect' => '/login',
            'queryParam' => 'redirect',
        ]);

        // Common field mapping
        $fields = [
            'username' => 'email',
            'password' => 'password',
        ];

        // Session authenticator (no identifier needed)
        $service->loadAuthenticator('Authentication.Session');

        // Form authenticator with identifier config
        $service->loadAuthenticator('Authentication.Form', [
            'fields' => $fields,
            'loginUrl' => '/login',
            'identifier' => [
                'Authentication.Password' => [
                    'fields' => $fields,
                    'resolver' => [
                        'className' => 'Authentication.Orm',
                        'userModel' => 'Admin',
                    ],
                ],
            ],
        ]);

        return $service;
    }


}
