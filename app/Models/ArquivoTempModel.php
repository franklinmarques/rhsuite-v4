<?php

namespace App\Models;

use App\Entities\ArquivoTempEntity;
use CodeIgniter\Model;

/**
 * @method ArquivoTempEntity|array|null|object find($id = null)
 * @method ArquivoTempEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method ArquivoTempEntity|array|null|object first()
 */
class ArquivoTempModel extends Model
{
    use UploadTrait;

    protected $table            = 'arquivos_temp';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = ArquivoTempEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'arquivo',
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
        'id_usuario' => ['is_natural_no_zero', 'max_length[11]'],
        'arquivo' => ['max_length[255]', 'ext_in[arquivo,*]'],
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
