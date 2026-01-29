<?php
/**
 * Web Routes
 * Define all web application routes here
 */

use App\Core\Http\Router;
use App\Core\Http\Request;

$router = new Router();

// Authentication Routes
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@showRegister');
$router->post('/register', 'AuthController@register');
$router->get('/logout', 'AuthController@logout');

// Dashboard Routes
$router->get('/dashboard', 'DashboardController@index');

// Profile Routes
$router->get('/profile', 'ProfileController@show');
$router->post('/profile/update', 'ProfileController@update');

// Home
$router->get('/', function() {
    header('Location: /login');
});

return $router;
