<?php

namespace App\Models;

use App\Entities\UsuarioDocumentoEntity;
use CodeIgniter\Model;

/**
 * @method UsuarioDocumentoEntity|array|null|object find($id = null)
 * @method UsuarioDocumentoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method UsuarioDocumentoEntity|array|null|object first()
 */
class UsuarioDocumentoModel extends Model
{
    use UploadTrait;

    protected $table            = 'usuarios_documentos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = UsuarioDocumentoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'tipo',
        'nome',
        'arquivo',
        'data_inicio',
        'data_termino',
        'valor_hora_periodo',
        'valor_mensal',
        'qtde_horas_mensais',
        'localidade',
        'status_ativo',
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
        'id_usuario' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'tipo' => ['required', 'integer', 'max_length[1]'],
        'nome' => ['required', 'string', 'max_length[255]'],
        'arquivo' => ['max_length[255]'],
        'data_inicio' => ['valid_date'],
        'data_termino' => ['valid_date'],
        'valor_hora_periodo' => ['decimal', 'max_length[10]'],
        'valor_mensal' => ['decimal', 'max_length[10]'],
        'qtde_horas_mensais' => [],
        'localidade' => [],
        'status_ativo' => ['integer', 'max_length[1]'],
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
