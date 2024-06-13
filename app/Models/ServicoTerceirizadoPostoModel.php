<?php

namespace App\Models;

use App\Entities\ServicoTerceirizadoPostoEntity;
use CodeIgniter\Model;

/**
 * @method ServicoTerceirizadoPostoEntity|array|null|object find($id = null)
 * @method ServicoTerceirizadoPostoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method ServicoTerceirizadoPostoEntity|array|null|object first()
 */
class ServicoTerceirizadoPostoModel extends Model
{
    protected $table            = 'st_postos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = ServicoTerceirizadoPostoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'data',
        'depto',
        'area',
        'setor',
        'cargo',
        'funcao',
        'contrato',
        'total_dias_mensais',
        'total_horas_diarias',
        'matricula',
        'login',
        'horario_entrada',
        'horario_saida',
        'valor_posto',
        'valor_dia',
        'valor_hora',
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
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data' => ['required', 'valid_date'],
        'depto' => ['max_length[255]'],
        'area' => ['max_length[255]'],
        'setor' => ['max_length[255]'],
        'cargo' => ['max_length[255]'],
        'funcao' => ['max_length[255]'],
        'contrato' => ['max_length[255]'],
        'total_dias_mensais' => ['required', 'integer', 'max_length[11]'],
        'total_horas_diarias' => ['required', 'integer', 'max_length[11]'],
        'matricula' => ['max_length[255]'],
        'login' => ['max_length[255]'],
        'horario_entrada' => [],
        'horario_saida' => [],
        'valor_posto' => ['required', 'decimal', 'max_length[10]'],
        'valor_dia' => ['required', 'decimal', 'max_length[10]'],
        'valor_hora' => ['required', 'decimal', 'max_length[10]'],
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
