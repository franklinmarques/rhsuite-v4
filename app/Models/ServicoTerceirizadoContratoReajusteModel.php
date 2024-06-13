<?php

namespace App\Models;

use App\Entities\ServicoTerceirizadoContratoReajusteEntity;
use CodeIgniter\Model;

/**
 * @method ServicoTerceirizadoContratoReajusteEntity|array|null|object find($id = null)
 * @method ServicoTerceirizadoContratoReajusteEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method ServicoTerceirizadoContratoReajusteEntity|array|null|object first()
 */
class ServicoTerceirizadoContratoReajusteModel extends Model
{
    protected $table            = 'st_contratos_reajustes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = ServicoTerceirizadoContratoReajusteEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_contrato',
        'data_reajuste',
        'valor_indice',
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
        'data_reajuste' => ['required', 'valid_date'],
        'valor_indice' => ['required', 'decimal', 'max_length[11]'],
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
