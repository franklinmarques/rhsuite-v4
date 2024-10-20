<?php

namespace App\Models;

use App\Entities\RecrutamentoDocumentacaoEntity;
use CodeIgniter\Model;

/**
 * @method RecrutamentoDocumentacaoEntity|array|null|object find($id = null)
 * @method RecrutamentoDocumentacaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method RecrutamentoDocumentacaoEntity|array|null|object first()
 */
class RecrutamentoDocumentacaoModel extends Model
{
    use UploadTrait;

    protected $table            = 'recrutamento_documentacoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = RecrutamentoDocumentacaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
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
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'tipo' => ['required', 'max_length[255]'],
        'arquivo' => ['required', 'max_length[255]'],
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
