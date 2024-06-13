<?php

namespace App\Models;

use App\Entities\IcomRecursoApoioScriptTipoEntity;
use CodeIgniter\Model;

/**
 * @method IcomRecursoApoioScriptTipoEntity|array|null|object find($id = null)
 * @method IcomRecursoApoioScriptTipoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomRecursoApoioScriptTipoEntity|array|null|object first()
 */
class IcomRecursoApoioScriptTipoModel extends Model
{
    protected $table            = 'icom_sp_scripts_tipos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomRecursoApoioScriptTipoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_cliente',
        'nome',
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
        'id_cliente' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[25]'],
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
