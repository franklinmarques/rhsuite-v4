<?php

namespace App\Controllers\ProcessosSeletivos\ModelosDeTestesOnline;

use App\Controllers\BaseController;
use App\Entities\RecrutamentoPerguntaEntity;
use App\Enums\RecrutamentoModelo\TipoEnum;
use App\Models\RecrutamentoPerguntaModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class Texto extends BaseController
{
    public function index(int $idModelo): string
    {
        $data = db_connect()
            ->table('recrutamento_modelos a')
            ->select('a.id AS id_modelo, a.nome, a.tipo, b.id, b.pergunta')
            ->join('recrutamento_perguntas b', 'b.id_modelo = a.id', 'left')
            ->where('a.id', $idModelo)
            ->whereIn('a.tipo', [TipoEnum::DIGITACAO->value, TipoEnum::INTERPRETACAO->value])
            ->get()
            ->getRowArray();
        if (!$data) {
            throw new PageNotFoundException('Modelo de teste não encontrado.');
        }
        return view('processos_seletivos/modelos_de_testes_online/texto', $data);
    }

    public function salvar(): ResponseInterface
    {
        if (!$id = $this->request->getPost('id')) {
            return $this->baseCreate(new RecrutamentoPerguntaModel, new RecrutamentoPerguntaEntity, 'Texto criado com sucesso!');
        }
        if ($this->request->getPost('pergunta')) {
            return $this->baseUpdate(new RecrutamentoPerguntaModel, $id, 'Texto atualizado com sucesso!', 'Erro ao atualizar texto.');
        }
        return $this->baseDelete(new RecrutamentoPerguntaModel, $id, 'Texto removido com sucesso!');
    }
}
