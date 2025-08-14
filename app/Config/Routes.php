<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');


//MVC prestadores

$routes->get('/prestador', 'Prestador_Controller::index');
$routes->get('/plantilla', 'Prestador_Controller::plantilla');

//Lenguas extranjeras 
$routes->get('lenguas', 'LexController::list');
$routes->get('lenguas2/(:num)', 'LexController::list2/$1');
$routes->post('actividad/agregar', 'LexController::agregaract');
$routes->post('eventos/agregar', 'LexController::agregarevent');
$routes->get('eventos/editar/(:num)/(:num)', 'LexController::editar/$1/$2');
$routes->get('eventos/delete/(:num)', 'LexController::delete/$1');
$routes->post('eventos/actualizar', 'LexController::actualizarevent');