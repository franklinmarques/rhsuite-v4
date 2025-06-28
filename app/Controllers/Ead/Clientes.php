<?php

namespace App\Controllers\Ead;

use App\Controllers\BaseController;

class Clientes extends BaseController
{
    public function index(): string
    {
        return view('ead/clientes');
    }
}