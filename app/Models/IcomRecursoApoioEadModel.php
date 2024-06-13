<?php

namespace App\Models;

use App\Entities\IcomRecursoApoioEadEntity;
use CodeIgniter\Model;

/**
 * @method IcomRecursoApoioEadEntity|array|null|object find($id = null)
 * @method IcomRecursoApoioEadEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method IcomRecursoApoioEadEntity|array|null|object first()
 */
class IcomRecursoApoioEadModel extends Model
{
    use UploadTrait;

    protected $table            = 'icom_sp_ead';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IcomRecursoApoioEadEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'titulo',
        'descricao',
        'tipo_arquivo',
        'arquivo_pdf',
        'arquivo_video',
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
        'titulo' => ['required', 'max_length[255]'],
        'descricao' => [],
        'tipo_arquivo' => ['required', 'exact_length[1]'],
        'arquivo_pdf' => ['max_length[255]', 'mime_in[arquivo_pdf,application/pdf]'],
        'arquivo_video' => ['max_length[255]', 'mime_in[arquivo_video,video/*]'],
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
