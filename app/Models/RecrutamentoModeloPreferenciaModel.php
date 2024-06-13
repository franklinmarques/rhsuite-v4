<?php

namespace App\Models;

use App\Entities\RecrutamentoModeloPreferenciaEntity;
use CodeIgniter\Model;

/**
 * @method RecrutamentoModeloPreferenciaEntity|array|null|object find($id = null)
 * @method RecrutamentoModeloPreferenciaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method RecrutamentoModeloPreferenciaEntity|array|null|object first()
 */
class RecrutamentoModeloPreferenciaModel extends Model
{
    protected $table            = 'recrutamento_modelo_preferencias';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = RecrutamentoModeloPreferenciaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'indice',
        'descricao',
        'tipo_resultado',
        'caracteristicas_principais',
        'tracos_comportamentais',
        'pontos_fortes_titulo',
        'pontos_fortes_descricao',
        'pontos_melhoria_titulo',
        'pontos_melhoria_descricao',
        'motivacoes',
        'valores',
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
        'indice' => ['required', 'exact_length[1]'],
        'descricao' => ['required', 'max_length[7]'],
        'tipo_resultado' => ['required', 'max_length[40]'],
        'caracteristicas_principais' => ['required', 'max_length[15]'],
        'tracos_comportamentais' => ['required'],
        'pontos_fortes_titulo' => ['required', 'max_length[11]'],
        'pontos_fortes_descricao' => ['required'],
        'pontos_melhoria_titulo' => ['required', 'max_length[11]'],
        'pontos_melhoria_descricao' => ['required'],
        'motivacoes' => ['required'],
        'valores' => ['required'],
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
