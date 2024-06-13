<?php

namespace App\Models;

use App\Entities\ServicoTerceirizadoContratoUnidadeEntity;
use CodeIgniter\Model;

/**
 * @method ServicoTerceirizadoContratoUnidadeEntity|array|null|object find($id = null)
 * @method ServicoTerceirizadoContratoUnidadeEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method ServicoTerceirizadoContratoUnidadeEntity|array|null|object first()
 */
class ServicoTerceirizadoContratoUnidadeModel extends Model
{
    protected $table            = 'st_contratos_unidades';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = ServicoTerceirizadoContratoUnidadeEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_contrato',
        'setor',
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
        'id_contrato' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'setor' => ['required', 'max_length[255]'],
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
