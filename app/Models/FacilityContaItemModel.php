<?php

namespace App\Models;

use App\Entities\FacilityContaItemEntity;
use CodeIgniter\Model;

/**
 * @method FacilityContaItemEntity|array|null|object find($id = null)
 * @method FacilityContaItemEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method FacilityContaItemEntity|array|null|object first()
 */
class FacilityContaItemModel extends Model
{
    protected $table            = 'facilities_contas_itens';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = FacilityContaItemEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_unidade',
        'nome',
        'medidor',
        'endereco',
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
        'id_unidade' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'medidor' => ['required'],
        'endereco' => ['required'],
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
