<?php
/**
 * Routes configuration.
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
 *
 * It's loaded within the context of `Application::routes()` method which
 * receives a `RouteBuilder` instance `$routes` as method argument.
 *
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

/*
 * This file is loaded in the context of the `Application` class.
 * So you can use `$this` to reference the application class instance
 * if required.
 */
return function (RouteBuilder $routes): void {
    /*
     * The default class to use for all routes
     *
     * The following route classes are supplied with CakePHP and are appropriate
     * to set as the default:
     *
     * - Route
     * - InflectedRoute
     * - DashedRoute
     *
     * If no call is made to `Router::defaultRouteClass()`, the class used is
     * `Route` (`Cake\Routing\Route\Route`)
     *
     * Note that `Route` does not do any inflections on URLs which will result in
     * inconsistently cased URLs when used with `{plugin}`, `{controller}` and
     * `{action}` markers.
     */
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        /*
         * Here, we are connecting '/' (base path) to a controller called 'Pages',
         * its action called 'display', and we pass a param to select the view file
         * to use (in this case, templates/Pages/home.php)...
         */
        $builder->connect('/', ['controller' => 'Homepage', 'action' => 'index']);

        $builder->connect('/inquirypage', [
            'controller' => 'InquiryPage',
            'action' => 'index'
        ]);

        /*
         * ...and connect the rest of 'Pages' controller's URLs.
         */
        // Map `/login` to the Admin login action
        $builder->connect('/login', [
            'prefix' => 'Admin',
            'controller' => 'Admin',
            'action' => 'login',
        ]);

        // Map `/logout` too (optional, good practice)
        $builder->connect('/logout', [
            'prefix' => 'Admin',
            'controller' => 'Admin',
            'action' => 'logout',
        ]);


        $builder->prefix('Admin', function (\Cake\Routing\RouteBuilder $routes): void {
        
            // Auth
            $routes->connect('/login',  ['controller' => 'Admin', 'action' => 'login']);
            $routes->connect('/logout', ['controller' => 'Admin', 'action' => 'logout']);
        
            // Dashboard
            $routes->connect('/', ['controller' => 'Admin', 'action' => 'index']);
        
            // Password flows (legacy)
            $routes->connect('/forgot-password', ['controller' => 'Admin', 'action' => 'forgotPassword']);
            $routes->connect(
                '/reset-password/{token}',
                ['controller' => 'Admin', 'action' => 'resetPassword'],
                ['pass' => ['token']]
            );
        
            // Registration
            $routes->connect('/register', ['controller' => 'Admin', 'action' => 'register']);
        
            // User management
            $routes->connect('/users',           ['controller' => 'AdminUsers', 'action' => 'index']);
            $routes->connect('/users/add',       ['controller' => 'AdminUsers', 'action' => 'add']);
            $routes->connect(
                '/users/edit/{id}',
                ['controller' => 'AdminUsers', 'action' => 'edit'],
                ['pass' => ['id'], 'id' => '\d+']
            );
            // $routes->connect(
            //     '/users/password/{id}',
            //     ['controller' => 'AdminUsers', 'action' => 'password'],
            //     ['pass' => ['id'], 'id' => '\d+']
            // );
            $routes->connect(
                '/users/delete/{id}',
                ['controller' => 'AdminUsers', 'action' => 'delete'],
                ['pass' => ['id'], 'id' => '\d+']
            );
        
            $routes->connect('/users/request-reset', ['controller' => 'AdminUsers', 'action' => 'requestReset']
            );
            $routes->connect(
                '/users/reset/{token}',
                ['controller' => 'AdminUsers', 'action' => 'reset'],
                ['pass' => ['token']]
            );
        
            $routes->fallbacks();
        });
        
        /*
         * Connect catchall routes for all controllers.
         *
         * The `fallbacks` method is a shortcut for
         *
         * ```
         * $builder->connect('/{controller}', ['action' => 'index']);
         * $builder->connect('/{controller}/{action}/*', []);
         * ```
         *
         * It is NOT recommended to use fallback routes after your initial prototyping phase!
         * See https://book.cakephp.org/5/en/development/routing.html#fallbacks-method for more information
         */
        $builder->fallbacks();
    });

    /*
     * If you need a different set of middleware or none at all,
     * open new scope and define routes there.
     *
     * ```
     * $routes->scope('/api', function (RouteBuilder $builder): void {
     *     // No $builder->applyMiddleware() here.
     *
     *     // Parse specified extensions from URLs
     *     // $builder->setExtensions(['json', 'xml']);
     *
     *     // Connect API actions here.
     * });
     * ```
     */
};
