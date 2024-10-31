<?php

namespace App\Models;

use App\Entities\RequisicaoDePessoalEmailEntity;
use CodeIgniter\Model;

/**
 * @method RequisicaoDePessoalEmailEntity|array|null|object find($id = null)
 * @method RequisicaoDePessoalEmailEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method RequisicaoDePessoalEmailEntity|array|null|object first()
 */
class RequisicaoDePessoalEmailModel extends Model
{
    protected $table            = 'requisicoes_pessoal_emails';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = RequisicaoDePessoalEmailEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'colaborador',
        'email',
        'tipo_usuario',
        'tipo_email',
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
        'id_empresa' => ['is_natural_no_zero', 'max_length[11]'],
        'colaborador' => ['required', 'max_length[255]'],
        'email' => ['required', 'valid_email', 'max_length[255]'],
        'tipo_usuario' => ['required', 'integer', 'max_length[1]'],
        'tipo_email' => ['permit_empty', 'integer', 'max_length[1]'],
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
