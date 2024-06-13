<?php

namespace App\Models;

use App\Entities\IcomAlocadoFeedbackEntity;
use CodeIgniter\Model;

/**
 * @method IcomAlocadoFeedbackEntity|array|null|object find($id = null)
 * @method IcomAlocadoFeedbackEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomAlocadoFeedbackEntity|array|null|object first()
 */
class IcomAlocadoFeedbackModel extends Model
{
    protected $table            = 'icom_alocados_feedbacks';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomAlocadoFeedbackEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'id_alocacao',
        'id_alocado',
        'id_usuario_orientador',
        'nome_usuario_orientador',
        'data',
        'descricao',
        'avaliacao_desempenho',
        'plano_desenvolvimento_melhorias',
        'resultado',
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
        'infraestrutura_1',
        'infraestrutura_2',
        'infraestrutura_3',
        'infraestrutura_4',
        'infraestrutura_5',
        'infraestrutura_6',
        'infraestrutura_7',
        'infraestrutura_8',
        'quantitativo_1',
        'quantitativo_2',
        'quantitativo_3',
        'quantitativo_4',
        'quantitativo_5',
        'quantitativo_6',
        'quantitativo_7',
        'quantitativo_8',
        'quantitativo_9',
        'quantitativo_10',
        'quantitativo_11',
        'quantitativo_12',
        'quantitativo_13',
        'quantitativo_14',
        'quantitativo_15',
        'quantitativo_16',
        'quantitativo_17',
        'quantitativo_18',
        'quantitativo_19',
        'observacoes',
        'desempenho_cp',
        'desempenho_mq',
        'desempenho_dq',
        'desempenho_global',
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
        'id_usuario' => ['is_natural_no_zero', 'max_length[11]'],
        'id_alocacao' => ['is_natural_no_zero', 'max_length[11]'],
        'id_alocado' => ['is_natural_no_zero', 'max_length[11]'],
        'id_usuario_orientador' => ['is_natural_no_zero', 'max_length[11]'],
        'nome_usuario_orientador' => ['required', 'string', 'max_length[255]'],
        'data' => ['required', 'valid_date'],
        'descricao' => [],
        'avaliacao_desempenho' => [],
        'plano_desenvolvimento_melhorias' => [],
        'resultado' => [],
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
        'infraestrutura_1' => ['decimal', 'max_length[3]'],
        'infraestrutura_2' => ['decimal', 'max_length[3]'],
        'infraestrutura_3' => ['decimal', 'max_length[3]'],
        'infraestrutura_4' => ['decimal', 'max_length[3]'],
        'infraestrutura_5' => ['decimal', 'max_length[3]'],
        'infraestrutura_6' => ['decimal', 'max_length[3]'],
        'infraestrutura_7' => ['decimal', 'max_length[3]'],
        'infraestrutura_8' => ['decimal', 'max_length[3]'],
        'quantitativo_1' => ['max_length[100]'],
        'quantitativo_2' => ['max_length[100]'],
        'quantitativo_3' => ['max_length[100]'],
        'quantitativo_4' => ['max_length[100]'],
        'quantitativo_5' => ['max_length[100]'],
        'quantitativo_6' => ['max_length[100]'],
        'quantitativo_7' => ['max_length[100]'],
        'quantitativo_8' => ['max_length[100]'],
        'quantitativo_9' => ['max_length[100]'],
        'quantitativo_10' => ['max_length[100]'],
        'quantitativo_11' => ['max_length[100]'],
        'quantitativo_12' => ['max_length[100]'],
        'quantitativo_13' => ['max_length[100]'],
        'quantitativo_14' => ['max_length[100]'],
        'quantitativo_15' => ['max_length[100]'],
        'quantitativo_16' => ['max_length[100]'],
        'quantitativo_17' => ['max_length[100]'],
        'quantitativo_18' => ['max_length[100]'],
        'quantitativo_19' => ['max_length[100]'],
        'observacoes' => [],
        'desempenho_cp' => ['decimal', 'max_length[5]'],
        'desempenho_mq' => ['decimal', 'max_length[5]'],
        'desempenho_dq' => ['decimal', 'max_length[5]'],
        'desempenho_global' => ['decimal', 'max_length[5]'],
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
