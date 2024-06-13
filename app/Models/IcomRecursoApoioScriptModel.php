<?php

namespace App\Models;

use App\Entities\IcomRecursoApoioScriptEntity;
use CodeIgniter\Model;

/**
 * @method IcomRecursoApoioScriptEntity|array|null|object find($id = null)
 * @method IcomRecursoApoioScriptEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomRecursoApoioScriptEntity|array|null|object first()
 */
class IcomRecursoApoioScriptModel extends Model
{
    use UploadTrait;

    protected $table            = 'icom_sp_scripts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomRecursoApoioScriptEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_tipo',
        'data',
        'formato',
        'titulo',
        'conteudo',
        'arquivo_video',
        'arquivo_pdf',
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
        'id_tipo' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data' => ['required', 'valid_date'],
        'formato' => ['exact_length[1]'],
        'titulo' => ['required', 'max_length[50]'],
        'conteudo' => [],
        'arquivo_video' => ['max_length[255]', 'ext_in[arquivo_video,*]'],
        'arquivo_pdf' => ['max_length[255]', 'ext_in[arquivo_pdf,*]'],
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
