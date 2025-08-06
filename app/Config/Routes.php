<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('vwlogin/login', 'Login::index');
$routes->post('loginFunc', 'Login::loginFunc');
$routes->get('logout', 'Login::logout');

$routes->get('Restricted/userRegis', 'UserRegis::index');
$routes->post('registrarUsuario', 'UserRegis::registrarUsuario');
$routes->post('subir_productos', 'UserRegis::subir_productos');

$routes->get('usuario/perfil', 'Perfil::index');

$routes->get('usuario/inventario', 'Inventario::index');
$routes->post('enviarReporte', 'Inventario::enviarReporte');

$routes->get('usuario/Historial', 'Historial::index');




/*la ruta que se accede en el navegador, y el controlador y método que se ejecuta
*/


