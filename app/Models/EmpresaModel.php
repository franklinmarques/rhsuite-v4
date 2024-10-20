<?php

namespace App\Models;

use App\Entities\EmpresaEntity;
use CodeIgniter\Model;

/**
 * @method EmpresaEntity|array|null|object find($id = null)
 * @method EmpresaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EmpresaEntity|array|null|object first()
 */
class EmpresaModel extends Model
{
    use UploadTrait;

    protected $table            = 'empresas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EmpresaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'nome',
        'url',
        'foto',
        'foto_descricao',
        'cabecalho',
        'imagem_inicial',
        'tipo_tela_inicial',
        'imagem_fundo',
        'video_fundo',
        'assinatura_digital',
        'hash_acesso',
        'max_colaboradores',
        'visualizacao_pilula_conhecimento',
        'visualizacao_rodape',
        'status',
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
        'nome' => ['required', 'string', 'max_length[255]'],
        'url' => ['required', 'max_length[255]'],
        'foto' => ['required', 'max_length[255]'],
        'foto_descricao' => ['max_length[255]'],
        'cabecalho' => [],
        'imagem_inicial' => ['required'],
        'tipo_tela_inicial' => ['required', 'integer', 'max_length[1]'],
        'imagem_fundo' => [],
        'video_fundo' => [],
        'assinatura_digital' => [],
        'hash_acesso' => [],
        'max_colaboradores' => ['integer', 'max_length[11]'],
        'visualizacao_pilula_conhecimento' => ['integer', 'max_length[1]'],
        'visualizacao_rodape' => ['integer', 'max_length[1]'],
        'status' => ['integer', 'max_length[2]'],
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
