<?php

namespace App\Controllers;

use App\Models\AuthModel;
use CodeIgniter\Email\Email;

class EsqueciMinhaSenha extends BaseController
{
    public function index(): string
    {
        return view('esqueci_minha_senha');
    }

    public function solicitarNovaSenha()
    {
        $email = $this->request->getPost('email');
        $rules = [
            'email' => [
                'rules' => 'required|valid_email',
                'errors' => [
                    'required' => 'O e-mail é obrigatório.',
                    'valid_email' => 'O formato de e-mail é inválido.',
                ],
            ]
        ];
        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => $this->validator->getError('email')]);
        }
        $user = AuthModel::getUserByEmail($email);
        if (is_null($user)) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Usuário de e-mail não encontrado.']);
        }
        $user->refreshToken();
        if (!$user->model()->save($user)) {
            return $this->response->setJSON(['message' => $user->model()->errors()]);
        }
        $nome = in_array($user->tipo, ['administrador', 'empresa']) ? $user->tipo : $user->nome;
        $nomeEmpresa = $user->empresa->nome ?? getenv('app.name');
        $saudacao = $user->sexo == 'M' ? 'Prezado' : ($user->sexo == 'F' ? 'Prezada' : 'Prezado(a)');
        $urlRedefinicaoSenha = url_to('redefinicao_de_senha') . '?token=' . $user->token;
        $emailService = (new Email)
            ->setFrom(getenv('app.mail.system'), getenv('app.name'))
            ->setTo($email)
            ->setSubject("$nomeEmpresa - Redefinição de senha")
            ->setMessage(view('email_redefinicao_de_senha', [
                'nomeEmpresa' => $nomeEmpresa,
                'nome' => $nome,
                'saudacao' => $saudacao,
                'urlRedefinicaoSenha' => $urlRedefinicaoSenha,
            ]))
            ->setMailType('html');
        if (!$emailService->send()) {
            return $this->response->setStatusCode(500)->setJSON(['error' => $emailService->printDebugger()]);
        }
        return $this->response->setJSON(['message' => 'Foi enviado um e-mail com endereço de redefinição de senha']);
    }
}
