<?php

namespace App\Controllers\Pesquisas;

use App\Enums\PesquisaTipoEnum;

class Clima extends Home
{
    protected string $tipo = PesquisaTipoEnum::CLIMA->value;

    public function index(): string
    {
        return view('pesquisas/clima');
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
