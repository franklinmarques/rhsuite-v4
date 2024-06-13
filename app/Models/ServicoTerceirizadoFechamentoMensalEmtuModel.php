<?php

namespace App\Models;

use App\Entities\ServicoTerceirizadoFechamentoMensalEmtuEntity;
use CodeIgniter\Model;

/**
 * @method ServicoTerceirizadoFechamentoMensalEmtuEntity|array|null|object find($id = null)
 * @method ServicoTerceirizadoFechamentoMensalEmtuEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method ServicoTerceirizadoFechamentoMensalEmtuEntity|array|null|object first()
 */
class ServicoTerceirizadoFechamentoMensalEmtuModel extends Model
{
    protected $table            = 'st_fechamentos_mensais_emtu';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = ServicoTerceirizadoFechamentoMensalEmtuEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_alocacao',
        'mes',
        'ano',
        'unidade',
        'qtde_dados',
        'qtde_digitadores',
        'qtde_dias_uteis',
        'valor_receita',
        'valor_custo_fixo',
        'valor_custo_variavel',
        'valor_custo_total',
        'valor_resultado',
        'resultado_percentual',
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
        'id_alocacao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'mes' => ['required', 'integer', 'max_length[2]'],
        'ano' => ['required', 'integer', 'max_length[4]'],
        'unidade' => ['required', 'max_length[255]'],
        'qtde_dados' => ['integer', 'max_length[11]'],
        'qtde_digitadores' => ['integer', 'max_length[11]'],
        'qtde_dias_uteis' => ['integer', 'max_length[11]'],
        'valor_receita' => ['decimal', 'max_length[10]'],
        'valor_custo_fixo' => ['decimal', 'max_length[10]'],
        'valor_custo_variavel' => ['decimal', 'max_length[10]'],
        'valor_custo_total' => ['decimal', 'max_length[10]'],
        'valor_resultado' => ['decimal', 'max_length[10]'],
        'resultado_percentual' => ['decimal', 'max_length[4]'],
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
