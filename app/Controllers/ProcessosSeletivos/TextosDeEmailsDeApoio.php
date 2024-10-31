<?php

namespace App\Controllers\ProcessosSeletivos;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Entities\RequisicaoDePessoalEmailEntity;
use App\Entities\RequisicaoDePessoalEstagioEntity;
use App\Enums\RequisicaoDePessoalEmail\TipoEnum;
use App\Enums\RequisicaoDePessoalEmail\TipoUsuarioEnum;
use App\Libraries\DataTables;
use App\Models\RequisicaoDePessoalEmailModel;
use App\Models\RequisicaoDePessoalEstagioModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class TextosDeEmailsDeApoio extends BaseController
{
    public function index(): string
    {
        return view('processos_seletivos/textos_de_emails_de_apoio');
    }

    public function list(): ResponseInterface
    {
        $sql = db_connect()
            ->table('requisicoes_pessoal_estagios')
            ->select('nome, destino_email, email_responsavel, mensagem, id')
            ->where('id_empresa', session('id_empresa'))
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->destino_email,
                $row->email_responsavel,
                $row->mensagem,
                ActionCell::edit(
                    onclick: "editTextoEmailDeApoio('" . url_to('processos_seletivos.textos_emails_de_apoio.edit', $row->id) . "')",
                    title: 'Editar texto de e-mail de apoio'
                ) .
                ActionCell::delete(
                    onclick: "deleteTextoEmailDeApoio('" . url_to('processos_seletivos.textos_emails_de_apoio.delete', $row->id) . "', '$row->nome')",
                    title: 'Excluir texto de e-mail de apoio'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit(int $id): ResponseInterface
    {
        return $this->baseEdit(new RequisicaoDePessoalEstagioModel, $id, 'Texto de e-mail de apoio não encontrado.');
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        return $this->baseCreate(new RequisicaoDePessoalEstagioModel, new RequisicaoDePessoalEstagioEntity, 'Texto de e-mail de apoio criado com sucesso!');
    }

    /**
     * @throws ReflectionException
     */
    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new RequisicaoDePessoalEstagioModel, $id, 'Texto de e-mail de apoio atualizado com sucesso!', 'E-mail de apoio não encontrado.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new RequisicaoDePessoalEstagioModel, $id, 'Texto de e-mail de apoio excluído com sucesso!');
    }
}