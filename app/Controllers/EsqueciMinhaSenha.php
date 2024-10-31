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
                'label' => 'E-mail',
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
        $nome = in_array($user->tipo, ['administrador', 'empresa']) ? $user->tipo : $user->nome;
        $urlRedefinicaoSenha = site_url('redefinicao_senha/?token=' . $user->token);
        $mensagem = "<p style='text-align: center;'>
                        <h1>AME</h1>
                    </p>
                    <hr/>
                    <p>Prezado(a) $nome,</p>
                    <p>Para alterar sua senha, acesso o endereço abaixo</p>
                    <p><a href='$urlRedefinicaoSenha'>$urlRedefinicaoSenha</a></p>
                    <p>Caso não tenha solicitado a alteração de senha, ignore este e-mail.</p>";
        $emailService = (new Email)
            ->setFrom(getenv('app.mail.system'), getenv('app.name'))
            ->setTo($email)
            ->setSubject(($user->empresa->nome ?? getenv('app.name')) . ' - Redefinição de senha')
            ->setMessage($mensagem)
            ->setMailType('html');
        if (!$emailService->send()) {
            return $this->response->setStatusCode(500)->setJSON(['error' => $emailService->printDebugger()]);
        }
        return $this->response->setJSON(['message' => 'Foi enviado um e-mail com endereço de redefinição de senha']);
    }
}
