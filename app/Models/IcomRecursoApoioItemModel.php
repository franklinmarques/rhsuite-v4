<?php

namespace App\Models;

use App\Entities\IcomRecursoApoioItemEntity;
use CodeIgniter\Model;

/**
 * @method IcomRecursoApoioItemEntity|array|null|object find($id = null)
 * @method IcomRecursoApoioItemEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomRecursoApoioItemEntity|array|null|object first()
 */
class IcomRecursoApoioItemModel extends Model
{
    use UploadTrait;

    protected $table            = 'icom_sp_itens';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomRecursoApoioItemEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'data',
        'tipo_old',
        'tipo',
        'versao',
        'mes',
        'ano',
        'descricao',
        'arquivo',
        'privado',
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
        'data' => ['required', 'valid_date'],
        'tipo_old' => ['integer', 'max_length[2]'],
        'tipo' => ['max_length[13]'],
        'versao' => ['max_length[50]'],
        'mes' => ['required', 'integer', 'max_length[2]'],
        'ano' => ['required', 'integer', 'max_length[4]'],
        'descricao' => [],
        'arquivo' => ['max_length[255]', 'uploaded[arquivo]'],
        'privado' => ['required', 'integer', 'max_length[1]'],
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
}
