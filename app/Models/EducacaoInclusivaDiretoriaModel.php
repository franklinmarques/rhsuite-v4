<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaDiretoriaEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaDiretoriaEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaDiretoriaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaDiretoriaEntity|array|null|object first()
 */
class EducacaoInclusivaDiretoriaModel extends Model
{
    use UploadTrait;

    protected $table            = 'ei_diretorias';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaDiretoriaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nome',
        'alias',
        'id_empresa',
        'depto',
        'municipio',
        'telefone',
        'id_coordenador',
        'nome_supervisor',
        'email_supervisor',
        'nome_coordenador',
        'email_coordenador',
        'nome_administrativo',
        'email_administrativo',
        'depto_cliente',
        'cargo_coordenador',
        'cargo_supervisor',
        'assinatura_digital_coordenador',
        'senha_exclusao',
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
        'nome' => ['required', 'string', 'max_length[100]'],
        'alias' => ['max_length[100]'],
        'id_empresa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'depto' => ['required', 'max_length[255]'],
        'municipio' => ['required', 'max_length[100]'],
        'telefone' => ['max_length[30]'],
        'id_coordenador' => ['is_natural_no_zero', 'max_length[11]'],
        'nome_supervisor' => ['string', 'max_length[255]'],
        'email_supervisor' => ['max_length[255]'],
        'nome_coordenador' => ['string', 'max_length[255]'],
        'email_coordenador' => ['max_length[255]'],
        'nome_administrativo' => ['string', 'max_length[255]'],
        'email_administrativo' => ['max_length[255]'],
        'depto_cliente' => ['max_length[255]'],
        'cargo_coordenador' => ['max_length[255]'],
        'cargo_supervisor' => ['max_length[255]'],
        'assinatura_digital_coordenador' => ['max_length[255]', 'ext_in[assinatura_digital_coordenador,jpeg,jpg,png]'],
        'senha_exclusao' => ['max_length[255]'],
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
