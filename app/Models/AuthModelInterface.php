<?php

namespace App\Models;

use App\Entities\AuthEntityInterface;
use App\Entities\UsuarioEntity;

interface AuthModelInterface
{
    /**
     * @param null|string $email
     * @param null|string $password
     * @return array|null|object
     */
    public function getByCredentials(?string $email = null, ?string $password = null): array|null|object;

    /**
     * @return array|null|object
     */
    public function getBySession(): array|null|object;

    /**
     * @param AuthEntityInterface $authEntity
     * @return UsuarioEntity|array|null
     */
    public function getCompany(AuthEntityInterface $authEntity): UsuarioEntity|array|null;
}