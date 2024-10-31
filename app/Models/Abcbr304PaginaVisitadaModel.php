<?php

namespace App\Models;

use App\Entities\Abcbr304PaginaVisitadaEntity;
use CodeIgniter\Model;

/**
 * @method Abcbr304PaginaVisitadaEntity|array|null|object find($id = null)
 * @method Abcbr304PaginaVisitadaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method Abcbr304PaginaVisitadaEntity|array|null|object first()
 */
class Abcbr304PaginaVisitadaModel extends Model
{
    protected $table            = 'abcbr304_paginas_visitadas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = Abcbr304PaginaVisitadaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'id_usuario',
        'nome_usuario',
        'tipo_usuario',
        'url_pagina',
        'data_hora_acesso',
        'data_hora_atualizacao',
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'data_hora_acesso';
    protected $updatedField  = 'data_hora_atualizacao';
    protected $deletedField  = '';

    // Validation
    protected $validationRules      = [
        'id_empresa' => ['permit_empty', 'is_natural_no_zero', 'max_length[11]'],
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'nome_usuario' => ['required', 'string', 'max_length[255]'],
        'tipo_usuario' => ['required', 'max_length[255]'],
        'url_pagina' => ['required', 'max_length[255]'],
        'data_hora_acesso' => ['required', 'valid_date'],
        'data_hora_atualizacao' => ['permit_empty', 'valid_date'],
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
