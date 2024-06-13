<?php

namespace App\Models;

use App\Entities\DimensionamentoItemEntity;
use CodeIgniter\Model;

/**
 * @method DimensionamentoItemEntity|array|null|object find($id = null)
 * @method DimensionamentoItemEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method DimensionamentoItemEntity|array|null|object first()
 */
class DimensionamentoItemModel extends Model
{
    protected $table            = 'dimensionamento_itens';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = DimensionamentoItemEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_etapa',
        'nome',
        'descricao',
        'unidade_medida',
        'valor',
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
        'id_etapa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[50]'],
        'descricao' => ['max_length[50]'],
        'unidade_medida' => ['max_length[10]'],
        'valor' => ['decimal', 'max_length[10]'],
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
