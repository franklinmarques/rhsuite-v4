<?php

namespace App\Models;

use App\Entities\MensagemRecebidaEntity;
use CodeIgniter\Model;

/**
 * @method MensagemRecebidaEntity|array|null|object find($id = null)
 * @method MensagemRecebidaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method MensagemRecebidaEntity|array|null|object first()
 */
class MensagemRecebidaModel extends Model
{
    protected $table            = 'mensagens_recebidas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = MensagemRecebidaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_remetente',
        'id_destinatario',
        'titulo',
        'mensagem',
        'anexo',
        'data_cadastro',
        'status',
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
        'id_remetente' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_destinatario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'titulo' => [],
        'mensagem' => ['required'],
        'anexo' => [],
        'data_cadastro' => ['required', 'valid_date'],
        'status' => ['required', 'integer', 'max_length[2]'],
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
