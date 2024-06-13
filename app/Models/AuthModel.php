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

class AuthModel extends Model
{
    protected $afterUpdate = ['updateSession'];
    /**
     * @var mixed|null
     */
    private mixed $errors = null;

    protected function updateSession(#[ArrayShape([
        'id' => 'int',
        'data' => 'array',
        'result' => 'bool'
    ])] array $data = []): array
    {
        $auth = new Auth;
        if (is_a($auth->user, static::class) and $data['id'] == $auth->user->id) {
            $auth->updateSession($data['data']);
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

    public function getCompany(#[ExpectedValues([
        CandidatoEntity::class,
        EadClienteEntity::class,
        RecrutamentoUsuarioEntity::class,
        UsuarioEntity::class
    ])] AuthEntityInterface $authEntity): array|UsuarioEntity|null
    {
        return (new UsuarioModel)->find($authEntity->id_empresa);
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
