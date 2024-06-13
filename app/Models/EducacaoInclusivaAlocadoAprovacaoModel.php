<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaAlocadoAprovacaoEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaAlocadoAprovacaoEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaAlocadoAprovacaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaAlocadoAprovacaoEntity|array|null|object first()
 */
class EducacaoInclusivaAlocadoAprovacaoModel extends Model
{
    use UploadTrait;

    protected $table            = 'ei_alocados_aprovacoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaAlocadoAprovacaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_alocado',
        'cargo',
        'funcao',
        'mes_referencia',
        'data_hora_envio_solicitacao',
        'data_hora_aprovacao_escola',
        'nome_aprovador_escola',
        'status_aprovacao_escola',
        'observacoes_escola',
        'data_hora_aprovacao_cps',
        'nome_aprovador_cps',
        'status_aprovacao_cps',
        'observacoes_cps',
        'tipo_arquivo',
        'assinatura_digital',
        'arquivo_medicao',
        'id_aprovacao_coordenador',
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
        'id_alocado' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'cargo' => ['max_length[255]'],
        'funcao' => ['max_length[255]'],
        'mes_referencia' => ['required', 'integer', 'max_length[2]'],
        'data_hora_envio_solicitacao' => ['valid_date'],
        'data_hora_aprovacao_escola' => ['valid_date'],
        'nome_aprovador_escola' => ['string', 'max_length[255]'],
        'status_aprovacao_escola' => ['integer', 'max_length[1]'],
        'observacoes_escola' => [],
        'data_hora_aprovacao_cps' => ['valid_date'],
        'nome_aprovador_cps' => ['string', 'max_length[255]'],
        'status_aprovacao_cps' => ['integer', 'max_length[1]'],
        'observacoes_cps' => [],
        'tipo_arquivo' => ['exact_length[1]'],
        'assinatura_digital' => ['max_length[255]', 'ext_in[assinatura_digital,gif,jpeg,jpg,png]'],
        'arquivo_medicao' => ['max_length[255]', 'ext_in[arquivo_medicao,pdf]'],
        'id_aprovacao_coordenador' => ['is_natural_no_zero', 'max_length[11]'],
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
