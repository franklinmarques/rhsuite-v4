<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Auth;
use App\Libraries\Entity;
use App\Models\AuthModelInterface;

abstract class AuthEntity extends Entity implements AuthEntityInterface
{
    use UsuarioEmpresaTrait;

    abstract public function model(): AuthModelInterface;

    public function setSenha(string $value): void
    {
        $this->attributes['senha'] = Auth::encryptPassword($value);
    }

    public function refreshToken(): void
    {
        $this->attributes['token'] = uniqid();
    }
}
