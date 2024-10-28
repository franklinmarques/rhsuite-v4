<?php

namespace App\Controllers\ProcessosSeletivos;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Entities\RequisicaoDePessoalEmailEntity;
use App\Enums\RequisicaoDePessoalEmail\TipoEnum;
use App\Enums\RequisicaoDePessoalEmail\TipoUsuarioEnum;
use App\Libraries\DataTables;
use App\Models\RequisicaoDePessoalEmailModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class EmailsDeApoio extends BaseController
{
    public function index(): string
    {
        return view('processos_seletivos/emails_de_apoio', [
            'tiposEmail' => TipoEnum::dropdown(),
            'tiposColaborador' => TipoUsuarioEnum::dropdown(),
        ]);
    }

    public function list(): ResponseInterface
    {
        $sql = db_connect()
            ->table('requisicoes_pessoal_emails')
            ->select('email')
            ->select(TipoEnum::dbCase('tipo_email'))
            ->select('colaborador')
            ->select(TipoUsuarioEnum::dbCase('tipo_usuario'))
            ->select('id')
            ->where('id_empresa', session('id_empresa'))
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->email,
                $row->tipo_email,
                $row->colaborador,
                $row->tipo_usuario,
                ActionCell::edit(
                    onclick: "editEmailDeApoio('" . url_to('processos_seletivos.emails_de_apoio.edit', $row->id) . "')",
                    title: 'Editar e-mail de apoio'
                ) .
                ActionCell::delete(
                    onclick: "deleteEmailDeApoio('" . url_to('processos_seletivos.emails_de_apoio.delete', $row->id) . "', '$row->email')",
                    title: 'Excluir e-mail de apoio'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit(int $id): ResponseInterface
    {
        return $this->baseEdit(new RequisicaoDePessoalEmailModel, $id, 'E-mail de apoio não encontrado.');
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        return $this->baseCreate(new RequisicaoDePessoalEmailModel, new RequisicaoDePessoalEmailEntity, 'E-mail de apoio criado com sucesso!');
    }

    /**
     * @throws ReflectionException
     */
    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new RequisicaoDePessoalEmailModel, $id, 'E-mail de apoio atualizado com sucesso!', 'E-mail de apoio não encontrado.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new RequisicaoDePessoalEmailModel, $id, 'E-mail de apoio excluído com sucesso!');
    }
}