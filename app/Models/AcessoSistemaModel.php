<?php

namespace App\Models;

use App\Entities\AcessoSistemaEntity;
use CodeIgniter\Model;

/**
 * @method AcessoSistemaEntity|array|null|object find($id = null)
 * @method AcessoSistemaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AcessoSistemaEntity|array|null|object first()
 */
class AcessoSistemaModel extends Model
{
    protected $table            = 'acesso_sistema';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AcessoSistemaEntity::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'tipo',
        'data_acesso',
        'data_atualizacao',
        'data_saida',
        'endereco_ip',
        'agente_usuario',
        'id_sessao',
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'data_acesso';
    protected $updatedField  = 'data_atualizacao';
    protected $deletedField  = 'data_saida';

    // Validation
    protected $validationRules      = [
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'tipo' => ['permit_empty', 'max_length[20]'],
        'data_acesso' => ['required', 'valid_date'],
        'data_atualizacao' => ['permit_empty', 'valid_date'],
        'data_saida' => ['permit_empty', 'valid_date'],
        'endereco_ip' => ['permit_empty', 'max_length[45]'],
        'agente_usuario' => ['permit_empty', 'max_length[255]'],
        'id_sessao' => ['permit_empty', 'max_length[128]'],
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
