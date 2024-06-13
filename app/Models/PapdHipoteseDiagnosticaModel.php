<?php

namespace App\Models;

use App\Entities\PapdHipoteseDiagnosticaEntity;
use CodeIgniter\Model;

/**
 * @method PapdHipoteseDiagnosticaEntity|array|null|object find($id = null)
 * @method PapdHipoteseDiagnosticaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method PapdHipoteseDiagnosticaEntity|array|null|object first()
 */
class PapdHipoteseDiagnosticaModel extends Model
{
    protected $table            = 'papd_hipoteses_diagnosticas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = PapdHipoteseDiagnosticaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nome',
        'id_instituicao',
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
        'nome' => ['required', 'string', 'max_length[255]'],
        'id_instituicao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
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
