<?php

namespace App\Models;

use App\Entities\PapdAtividadeEntity;
use CodeIgniter\Model;

/**
 * @method PapdAtividadeEntity|array|null|object find($id = null)
 * @method PapdAtividadeEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method PapdAtividadeEntity|array|null|object first()
 */
class PapdAtividadeModel extends Model
{
    protected $table            = 'papd_atividades';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = PapdAtividadeEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nome',
        'valor',
        'id_instituicao',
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
        'nome' => ['required', 'string', 'max_length[255]'],
        'valor' => ['required', 'decimal', 'max_length[10]'],
        'id_instituicao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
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
