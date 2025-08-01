<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/login', 'Auth::login');
$routes->post('/login/auth', 'Auth::loginAuth');
$routes->get('/register', 'Auth::register');
$routes->post('/register/save', 'Auth::registerSave');
$routes->get('/logout', 'Auth::logout');

$routes->get('homepage', function () {
    if (session()->get('loggedIn')) return redirect()->to('/login');
    return "Welcome" . session()->get('user') . ", you are logged in!";
    
});

$routes->post('/', 'Home::index');
$routes->get('/logout', 'Login::logout');
$routes->get('/homepage', 'Home::index');
$routes->get('/registration', 'Registration::index');

// =======================PAGES ROUTES======================== //
$routes->get('/pages', 'Pages::index');
$routes->get('/pages/regis', 'Pages::regis');
$routes->get('/pages/view_data', 'Pages::view_data');
$routes->get('/pages/about', 'Pages::about');
$routes->get('/pages/contact', 'Pages::contact');



$routes->get('/product', 'Product::index');
$routes->get('/product/detail', 'Product::detail');
