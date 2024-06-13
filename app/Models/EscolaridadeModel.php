<?php

namespace App\Models;

use App\Entities\EscolaridadeEntity;
use CodeIgniter\Model;

/**
 * @method EscolaridadeEntity|array|null|object find($id = null)
 * @method EscolaridadeEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EscolaridadeEntity|array|null|object first()
 */
class EscolaridadeModel extends Model
{
    protected $table            = 'escolaridades';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EscolaridadeEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nome',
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
        'nome' => ['required', 'string', 'max_length[100]'],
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
