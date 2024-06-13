<?php

namespace App\Controllers;

use App\Libraries\Auth;
use ReflectionException;

class Login extends BaseController
{
    public function index(): string
    {
        return view('login');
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
            'redirect' => url_to('/'),
        ]);
    }
}
