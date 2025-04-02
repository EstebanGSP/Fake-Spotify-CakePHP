<?php
use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        // Page d’accueil
        $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);

        // ✅ Routes d’authentification (corrigées)
        $builder->connect('/login', ['controller' => 'Users', 'action' => 'login']);
        $builder->connect('/logout', ['controller' => 'Users', 'action' => 'logout']);
        $builder->connect('/register', ['controller' => 'Users', 'action' => 'register']);

        // Pages classiques
        $builder->connect('/pages/*', 'Pages::display');

        // Fallbacks
        $builder->fallbacks();
    });
};
