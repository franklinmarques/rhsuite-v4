<?php

namespace App\Models;

use App\Entities\PesquisaJungEstiloEntity;
use CodeIgniter\Model;

/**
 * @method PesquisaJungEstiloEntity|array|null|object find($id = null)
 * @method PesquisaJungEstiloEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method PesquisaJungEstiloEntity|array|null|object first()
 */
class PesquisaJungEstiloModel extends Model
{
    protected $table            = 'pesquisa_jung_estilos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = PesquisaJungEstiloEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'nome',
        'laudo_comportamental_padrao',
        'perfil_preponderante',
        'atitude_primaria',
        'atitude_secundaria',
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
        'nome' => ['required', 'string', 'max_length[255]'],
        'laudo_comportamental_padrao' => [],
        'perfil_preponderante' => ['required', 'exact_length[1]'],
        'atitude_primaria' => ['required', 'exact_length[1]'],
        'atitude_secundaria' => ['required', 'exact_length[1]'],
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
