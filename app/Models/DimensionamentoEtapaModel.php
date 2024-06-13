<?php

namespace App\Models;

use App\Entities\DimensionamentoEtapaEntity;
use CodeIgniter\Model;

/**
 * @method DimensionamentoEtapaEntity|array|null|object find($id = null)
 * @method DimensionamentoEtapaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method DimensionamentoEtapaEntity|array|null|object first()
 */
class DimensionamentoEtapaModel extends Model
{
    protected $table            = 'dimensionamento_etapas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = DimensionamentoEtapaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_atividade',
        'nome',
        'tipo_atividade',
        'grau_complexidade',
        'tamanho_item',
        'peso_item',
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
        'id_atividade' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'tipo_atividade' => ['integer', 'max_length[1]'],
        'grau_complexidade' => ['integer', 'max_length[1]'],
        'tamanho_item' => ['integer', 'max_length[1]'],
        'peso_item' => ['decimal', 'max_length[9]'],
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
