<?php

namespace App\Models;

use App\Entities\IcomRecursoApoioFaqEntity;
use CodeIgniter\Model;

/**
 * @method IcomRecursoApoioFaqEntity|array|null|object find($id = null)
 * @method IcomRecursoApoioFaqEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomRecursoApoioFaqEntity|array|null|object first()
 */
class IcomRecursoApoioFaqModel extends Model
{
    use UploadTrait;

    protected $table            = 'icom_sp_faqs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomRecursoApoioFaqEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_cliente',
        'data',
        'formato',
        'titulo',
        'pergunta',
        'resposta',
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
        'id_cliente' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data' => ['required', 'valid_date'],
        'formato' => ['exact_length[1]'],
        'titulo' => ['required', 'max_length[50]'],
        'pergunta' => [],
        'resposta' => [],
        'arquivo_video' => ['max_length[255]', 'mime_in[arquivo_video,video/*]'],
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
