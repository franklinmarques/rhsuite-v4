<?php

namespace App\Models;

use App\Entities\AuthEntityInterface;
use App\Entities\CandidatoEntity;
use App\Entities\EadClienteEntity;
use App\Entities\RecrutamentoUsuarioEntity;
use App\Entities\UsuarioEntity;
use App\Libraries\Auth;
use CodeIgniter\Model;
use JetBrains\PhpStorm\ArrayShape;
use JetBrains\PhpStorm\ExpectedValues;
use ReflectionException;

abstract class AuthModel extends Model implements AuthModelInterface
{
    protected $afterUpdate = ['updateSession'];

    abstract function getByCredentials(?string $email = null, ?string $password = null): object|array|null;

    abstract function getBySession(): object|array|null;

    abstract function getCompany(AuthEntityInterface $authEntity): UsuarioEntity|array|null;

    protected function updateSession(#[ArrayShape([
        'id' => 'int',
        'data' => 'array',
        'result' => 'bool'
    ])] array $data = []): array
    {
        $auth = new Auth;
        if (is_a($auth->user, $this->tempReturnType) and $data['id'] == [$auth->user->id]) {
            $auth->updateSession();
        }
        return $data;
    }

    public static function factory(?string $email = null, ?string $password = null): object|array|null
    {
        if ($row = (new UsuarioModel)->getByCredentials($email, $password)) {
            return $row;
        }
        if ($row = (new RecrutamentoUsuarioModel)->getByCredentials($email, $password)) {
            return $row;
        }
        if ($row = (new EadClienteModel)->getByCredentials($email, $password)) {
            return $row;
        }
        if ($row = (new CandidatoModel)->getByCredentials($email, $password)) {
            return $row;
        }
        return null;
    }

    public static function getUserByEmail(string $email): ?AuthEntityInterface
    {
        if ($row = (new UsuarioModel)->where('email', $email)->first()) {
            return $row;
        }
        if ($row = (new RecrutamentoUsuarioModel)->where('email', $email)->first()) {
            return $row;
        }
        if ($row = (new EadClienteModel)->where('email', $email)->first()) {
            return $row;
        }
        if ($row = (new CandidatoModel)->where('email', $email)->first()) {
            return $row;
        }
        return null;
    }

    public static function getUserByToken(string $token): ?AuthEntityInterface
    {
        if ($row = (new UsuarioModel)->where('token', $token)->first()) {
            return $row;
        }
        if ($row = (new RecrutamentoUsuarioModel)->where('token', $token)->first()) {
            return $row;
        }
        if ($row = (new EadClienteModel)->where('token', $token)->first()) {
            return $row;
        }
        if ($row = (new CandidatoModel)->where('token', $token)->first()) {
            return $row;
        }
        return null;
    }

    public static function getLoggedUser(): object|array|null
    {
        if ($row = (new UsuarioModel)->getBySession()) {
            return $row;
        }
        if ($row = (new RecrutamentoUsuarioModel)->getBySession()) {
            return $row;
        }
        if ($row = (new EadClienteModel)->getBySession()) {
            return $row;
        }
        if ($row = (new CandidatoModel)->getBySession()) {
            return $row;
        }
        return null;
    }

    public static function company(?AuthEntityInterface $authEntity = null): array|UsuarioEntity|null
    {
        if (is_null($authEntity)) {
            return null;
        }
        return match (get_class($authEntity)) {
            UsuarioEntity::class => (new UsuarioModel)->getCompany($authEntity),
            RecrutamentoUsuarioEntity::class => (new RecrutamentoUsuarioModel)->getCompany($authEntity),
            EadClienteEntity::class => (new EadClienteModel)->getCompany($authEntity),
            CandidatoEntity::class => (new CandidatoModel)->getCompany($authEntity),
            default => null,
        };
    }

    public function validate(#[ExpectedValues([
        CandidatoEntity::class,
        EadClienteEntity::class,
        RecrutamentoUsuarioEntity::class,
        UsuarioEntity::class
    ])] $row): bool
    {
        if (self::class !== static::class) {
            return parent::validate($row);
        }
        if (is_null($model = $this->getInstance($row))) {
            return false;
        }
        if (empty($changedData = $row->toArray(true))) {
            return true;
        }
        return $model->validate($changedData);
    }

    /**
     * @throws ReflectionException
     */
    public function save(#[ExpectedValues([
        CandidatoEntity::class,
        EadClienteEntity::class,
        RecrutamentoUsuarioEntity::class,
        UsuarioEntity::class
    ])] $row): bool
    {
        if (self::class !== static::class) {
            return parent::save($row);
        }
        if (is_null($model = $this->getInstance($row))) {
            return false;
        }
        if (empty($changedData = $row->toArray(true))) {
            return true;
        }
        return $model->update($row->id, $changedData);
    }

    private function getInstance($data): UsuarioModel|EadClienteModel|CandidatoModel|RecrutamentoUsuarioModel|null
    {
        $model = match (get_class($data)) {
            UsuarioEntity::class => new UsuarioModel,
            RecrutamentoUsuarioEntity::class => new RecrutamentoUsuarioModel,
            EadClienteEntity::class => new EadClienteModel,
            CandidatoEntity::class => new CandidatoModel,
            default => null,
        };
        if (!is_null($model)) {
            $this->validation = $model->validation;
            if ($this->validationRules) {
                $model->cleanValidationRules = $this->cleanValidationRules;
                $model->skipValidation = $this->skipValidation;
                $model->validationRules = $this->validationRules;
                $model->validationMessages = $this->validationMessages;
            }
        }
        return $model;
    }
}
