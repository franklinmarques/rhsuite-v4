<?php

namespace App\Controllers;

use App\Cells\ActionCell;
use App\Entities\UsuarioEntity;
use App\Enums\UsuarioEmpresaStatusEnum;
use App\Enums\UsuarioTipoEnum;
use App\Enums\UsuarioTipoTelaInicialEnum;
use App\Libraries\DataTables;
use App\Models\UsuarioModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Empresas extends BaseController
{
    public function index(): string
    {
        return view('empresas');
    }

    public function list(): ResponseInterface
    {
        $sql = (new UsuarioModel)
            ->builder()
            ->select('nome, email, status, id')
            ->where('tipo', 'empresa')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->email,
                $row->status,
                ActionCell::goTo(
                    href: url_to('empresas.edit', $row->id),
                    title: 'Editar empresa',
                    icon: 'pencil'
                ) .
                ActionCell::delete(
                    onclick: "deleteEmpresa('" . url_to('empresas.delete', $row->id) . "', '$row->nome')",
                    title: 'Excluir empresa'
                ) .
                ActionCell::open(
                    href: url_to('/'),
                    title: 'Estatísticas da empresa',
                    icon: 'chart-line',
                ) .
                ActionCell::open(
                    href: url_to('/'),
                    title: 'Treinamentos da empresa',
                    icon: 'graduation-cap'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function new(): string
    {
        $empresa = new UsuarioEntity;
        $empresa->tipo = UsuarioTipoEnum::EMPRESA->value;
        $data = [
            'empresa' => $empresa,
            'status' => UsuarioEmpresaStatusEnum::dropdown(),
            'tipos_tela_inicial' => UsuarioTipoTelaInicialEnum::dropdown(),
            'max_colaboradores' => (new UsuarioModel)->where('tipo', 'funcionario')->countAllResults(),
        ];
        return view('empresa_cadastro', $data);
    }

    public function edit($id): string
    {
        if ($empresa = (new UsuarioModel)->find($id)) {
            $data = [
                'empresa' => $empresa,
                'status' => UsuarioEmpresaStatusEnum::dropdown(),
                'tipos_tela_inicial' => UsuarioTipoTelaInicialEnum::dropdown(),
                'max_colaboradores' => (new UsuarioModel)->where('tipo', 'funcionario')->countAllResults(),
            ];
            return view('empresa_cadastro', $data);
        }
        throw new PageNotFoundException('Empresa não encontrada.');
    }

    /**
     * @throws ReflectionException
     */
    public function create(): ResponseInterface
    {
        $model = new UsuarioModel;
        $entity = new UsuarioEntity;
        $entity->injectRawData(['senha_nova' => $this->request->getPost('senha')]);
        $model->setValidationRules([
            'senha_nova', $model->getValidationRules(['only' => ['senha']])['senha'],
            'confirmacao_senha', ['required', 'matches[senha_nova]'],
        ]);
        return $this->baseCreate($model, $entity, 'Empresa criada com sucesso!');
    }

    /**
     * @throws ReflectionException
     */
    public function update($id): ResponseInterface
    {
        return $this->baseUpdate(new UsuarioModel, $id, 'Empresa atualizada com sucesso!', 'Empresa não encontrada.');
    }

    /**
     * @throws ReflectionException
     */
    public function updateSenha($id): ResponseInterface
    {
        $model = (new UsuarioModel)->skipValidation();
        $rules = $model->getValidationRules(['only' => ['senha']]);
        $rules['confirmacao_senha'] = ['required', 'matches[senha]'];
        if (!$this->validateData($this->request->getRawInput(), $rules)) {
            return $this->response->setStatusCode(422)->setJSON($this->validator->getErrors());
        }
        return $this->baseUpdate($model, $id, 'Senha atualizada com sucesso!', 'Empresa não encontrada.');
    }

    public function delete($id): ResponseInterface
    {
        return $this->baseDelete(new UsuarioModel, $id, 'Empresa excluída com sucesso!');
    }
}
