<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'RecipeController::index');
$routes->get('recipe/(:any)', 'RecipeController::detail/$1');
$routes->get('resep/detail/(:any)', 'RecipeController::detail/$1');

$routes->get('favorit', 'RecipeController::favorites');
$routes->post('favorit/simpan', 'RecipeController::saveFavorite');
$routes->post('favorit/hapus/(:num)', 'RecipeController::deleteFavorite/$1');

$routes->get('riwayat-pencarian', 'RecipeController::searchHistories');
