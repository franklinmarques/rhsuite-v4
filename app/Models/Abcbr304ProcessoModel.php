<?php

namespace App\Models;

use App\Entities\Abcbr304ProcessoEntity;
use CodeIgniter\Model;

/**
 * @method Abcbr304ProcessoEntity|array|null|object find($id = null)
 * @method Abcbr304ProcessoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method Abcbr304ProcessoEntity|array|null|object first()
 */
class Abcbr304ProcessoModel extends Model
{
    use UploadTrait;

    protected $table            = 'abcbr304_processos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = Abcbr304ProcessoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'id_menu',
        'url_pagina',
        'orientacoes_gerais',
        'nome_processo_1',
        'nome_processo_2',
        'arquivo_processo_1',
        'arquivo_processo_2',
        'nome_documentacao_1',
        'nome_documentacao_2',
        'arquivo_documentacao_1',
        'arquivo_documentacao_2',
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = '';

    // Validation
    protected $validationRules      = [
        'id_empresa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_menu' => ['is_natural_no_zero', 'max_length[11]'],
        'url_pagina' => ['required', 'max_length[255]'],
        'orientacoes_gerais' => ['required'],
        'nome_processo_1' => ['permit_empty', 'string', 'max_length[30]'],
        'nome_processo_2' => ['permit_empty', 'string', 'max_length[30]'],
        'arquivo_processo_1' => ['max_length[255]'],
        'arquivo_processo_2' => ['max_length[255]'],
        'nome_documentacao_1' => ['permit_empty', 'string', 'max_length[30]'],
        'nome_documentacao_2' => ['permit_empty', 'string', 'max_length[30]'],
        'arquivo_documentacao_1' => ['max_length[255]'],
        'arquivo_documentacao_2' => ['max_length[255]'],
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
