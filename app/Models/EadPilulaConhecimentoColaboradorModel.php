<?php

namespace App\Models;

use App\Entities\EadPilulaConhecimentoColaboradorEntity;
use CodeIgniter\Model;

/**
 * @method EadPilulaConhecimentoColaboradorEntity|array|null|object find($id = null)
 * @method EadPilulaConhecimentoColaboradorEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EadPilulaConhecimentoColaboradorEntity|array|null|object first()
 */
class EadPilulaConhecimentoColaboradorModel extends Model
{
    protected $table            = 'ead_pilulas_conhecimento_colaboradores';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EadPilulaConhecimentoColaboradorEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_pilula_conhecimento',
        'id_usuario',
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
        'id_pilula_conhecimento' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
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
