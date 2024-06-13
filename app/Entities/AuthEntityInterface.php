<?php

namespace App\Entities;

use App\Models\AuthModelInterface;

interface AuthEntityInterface
{
    public function model(): AuthModelInterface;
    public function setSenha(string $value): void;
}