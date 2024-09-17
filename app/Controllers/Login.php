<?php

namespace App\Controllers;

use App\Libraries\Auth;
use ReflectionException;

class Login extends BaseController
{
    public function index(): string
    {
        parse_str(current_url(true)->getQuery(), $url);
        return view('login', ['redirectUrl' => $url['returnTo'] ?? '/']);
    }

    /**
     * @throws ReflectionException
     */
    public function signUp()
    {
        $auth = new Auth($this->request->getPost());
        if (!$auth->login()) {
            return $this->response->setStatusCode(401)->setJSON(['error' => $auth->errors()]);
        }
        return $this->response->setJSON([
            'message' => 'Login efetuado com sucesso! Carregando...',
            'redirect' => base_url(urldecode($this->request->getPost('url'))),
        ]);
    }
}
