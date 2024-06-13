<?php

namespace App\Models;

use App\Entities\DocumentoTermoEntity;
use CodeIgniter\Model;

/**
 * @method DocumentoTermoEntity|array|null|object find($id = null)
 * @method DocumentoTermoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method DocumentoTermoEntity|array|null|object first()
 */
class DocumentoTermoModel extends Model
{
    use UploadTrait;

    protected $table            = 'documentos_termos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = DocumentoTermoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'nome',
        'tipo',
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
        'id_empresa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'tipo' => ['required', 'integer', 'max_length[1]'],
        'arquivo' => ['max_length[255]', 'is_uploaded[arquivo]'],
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
