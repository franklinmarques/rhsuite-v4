<?php

namespace App\Models;

use App\Entities\ServicoTerceirizadoContratoEntity;
use CodeIgniter\Model;

/**
 * @method ServicoTerceirizadoContratoEntity|array|null|object find($id = null)
 * @method ServicoTerceirizadoContratoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method ServicoTerceirizadoContratoEntity|array|null|object first()
 */
class ServicoTerceirizadoContratoModel extends Model
{
    protected $table            = 'st_contratos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = ServicoTerceirizadoContratoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'id_usuario',
        'nome',
        'depto',
        'area',
        'contrato',
        'data_assinatura',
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
        'id_usuario' => ['is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[100]'],
        'depto' => ['required', 'max_length[255]'],
        'area' => ['required', 'max_length[255]'],
        'contrato' => ['required', 'max_length[255]'],
        'data_assinatura' => ['valid_date'],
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
