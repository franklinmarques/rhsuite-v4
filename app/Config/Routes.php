<?php

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index', ['filter' => 'auth']);

$routes->set404Override(function () {
    if (request()->isAJAX()) {
        throw new PageNotFoundException('Endpoint não encontrado.');
    }
    response()->setStatusCode(404);
    return view('errors/html/error_404', ['message' => 'Página não encontrada.']);
});
