<?php

namespace App\Models;

use App\Entities\RecrutamentoObjetivoProfissionalEntity;
use CodeIgniter\Model;

/**
 * @method RecrutamentoObjetivoProfissionalEntity|array|null|object find($id = null)
 * @method RecrutamentoObjetivoProfissionalEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method RecrutamentoObjetivoProfissionalEntity|array|null|object first()
 */
class RecrutamentoObjetivoProfissionalModel extends Model
{
    protected $table            = 'recrutamento_objetivos_profissionais';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = RecrutamentoObjetivoProfissionalEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'objetivos',
        'areas_interesse',
        'pretensao_salarial',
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
        'objetivos' => ['required'],
        'areas_interesse' => ['required'],
        'pretensao_salarial' => ['decimal', 'max_length[10]'],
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
