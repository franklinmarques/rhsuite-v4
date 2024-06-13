<?php

namespace App\Models;

use App\Entities\EmailAvaliacaoEntity;
use CodeIgniter\Model;

/**
 * @method EmailAvaliacaoEntity|array|null|object find($id = null)
 * @method EmailAvaliacaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EmailAvaliacaoEntity|array|null|object first()
 */
class EmailAvaliacaoModel extends Model
{
    protected $table            = 'email_avaliacao';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EmailAvaliacaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_avaliacao',
        'texto_inicio',
        'texto_cobranca',
        'texto_fim',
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
        'id_avaliacao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'texto_inicio' => ['required'],
        'texto_cobranca' => ['required'],
        'texto_fim' => ['required'],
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
