<?php

namespace App\Models;

use App\Entities\IcomParametroQuantitativoEntity;
use CodeIgniter\Model;

/**
 * @method IcomParametroQuantitativoEntity|array|null|object find($id = null)
 * @method IcomParametroQuantitativoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomParametroQuantitativoEntity|array|null|object first()
 */
class IcomParametroQuantitativoModel extends Model
{
    protected $table            = 'icom_parametros_quantitativos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomParametroQuantitativoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'titulo',
        'posicao',
        'tipo',
        'formato',
        'grau',
        'status',
        'range_0',
        'fator_0',
        'range_1',
        'fator_1',
        'range_2',
        'fator_2',
        'range_3',
        'fator_3',
        'range_4',
        'fator_4',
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
        'titulo' => ['max_length[255]'],
        'posicao' => ['required', 'integer', 'max_length[11]'],
        'tipo' => ['required', 'in_list[]'],
        'formato' => ['max_length[20]'],
        'grau' => ['required', 'integer', 'max_length[1]'],
        'status' => ['required', 'in_list[Ativo]'],
        'range_0' => ['max_length[255]'],
        'fator_0' => ['decimal', 'max_length[5]'],
        'range_1' => ['max_length[255]'],
        'fator_1' => ['decimal', 'max_length[5]'],
        'range_2' => ['max_length[255]'],
        'fator_2' => ['decimal', 'max_length[5]'],
        'range_3' => ['max_length[255]'],
        'fator_3' => ['decimal', 'max_length[5]'],
        'range_4' => ['max_length[255]'],
        'fator_4' => ['decimal', 'max_length[5]'],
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
