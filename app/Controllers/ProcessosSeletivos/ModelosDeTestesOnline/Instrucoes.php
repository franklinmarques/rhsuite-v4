<?php

namespace App\Controllers\ProcessosSeletivos\ModelosDeTestesOnline;

use App\Controllers\BaseController;
use App\Models\RecrutamentoModeloModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class Instrucoes extends BaseController
{
    public function index(int $id): string
    {
        if (!$modelo = (new RecrutamentoModeloModel)->find($id)) {
            throw new PageNotFoundException('Modelo de teste não encontrado.');
        }
        return view('processos_seletivos/modelos_de_testes_online/instrucoes', [
            'modelo' => $modelo
        ]);
    }

    public function save(int $id): ResponseInterface
    {
        return $this->baseUpdate(new RecrutamentoModeloModel, $id, 'Instruções salvas com sucesso!', 'Modelo de teste não encontrado.');
    }
}
