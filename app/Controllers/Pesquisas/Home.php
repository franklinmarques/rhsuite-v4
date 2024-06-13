<?php

namespace App\Controllers\Pesquisas;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    protected string $tipo;

    public function index(): string
    {
        return view('pesquisas/home');
    }

    public function list()
    {

    }

    public function create()
    {

    }

    public function edit(int $id)
    {

    }

    public function update(int $id)
    {

    }

    public function delete(int $id)
    {

    }
}
