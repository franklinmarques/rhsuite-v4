<?php

namespace App\Models;

use App\Entities\IcomRecursoApoioComunicadoEntity;
use CodeIgniter\Model;

/**
 * @method IcomRecursoApoioComunicadoEntity|array|null|object find($id = null)
 * @method IcomRecursoApoioComunicadoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomRecursoApoioComunicadoEntity|array|null|object first()
 */
class IcomRecursoApoioComunicadoModel extends Model
{
    use UploadTrait;

    protected $table            = 'icom_sp_comunicados';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomRecursoApoioComunicadoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_subcategoria',
        'data',
        'numero',
        'tipo',
        'titulo',
        'conteudo',
        'arquivo',
        'palavras_chave',
        'ativo',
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
        'id_subcategoria' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data' => ['required', 'valid_date'],
        'numero' => ['required', 'max_length[10]'],
        'tipo' => ['exact_length[1]'],
        'titulo' => ['required', 'max_length[50]'],
        'conteudo' => ['required'],
        'arquivo' => ['max_length[255]', 'mime_in[arquivo,*]'],
        'palavras_chave' => [],
        'ativo' => ['integer', 'max_length[1]'],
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
