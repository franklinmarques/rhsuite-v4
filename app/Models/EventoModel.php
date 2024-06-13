<?php

namespace App\Models;

use App\Entities\EventoEntity;
use CodeIgniter\Model;

/**
 * @method EventoEntity|array|null|object find($id = null)
 * @method EventoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EventoEntity|array|null|object first()
 */
class EventoModel extends Model
{
    protected $table            = 'eventos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EventoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'date_from',
        'date_to',
        'type',
        'title',
        'description',
        'link',
        'color',
        'status',
        'id_usuario',
        'id_usuario_referenciado',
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
        'date_from' => ['required', 'valid_date'],
        'date_to' => ['required', 'valid_date'],
        'type' => ['required', 'integer', 'max_length[3]'],
        'title' => ['required', 'max_length[165]'],
        'description' => ['required'],
        'link' => ['permit_empty', 'max_length[300]'],
        'color' => ['permit_empty', 'max_length[7]'],
        'status' => ['required', 'integer', 'max_length[1]'],
        'id_usuario' => ['permit_empty', 'is_natural_no_zero', 'max_length[11]'],
        'id_usuario_referenciado' => ['permit_empty', 'is_natural_no_zero', 'max_length[11]'],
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
