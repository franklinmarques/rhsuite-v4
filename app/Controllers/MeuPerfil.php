<?php

namespace App\Controllers;

use App\Enums\Usuario\EmpresaStatusEnum;
use App\Enums\Usuario\TipoContaBancariaEnum;
use App\Enums\Usuario\TipoPessoaEnum;
use App\Enums\Usuario\TipoTelaInicialEnum;
use App\Libraries\Auth;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Database\Exceptions\DataException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class MeuPerfil extends BaseController
{
    use ResponseTrait;

    /**
     * @throws ReflectionException
     */
    public function index(): string|RedirectResponse
    {
        $auth = new Auth;
        if (empty($auth->user)) {
            return $auth->logout(true);
        }
        $data = [
            'auth' => $auth->user,
            'empresasStatus' => EmpresaStatusEnum::labels(),
            'tiposTelaInicial' => TipoTelaInicialEnum::dropdown(),
            'tiposContaBancaria' => TipoContaBancariaEnum::dropdown(),
            'tiposPessoa' => TipoPessoaEnum::dropdown(),
        ];
        return view('meu_perfil', $data);
    }

    /**
     * @throws ReflectionException
     */
    public function updateSenha(): ResponseInterface
    {
        $credenciais = [
            'email' => session('email'),
            'senha' => $this->request->getRawInputVar('senha'),
        ];
        $auth = new Auth($credenciais);
        $rules = $auth->hasUser() ? $auth->model->getValidationRules(['only' => ['senha']]) : [];
        $rules['nova_senha'] = ['required'];
        $rules['confirmacao_nova_senha'] = ['required', 'matches[nova_senha]'];
        if (!$this->validateData($this->request->getRawInput(), $rules) or !$auth->hasUser()) {
            $message = $auth->hasUser() ? [] : ['senha' => 'O campo senha não possui a senha atual correta.'];
            return $this->response->setStatusCode(422)->setJSON($message + $this->validator->getErrors());
        }
        $auth->user->senha = $this->request->getRawInputVar('nova_senha');
        if (!$auth->user->hasChanged()) {
            return $this->response->setStatusCode(204);
        }
        $auth->model->save($auth->user);
        return $this->response->setStatusCode(200)->setJSON(['message' => 'Senha atualizada com sucesso!']);
    }

    public function save(): ResponseInterface
    {
        $auth = new Auth;
        if (empty($data = $auth->model->find(session('id')))) {
            return $this->response->setStatusCode(400)->setJSON('Perfil não encontrado.');
        }
        $data->syncOriginal()->fill($this->request->getPost());
        try {
            if (!$auth->model->update($data->id, $data)) {
                return $this->response->setStatusCode(422)->setJSON($auth->model->errors());
            }
            return $this->response->setStatusCode(200)->setJSON([
                'message' => 'Perfil atualizado com sucesso!',
                'nome' => session('nome'),
                'foto' => session('foto'),
                'nomeEmpresa' => session('nome_empresa'),
                'logomarca' => session('logomarca'),
            ]);
        } catch (DataException) {
            return $this->response->setStatusCode(204);
        }
    }
}
