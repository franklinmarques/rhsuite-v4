<?php

namespace App\Models;

use App\Entities\IcomDimensaoAvaliacaoEntity;
use CodeIgniter\Model;

/**
 * @method IcomDimensaoAvaliacaoEntity|array|null|object find($id = null)
 * @method IcomDimensaoAvaliacaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomDimensaoAvaliacaoEntity|array|null|object first()
 */
class IcomDimensaoAvaliacaoModel extends Model
{
    protected $table            = 'icom_dimensoes_avaliacao';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomDimensaoAvaliacaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'peso_comportamental_1',
        'peso_comportamental_2',
        'peso_comportamental_3',
        'peso_comportamental_4',
        'peso_comportamental_5',
        'peso_comportamental_6',
        'descricao_comportamental_1',
        'descricao_comportamental_2',
        'descricao_comportamental_3',
        'descricao_comportamental_4',
        'descricao_comportamental_5',
        'descricao_comportamental_6',
        'peso_qualidade_1',
        'peso_qualidade_2',
        'peso_qualidade_3',
        'peso_qualidade_4',
        'peso_qualidade_5',
        'peso_qualidade_6',
        'peso_qualidade_7',
        'peso_qualidade_8',
        'peso_qualidade_9',
        'peso_qualidade_10',
        'peso_qualidade_11',
        'peso_qualidade_12',
        'peso_qualidade_13',
        'peso_qualidade_14',
        'peso_qualidade_15',
        'descricao_qualidade_1',
        'descricao_qualidade_2',
        'descricao_qualidade_3',
        'descricao_qualidade_4',
        'descricao_qualidade_5',
        'descricao_qualidade_6',
        'descricao_qualidade_7',
        'descricao_qualidade_8',
        'descricao_qualidade_9',
        'descricao_qualidade_10',
        'descricao_qualidade_11',
        'descricao_qualidade_12',
        'descricao_qualidade_13',
        'descricao_qualidade_14',
        'descricao_qualidade_15',
        'peso_infraestrutura_1',
        'peso_infraestrutura_2',
        'peso_infraestrutura_3',
        'peso_infraestrutura_4',
        'peso_infraestrutura_5',
        'peso_infraestrutura_6',
        'peso_infraestrutura_7',
        'peso_infraestrutura_8',
        'descricao_infraestrutura_1',
        'descricao_infraestrutura_2',
        'descricao_infraestrutura_3',
        'descricao_infraestrutura_4',
        'descricao_infraestrutura_5',
        'descricao_infraestrutura_6',
        'descricao_infraestrutura_7',
        'descricao_infraestrutura_8',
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
        'peso_comportamental_1' => ['decimal', 'max_length[5]'],
        'peso_comportamental_2' => ['decimal', 'max_length[5]'],
        'peso_comportamental_3' => ['decimal', 'max_length[5]'],
        'peso_comportamental_4' => ['decimal', 'max_length[5]'],
        'peso_comportamental_5' => ['decimal', 'max_length[5]'],
        'peso_comportamental_6' => ['decimal', 'max_length[5]'],
        'descricao_comportamental_1' => [],
        'descricao_comportamental_2' => [],
        'descricao_comportamental_3' => [],
        'descricao_comportamental_4' => [],
        'descricao_comportamental_5' => [],
        'descricao_comportamental_6' => [],
        'peso_qualidade_1' => ['decimal', 'max_length[5]'],
        'peso_qualidade_2' => ['decimal', 'max_length[5]'],
        'peso_qualidade_3' => ['decimal', 'max_length[5]'],
        'peso_qualidade_4' => ['decimal', 'max_length[5]'],
        'peso_qualidade_5' => ['decimal', 'max_length[5]'],
        'peso_qualidade_6' => ['decimal', 'max_length[5]'],
        'peso_qualidade_7' => ['decimal', 'max_length[5]'],
        'peso_qualidade_8' => ['decimal', 'max_length[5]'],
        'peso_qualidade_9' => ['decimal', 'max_length[5]'],
        'peso_qualidade_10' => ['decimal', 'max_length[5]'],
        'peso_qualidade_11' => ['decimal', 'max_length[5]'],
        'peso_qualidade_12' => ['decimal', 'max_length[5]'],
        'peso_qualidade_13' => ['decimal', 'max_length[5]'],
        'peso_qualidade_14' => ['decimal', 'max_length[5]'],
        'peso_qualidade_15' => ['decimal', 'max_length[5]'],
        'descricao_qualidade_1' => [],
        'descricao_qualidade_2' => [],
        'descricao_qualidade_3' => [],
        'descricao_qualidade_4' => [],
        'descricao_qualidade_5' => [],
        'descricao_qualidade_6' => [],
        'descricao_qualidade_7' => [],
        'descricao_qualidade_8' => [],
        'descricao_qualidade_9' => [],
        'descricao_qualidade_10' => [],
        'descricao_qualidade_11' => [],
        'descricao_qualidade_12' => [],
        'descricao_qualidade_13' => [],
        'descricao_qualidade_14' => [],
        'descricao_qualidade_15' => [],
        'peso_infraestrutura_1' => ['decimal', 'max_length[5]'],
        'peso_infraestrutura_2' => ['decimal', 'max_length[5]'],
        'peso_infraestrutura_3' => ['decimal', 'max_length[5]'],
        'peso_infraestrutura_4' => ['decimal', 'max_length[5]'],
        'peso_infraestrutura_5' => ['decimal', 'max_length[5]'],
        'peso_infraestrutura_6' => ['decimal', 'max_length[5]'],
        'peso_infraestrutura_7' => ['decimal', 'max_length[5]'],
        'peso_infraestrutura_8' => ['decimal', 'max_length[5]'],
        'descricao_infraestrutura_1' => [],
        'descricao_infraestrutura_2' => [],
        'descricao_infraestrutura_3' => [],
        'descricao_infraestrutura_4' => [],
        'descricao_infraestrutura_5' => [],
        'descricao_infraestrutura_6' => [],
        'descricao_infraestrutura_7' => [],
        'descricao_infraestrutura_8' => [],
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
