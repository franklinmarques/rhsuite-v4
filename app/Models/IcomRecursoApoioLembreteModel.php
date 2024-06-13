<?php

namespace App\Models;

use App\Entities\IcomRecursoApoioLembreteEntity;
use CodeIgniter\Model;

/**
 * @method IcomRecursoApoioLembreteEntity|array|null|object find($id = null)
 * @method IcomRecursoApoioLembreteEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomRecursoApoioLembreteEntity|array|null|object first()
 */
class IcomRecursoApoioLembreteModel extends Model
{
    use UploadTrait;

    protected $table            = 'icom_sp_lembretes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomRecursoApoioLembreteEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'data',
        'titulo',
        'tipo',
        'conteudo_texto',
        'arquivo_video',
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
        'id_empresa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data' => ['required', 'valid_date'],
        'titulo' => ['required', 'max_length[255]'],
        'tipo' => ['required', 'exact_length[1]'],
        'conteudo_texto' => [],
        'arquivo_video' => ['max_length[255]', 'ext_in[arquivo_video,*]'],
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
