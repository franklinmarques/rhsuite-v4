<?php

namespace App\Models;

use App\Entities\AnaliseGeForcaNegocioEntity;
use CodeIgniter\Model;

/**
 * @method AnaliseGeForcaNegocioEntity|array|null|object find($id = null)
 * @method AnaliseGeForcaNegocioEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnaliseGeForcaNegocioEntity|array|null|object first()
 */
class AnaliseGeForcaNegocioModel extends Model
{
    protected $table            = 'analise_ge_forca_negocios';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnaliseGeForcaNegocioEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_produto',
        'nome',
        'peso',
        'classificacao',
        'indice_relativo',
        'indice_padrao',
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
        'id_produto' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'peso' => ['integer', 'max_length[3]'],
        'classificacao' => ['integer', 'max_length[1]'],
        'indice_relativo' => ['decimal', 'max_length[3]'],
        'indice_padrao' => ['integer', 'max_length[1]'],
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
