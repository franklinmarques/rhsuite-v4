<?php

namespace App\Entities;

use App\Models\AuthModelInterface;

interface AuthEntityInterface
{
    public function model(): AuthModelInterface;

    public function getEmpresa(): UsuarioEntity|null;

    public function setSenha(string $value): void;

    public function refreshToken(): void;
}