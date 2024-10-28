<?php

/**
 * @var RouteCollection $routes
 */

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Router\RouteCollection;

$routes->set404Override(static function () {
    if (request()->isAJAX()) {
        throw new PageNotFoundException('Endpoint não encontrado.');
    }
    response()->setStatusCode(404);
    return view('errors/html/error_404', ['message' => 'Página não encontrada.']);
});

$routes->get('(:any)', $routes->get404Override());
