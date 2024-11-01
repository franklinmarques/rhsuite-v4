<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AuthModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class RedefinicaoDeSenha extends BaseController
{
    public function index(): RedirectResponse|string
    {
        $data = [
            'token' => $this->request->getGet('token'),
            'email' => null,
            'erro' => null,
        ];
        if ($user = AuthModel::getUserByToken($data['token'] ?? '')) {
            $data['email'] = $user->email;
            return view('redefinicao_de_Senha', $data);
        }
        $this->response->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED);
        if (is_null($data['token'])) {
            $message = 'Token de acesso inexistente.';
        } else {
            $message = 'Token de acesso inválido ou expirado.';
        }
        return view('errors/html/error_401', ['message' => $message]);
    }

    public function confirmar(): ResponseInterface
    {
        $token = $this->request->getPost('token');
        $email = $this->request->getPost('email');
        $novaSenha = $this->request->getPost('nova_senha');
        $rules = [
            'token' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'O token é obrigatório.',
                ],
            ],
            'email' => [
                'rules' => 'required|valid_email',
                'errors' => [
                    'required' => 'O e-mail é obrigatório.',
                    'valid_email' => 'O formato de e-mail é inválido.',
                ],
            ],
            'nova_senha' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'A nova senha é obrigatória.',
                ],
            ],
            'confirmacao_nova_senha' => [
                'rules' => 'required|matches[nova_senha]',
                'errors' => [
                    'required' => 'A confirmação de nova senha é obrigatório.',
                    'valid_email' => 'A confirmação de nova senha não coincide com a nova senha.',
                ],
            ],
        ];
        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => $this->validator->listErrors()]);
        }
        $userEmail = AuthModel::getUserByEmail($email);
        if (is_null($userEmail)) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Usuário de e-mail não encontrado.']);
        }
        $userToken = AuthModel::getUserByToken($token);
        if (is_null($userToken)) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Token de acesso não encontrado.']);
        } elseif ($userToken !== $userEmail) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Token de acesso inválido.']);
        }
        $userEmail->setSenha($novaSenha);
        $userEmail->refreshToken();
        $model = $userEmail->model();
        if (!$model->save($userEmail)) {
            return $this->response->setStatusCode(500)->setJSON(['message' => 'Erro ao redefinir a senha!']);
        }
        return $this->response->setStatusCode(200)->setJSON(['message' => 'Senha redefinida com sucesso!', 'redirect' => url_to('login')]);
    }
}
