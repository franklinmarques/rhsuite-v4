<?php

namespace App\Models;

use App\Entities\AnaliseLucratividadeAmbienteEntity;
use CodeIgniter\Model;

/**
 * @method AnaliseLucratividadeAmbienteEntity|array|null|object find($id = null)
 * @method AnaliseLucratividadeAmbienteEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AnaliseLucratividadeAmbienteEntity|array|null|object first()
 */
class AnaliseLucratividadeAmbienteModel extends Model
{
    protected $table            = 'analise_lucratividade_ambientes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AnaliseLucratividadeAmbienteEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_analise',
        'nome',
        'categoria',
        'nivel',
        'ponto_fraco_forte',
        'status',
        'peso',
        'impacto',
        'resultado',
        'potencial_valor',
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
        'id_analise' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'categoria' => ['required', 'exact_length[1]'],
        'nivel' => ['required', 'integer', 'max_length[1]'],
        'ponto_fraco_forte' => ['integer', 'max_length[11]'],
        'status' => ['integer', 'max_length[11]'],
        'peso' => ['integer', 'max_length[11]'],
        'impacto' => ['integer', 'max_length[11]'],
        'resultado' => ['integer', 'max_length[11]'],
        'potencial_valor' => ['decimal', 'max_length[10]'],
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
