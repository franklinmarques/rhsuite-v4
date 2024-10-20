<?php

namespace App\Models;

use App\Entities\AtividadeSchedulerEntity;
use CodeIgniter\Model;

/**
 * @method AtividadeSchedulerEntity|array|null|object find($id = null)
 * @method AtividadeSchedulerEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AtividadeSchedulerEntity|array|null|object first()
 */
class AtividadeSchedulerModel extends Model
{
    use UploadTrait;

    protected $table            = 'atividades_scheduler';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AtividadeSchedulerEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'id_usuario',
        'atividade',
        'dia',
        'semana',
        'mes',
        'objetivos',
        'data_cadastro',
        'data_limite',
        'envolvidos',
        'observacoes',
        'processo_roteiro',
        'documento_1',
        'documento_2',
        'documento_3',
        'lembrar',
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
        'id_usuario' => ['is_natural_no_zero', 'max_length[11]'],
        'atividade' => ['required', 'max_length[255]'],
        'dia' => ['integer', 'max_length[2]'],
        'semana' => ['integer', 'max_length[1]'],
        'mes' => ['integer', 'max_length[2]'],
        'objetivos' => ['required'],
        'data_cadastro' => ['required', 'valid_date'],
        'data_limite' => ['max_length[255]'],
        'envolvidos' => ['required'],
        'observacoes' => [],
        'processo_roteiro' => [],
        'documento_1' => ['max_length[255]'],
        'documento_2' => ['max_length[255]'],
        'documento_3' => ['max_length[255]'],
        'lembrar' => ['required', 'integer', 'max_length[1]'],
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
