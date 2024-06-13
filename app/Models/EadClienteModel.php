<?php

namespace App\Models;

use App\Entities\AuthEntityInterface;
use App\Entities\EadClienteEntity;
use App\Entities\UsuarioEntity;
use JetBrains\PhpStorm\ExpectedValues;

/**
 * @method EadClienteEntity|array|null|object find($id = null)
 * @method EadClienteEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EadClienteEntity|array|null|object first()
 */
class EadClienteModel extends AuthModel implements AuthModelInterface
{
    use UploadTrait;

    protected $table            = 'ead_clientes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EadClienteEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'nome',
        'cliente',
        'email',
        'senha',
        'token',
        'foto',
        'data_cadastro',
        'data_edicao',
        'status',
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'id_empresa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'cliente' => ['required', 'max_length[255]'],
        'email' => ['required', 'max_length[255]'],
        'senha' => ['required', 'max_length[32]'],
        'token' => ['required', 'max_length[255]'],
        'foto' => ['max_length[255]', 'ext_in[foto,jpeg,jpg,png]'],
        'data_cadastro' => ['required', 'valid_date'],
        'data_edicao' => ['valid_date'],
        'status' => ['required', 'integer', 'max_length[2]'],
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function getByCredentials(?string $email = null, ?string $password = null): EadClienteEntity|array|null
    {
        return $this->setTable('ead_clientes a')
            ->select('a.*, b.id AS id_empresa, b.url, b.cabecalho', false)
            ->select("'cliente' AS tipo", false)
            ->select('NULL AS nivel_acesso', false)
            ->select('NULL AS hash_acesso', false)
            ->join('usuarios b', 'b.id = a.id_empresa')
            ->where(['a.email' => $email, 'a.senha' => $password])
            ->first();
    }

    public function getBySession(): EadClienteEntity|array|null
    {
        if (session('tipo') !== 'cliente') {
            return null;
        }
        return $this->where('id', session('id'))->first();
    }

    public function getCompany(#[ExpectedValues([EadClienteEntity::class])] AuthEntityInterface $authEntity): UsuarioEntity|array|null
    {
        if (!is_a($authEntity, EadClienteEntity::class)) {
            return null;
        }
        return parent::company($authEntity);
    }
}
