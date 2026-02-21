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
        //$builder->connect('/', ['controller' => 'Pages', 'action' => 'index']);
        //$builder->connect('/pages/*', 'Pages::display');
        $builder->connect('/', ['controller' => 'Pages', 'action' => 'index']);
        $builder->connect('/launch', ['controller' => 'Pages', 'action' => 'launch']);
        $builder->connect('/register/*', ['controller' => 'Pages', 'action' => 'register']);
        $builder->connect('/aboutus', ['controller' => 'Pages', 'action' => 'aboutus']);
        /* Parichay Patra START */
        $builder->connect('/parichaypatra', ['controller' => 'Parichaypatra', 'action' => 'index']);
        $builder->connect('/parichay-online-registration', ['controller' => 'Users', 'action' => 'registerMember']);
        $builder->connect('/family-members', ['controller' => 'Users', 'action' => 'familyMembers']);
        $builder->connect('/add-family-member', ['controller' => 'Users', 'action' => 'addFamilyMember']);
        $builder->connect('/add-photo-family-member', ['controller' => 'Users', 'action' => 'addPhotoFamilyMember']);

        /* Parichay Patra END */
        $builder->connect('/maharaja-paliwaal', ['controller' => 'Pages', 'action' => 'aboutmaharaja']);
        $builder->connect('/gotra-details', ['controller' => 'Pages', 'action' => 'gotras']);
        $builder->connect('/aarti', ['controller' => 'Pages', 'action' => 'aarti']);
        $builder->connect('/disinguished-paliwaal', ['controller' => 'Pages', 'action' => 'disinguishedpaliwaal']);
        $builder->connect('/head-office', ['controller' => 'Pages', 'action' => 'headoffice']);
        $builder->connect('/advisory-committee', ['controller' => 'Pages', 'action' => 'advisorycommittee']);
        $builder->connect('/all-presidents', ['controller' => 'Pages', 'action' => 'allpresidents']);
        $builder->connect('/varshik-ahwal', ['controller' => 'Pages', 'action' => 'varshikahwal']);
        $builder->connect('/sanvidhan', ['controller' => 'Pages', 'action' => 'sanvidhan']);
        $builder->connect('/block-members', ['controller' => 'Pages', 'action' => 'blockmembers']);
        $builder->connect('/our-coordinators', ['controller' => 'Pages', 'action' => 'ourcoordinators']);
        $builder->connect('/about-parichay-sammelan', ['controller' => 'Pages', 'action' => 'aboutparichaysammelan']);
        $builder->connect('/parichay-sammelan-photo-gallery', ['controller' => 'Pages', 'action' => 'parichaysammelangallery']);
        $builder->connect('/photos', ['controller' => 'Pages', 'action' => 'photos']);
        $builder->connect('/videos', ['controller' => 'Pages', 'action' => 'videos']);
        $builder->connect('/media-news', ['controller' => 'Pages', 'action' => 'medianews']);
        $builder->connect('/contactus', ['controller' => 'Pages', 'action' => 'contactus']);
        $builder->connect('/portfolio', ['controller' => 'Pages', 'action' => 'portfolio']);
        $builder->connect('/team', ['controller' => 'Pages', 'action' => 'team']);

        // Default Routes
        $builder->connect('/howitworks', ['controller' => 'Pages', 'action' => 'howitworks']);
        $builder->connect('/terms', ['controller' => 'Pages', 'action' => 'terms']);
        $builder->connect('/faq', ['controller' => 'Pages', 'action' => 'faq']);
        $builder->connect('/pricing', ['controller' => 'Pages', 'action' => 'pricing']);
        $builder->connect('/privacy', ['controller' => 'Pages', 'action' => 'privacy']);
        $builder->connect('/thankyou', ['controller' => 'Pages', 'action' => 'thankyou']);
        $builder->connect('/allinone', ['controller' => 'Pages', 'action' => 'allinone']);

        $builder->connect('/member-list', ['controller' => 'Pages', 'action' => 'memberList']);
        $builder->connect('/current', ['controller' => 'Members', 'action' => 'current']);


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

        // REST API routes
        $builder->setExtensions(['json']);
        $builder->resources('Members');


        $builder->fallbacks();
    });

    // Admin prefixed routes
    $routes->prefix('admin', function (RouteBuilder $builder) {
        $builder->setRouteClass(DashedRoute::class);
        //$builder->setExtensions(['json']);
        // Add this line:
        //$builder->resources('AnnualReports');

        $builder->connect('/', ['controller' => 'Users', 'action' => 'dashboard']);
        // Explicit route for scholarship document viewing
        /* $builder->connect('/scholarships/view-document/:id', [
            'controller' => 'Scholarships',
            'action' => 'viewDocument'
        ])->setPass(['id'])->setPatterns(['id' => '\\d+']); */

        // Add karyakarini route
        // $builder->connect('/users/karyakarini', ['controller' => 'Users', 'action' => 'karyakarini']);

        // $builder->resources('AnnualReports');
        //$builder->connect('/annual-report', ['controller' => 'AnnualReports', 'action' => 'index']);
        //$builder->connect('/users/annual-report/add', ['controller' => 'Users', 'action' => 'annualReportAdd']);
        //$builder->connect('/users/annual-report/edit', ['controller' => 'Users', 'action' => 'annualReportEdit']);
        
        


        //$builder->resources('Karyakarini');
        //$builder->connect('/users/karyakarini/add', ['controller' => 'Users', 'action' => 'karyakariniadd']);
        //$builder->connect('/users/karyakarini/edit', ['controller' => 'Users', 'action' => 'karyakariniedit']);

        //$builder->resources('Savidhan');
        //$builder->connect('/users/savidhan/add', ['controller' => 'Users', 'action' => 'savidhanadd']);
        //$builder->connect('/users/savidhan/edit', ['controller' => 'Users', 'action' => 'savidhanedit']);

        //$builder->resources('News');
        //$builder->connect('/users/news/add', ['controller' => 'Users', 'action' => 'newsadd']);
        //$builder->connect('/users/news/edit', ['controller' => 'Users', 'action' => 'newsedit']);

        $builder->fallbacks(DashedRoute::class);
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
