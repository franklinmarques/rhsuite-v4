<?php

namespace App\Controllers;

use App\Entities\AuthEntityInterface;
use App\Enums\UsuarioEmpresaStatusEnum;
use App\Enums\UsuarioTipoContaBancariaEnum;
use App\Enums\UsuarioTipoPessoaEnum;
use App\Enums\UsuarioTipoTelaInicialEnum;
use App\Libraries\Auth;
use App\Models\AuthModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class MeuPerfil extends BaseController
{
    use ResponseTrait;

    private AuthEntityInterface|null $user;

    /**
     * @throws ReflectionException
     */
    public function __construct()
    {
        $auth = new Auth;
        if (empty($this->user = $auth->user)) {
            $auth->logout(true);
        }
    }

    public function index(): string
    {
        $data = [
            'auth' => $this->user,
            'empresasStatus' => UsuarioEmpresaStatusEnum::labels(),
            'tiposTelaInicial' => UsuarioTipoTelaInicialEnum::dropdown(),
            'tiposContaBancaria' => UsuarioTipoContaBancariaEnum::dropdown(),
            'tiposPessoa' => UsuarioTipoPessoaEnum::dropdown(),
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
            $message = $auth->hasUser() ? [] : ['senha' => 'O campo senha não possui uma senha válida'];
            return $this->response->setStatusCode(422)->setJSON($message + $this->validator->getErrors());
        }
        $auth->user->senha = $this->request->getRawInputVar('nova_senha');
        if (!$auth->user->hasChanged()) {
            return $this->response->setStatusCode(204);
        }
        $auth->model->save($auth->user);
        return $this->response->setStatusCode(200)->setJSON(['message' => 'Senha atualizada com sucesso!']);
    }

    /**
     * @throws ReflectionException
     */
    public function save(): ResponseInterface
    {
        return $this->baseUpdate((new Auth)->model, session('id'), 'Perfil atualizado com sucesso!', 'Perfil não encontrado.');
    }
}
