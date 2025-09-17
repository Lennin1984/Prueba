<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

/* una ruta activa un método de un controlador
('ruta','nombre controlador::método')
*/
$routes->get('artistas','ArtistasController::index');
$routes->post('agregar_artistas','ArtistasController::agregarArtistas');
$routes->get('eliminar_artistas/(:num)','ArtistasController::eliminarArtistas/$1');
$routes->get('buscar_artistas/(:num)','ArtistasController::buscarArtistas/$1');
$routes->post('modificar_artistas','ArtistasController::modificarArtistas');
