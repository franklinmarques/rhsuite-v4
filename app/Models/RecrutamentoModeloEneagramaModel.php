<?php

namespace App\Models;

use App\Entities\RecrutamentoModeloEneagramaEntity;
use CodeIgniter\Model;

/**
 * @method RecrutamentoModeloEneagramaEntity|array|null|object find($id = null)
 * @method RecrutamentoModeloEneagramaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method RecrutamentoModeloEneagramaEntity|array|null|object first()
 */
class RecrutamentoModeloEneagramaModel extends Model
{
    protected $table            = 'recrutamento_modelo_eneagrama';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = RecrutamentoModeloEneagramaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'tipo_personalidade',
        'tipo_eneagramatico',
        'perfil_sensorial',
        'nivel_interacao',
        'ponto_foco',
        'agentes_positivos',
        'agentes_negativos',
        'elemento_compulsivo',
        'caracteristicas_positivas',
        'caracteristicas_negativas',
        'acao_prioritaria',
        'vicios',
        'desdobramentos_negativos',
        'areas_atuacao',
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
        'tipo_personalidade' => ['required', 'max_length[30]'],
        'tipo_eneagramatico' => ['required', 'max_length[50]'],
        'perfil_sensorial' => ['required', 'max_length[10]'],
        'nivel_interacao' => ['required', 'max_length[12]'],
        'ponto_foco' => ['required', 'max_length[255]'],
        'agentes_positivos' => ['required', 'max_length[255]'],
        'agentes_negativos' => ['required', 'max_length[255]'],
        'elemento_compulsivo' => ['required', 'max_length[255]'],
        'caracteristicas_positivas' => ['required', 'max_length[255]'],
        'caracteristicas_negativas' => ['required', 'max_length[255]'],
        'acao_prioritaria' => ['required'],
        'vicios' => ['required'],
        'desdobramentos_negativos' => ['required'],
        'areas_atuacao' => ['required'],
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
