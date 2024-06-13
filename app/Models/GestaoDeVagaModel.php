<?php

namespace App\Models;

use App\Entities\GestaoDeVagaEntity;
use CodeIgniter\Model;

/**
 * @method GestaoDeVagaEntity|array|null|object find($id = null)
 * @method GestaoDeVagaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method GestaoDeVagaEntity|array|null|object first()
 */
class GestaoDeVagaModel extends Model
{
    protected $table            = 'gestao_vagas';
    protected $primaryKey       = 'codigo';
    protected $useAutoIncrement = true;
    protected $returnType       = GestaoDeVagaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'codigo',
        'id_empresa',
        'data_abertura',
        'status',
        'id_requisicao_pessoal',
        'id_cargo',
        'id_funcao',
        'cargo_funcao_alternativo',
        'formacao_minima',
        'formacao_especifica_minima',
        'perfil_profissional_desejado',
        'quantidade',
        'estado_vaga',
        'cidade_vaga',
        'bairro_vaga',
        'tipo_vinculo',
        'remuneracao',
        'beneficios',
        'horario_trabalho',
        'contato_selecionador',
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
        'codigo' => ['required', 'is_natural_no_zero', 'is_unique', 'max_length[11]'],
        'id_empresa' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'data_abertura' => ['required', 'valid_date'],
        'status' => ['required', 'integer', 'max_length[1]'],
        'id_requisicao_pessoal' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'id_cargo' => ['is_natural_no_zero', 'max_length[11]'],
        'id_funcao' => ['is_natural_no_zero', 'max_length[11]'],
        'cargo_funcao_alternativo' => ['max_length[255]'],
        'formacao_minima' => ['integer', 'max_length[2]'],
        'formacao_especifica_minima' => ['max_length[65535]'],
        'perfil_profissional_desejado' => ['max_length[65535]'],
        'quantidade' => ['required', 'integer', 'max_length[11]'],
        'estado_vaga' => ['exact_length[2]'],
        'cidade_vaga' => ['max_length[100]'],
        'bairro_vaga' => ['max_length[255]'],
        'tipo_vinculo' => ['required', 'integer', 'max_length[1]'],
        'remuneracao' => ['required', 'decimal', 'max_length[10]'],
        'beneficios' => ['max_length[65535]'],
        'horario_trabalho' => ['max_length[65535]'],
        'contato_selecionador' => ['max_length[65535]'],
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
