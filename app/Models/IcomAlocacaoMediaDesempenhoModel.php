<?php

namespace App\Models;

use App\Entities\IcomAlocacaoMediaDesempenhoEntity;
use CodeIgniter\Model;

/**
 * @method IcomAlocacaoMediaDesempenhoEntity|array|null|object find($id = null)
 * @method IcomAlocacaoMediaDesempenhoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomAlocacaoMediaDesempenhoEntity|array|null|object first()
 */
class IcomAlocacaoMediaDesempenhoModel extends Model
{
    protected $table            = 'icom_alocacoes_medias_desempenho';
    protected $primaryKey       = 'id_alocacao';
    protected $useAutoIncrement = false;
    protected $returnType       = IcomAlocacaoMediaDesempenhoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_alocacao',
        'comportamental_1',
        'comportamental_2',
        'comportamental_3',
        'comportamental_4',
        'comportamental_5',
        'comportamental_6',
        'qualidade_1',
        'qualidade_2',
        'qualidade_3',
        'qualidade_4',
        'qualidade_5',
        'qualidade_6',
        'qualidade_7',
        'qualidade_8',
        'qualidade_9',
        'qualidade_10',
        'qualidade_11',
        'qualidade_12',
        'qualidade_13',
        'qualidade_14',
        'qualidade_15',
        'tempo_medio',
        'qtde_atendidas',
        'qtde_recusadas',
        'taxa_ocupacao',
        'taxa_absenteismo',
        'qtde_reclamacoes',
        'infraestrutura_1',
        'infraestrutura_2',
        'infraestrutura_3',
        'infraestrutura_4',
        'infraestrutura_5',
        'infraestrutura_6',
        'infraestrutura_7',
        'extra_1',
        'extra_2',
        'extra_3',
        'total_comportamento_performance',
        'total_monitoria_qualidade',
        'total_desempenho_quantitativo',
        'total',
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
        'id_alocacao' => ['required', 'is_natural_no_zero', 'is_unique', 'max_length[11]'],
        'comportamental_1' => ['decimal', 'max_length[3]'],
        'comportamental_2' => ['decimal', 'max_length[3]'],
        'comportamental_3' => ['decimal', 'max_length[3]'],
        'comportamental_4' => ['decimal', 'max_length[3]'],
        'comportamental_5' => ['decimal', 'max_length[3]'],
        'comportamental_6' => ['decimal', 'max_length[3]'],
        'qualidade_1' => ['decimal', 'max_length[3]'],
        'qualidade_2' => ['decimal', 'max_length[3]'],
        'qualidade_3' => ['decimal', 'max_length[3]'],
        'qualidade_4' => ['decimal', 'max_length[3]'],
        'qualidade_5' => ['decimal', 'max_length[3]'],
        'qualidade_6' => ['decimal', 'max_length[3]'],
        'qualidade_7' => ['decimal', 'max_length[3]'],
        'qualidade_8' => ['decimal', 'max_length[3]'],
        'qualidade_9' => ['decimal', 'max_length[3]'],
        'qualidade_10' => ['decimal', 'max_length[3]'],
        'qualidade_11' => ['decimal', 'max_length[3]'],
        'qualidade_12' => ['decimal', 'max_length[3]'],
        'qualidade_13' => ['decimal', 'max_length[3]'],
        'qualidade_14' => ['decimal', 'max_length[3]'],
        'qualidade_15' => ['decimal', 'max_length[3]'],
//        'tempo_medio' => [''],
        'qtde_atendidas' => ['decimal', 'max_length[11]'],
        'qtde_recusadas' => ['decimal', 'max_length[11]'],
        'taxa_ocupacao' => ['decimal', 'max_length[5]'],
        'taxa_absenteismo' => ['decimal', 'max_length[5]'],
        'qtde_reclamacoes' => ['decimal', 'max_length[11]'],
        'infraestrutura_1' => ['decimal', 'max_length[3]'],
        'infraestrutura_2' => ['decimal', 'max_length[3]'],
        'infraestrutura_3' => ['decimal', 'max_length[3]'],
        'infraestrutura_4' => ['decimal', 'max_length[3]'],
        'infraestrutura_5' => ['decimal', 'max_length[3]'],
        'infraestrutura_6' => ['decimal', 'max_length[3]'],
        'infraestrutura_7' => ['decimal', 'max_length[3]'],
        'extra_1' => ['decimal', 'max_length[3]'],
        'extra_2' => ['decimal', 'max_length[3]'],
        'extra_3' => ['decimal', 'max_length[3]'],
        'total_comportamento_performance' => ['decimal', 'max_length[3]'],
        'total_monitoria_qualidade' => ['decimal', 'max_length[3]'],
        'total_desempenho_quantitativo' => ['decimal', 'max_length[11]'],
        'total' => ['decimal', 'max_length[11]'],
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
