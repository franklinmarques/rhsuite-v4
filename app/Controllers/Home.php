<?php

namespace App\Controllers;

use App\Libraries\Auth;
use CodeIgniter\HTTP\RedirectResponse;
use ReflectionException;

class Home extends BaseController
{
    public function index(): string
    {
//        $rows = db_connect()
//            ->table('deficiencias')
//            ->orderBy('id')
//            ->get()
//            ->getResult();
//        foreach ($rows as $row) {
//            echo "['id' => $row->id, 'tipo' => '$row->tipo'],<br>";
//        }
        return view('home');
    }

    /**
     * @throws ReflectionException
     */
    public function desconectar(): RedirectResponse
    {
        return (new Auth)->logout(true);
    }
}
