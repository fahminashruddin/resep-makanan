<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'RecipeController::index');
$routes->get('recipe/(:any)', 'RecipeController::detail/$1');
