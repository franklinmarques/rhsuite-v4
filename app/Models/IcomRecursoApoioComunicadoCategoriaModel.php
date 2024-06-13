<?php

namespace App\Models;

use App\Entities\IcomRecursoApoioComunicadoCategoriaEntity;
use CodeIgniter\Model;

/**
 * @method IcomRecursoApoioComunicadoCategoriaEntity|array|null|object find($id = null)
 * @method IcomRecursoApoioComunicadoCategoriaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomRecursoApoioComunicadoCategoriaEntity|array|null|object first()
 */
class IcomRecursoApoioComunicadoCategoriaModel extends Model
{
    protected $table            = 'icom_sp_comunicados_categorias';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomRecursoApoioComunicadoCategoriaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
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
        'id_empresa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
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
