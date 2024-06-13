<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaCoordenadorAprovacaoEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaCoordenadorAprovacaoEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaCoordenadorAprovacaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaCoordenadorAprovacaoEntity|array|null|object first()
 */
class EducacaoInclusivaCoordenadorAprovacaoModel extends Model
{
    use UploadTrait;

    protected $table            = 'ei_coordenadores_aprovacoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaCoordenadorAprovacaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'id_aprovador',
        'ano_referencia',
        'semestre_referencia',
        'mes_referencia',
        'cliente_aprovacao',
        'depto_aprovacao',
        'cargo_aprovacao',
        'data_liberacao',
        'arquivo_assinatura_aprovacao',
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
        'id_aprovador' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'ano_referencia' => ['required', 'integer', 'max_length[4]'],
        'semestre_referencia' => ['required', 'integer', 'max_length[1]'],
        'mes_referencia' => ['required', 'integer', 'max_length[2]'],
        'cliente_aprovacao' => ['max_length[255]'],
        'depto_aprovacao' => ['max_length[255]'],
        'cargo_aprovacao' => ['max_length[255]'],
        'data_liberacao' => ['required', 'valid_date'],
        'arquivo_assinatura_aprovacao' => ['max_length[255]', 'ext_in[arquivo_assinatura_aprovacao,jpeg,jpg,png]'],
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
