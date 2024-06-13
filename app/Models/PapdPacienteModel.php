<?php

namespace App\Models;

use App\Entities\PapdPacienteEntity;
use CodeIgniter\Model;

/**
 * @method PapdPacienteEntity|array|null|object find($id = null)
 * @method PapdPacienteEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method PapdPacienteEntity|array|null|object first()
 */
class PapdPacienteModel extends Model
{
    protected $table            = 'papd_pacientes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = PapdPacienteEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'nome',
        'cpf',
        'data_nascimento',
        'sexo',
        'id_deficiencia',
        'cadastro_municipal',
        'id_hipotese_diagnostica',
        'logradouro',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'cidade_nome',
        'estado',
        'cep',
        'nome_responsavel_1',
        'telefone_fixo_1',
        'nome_responsavel_2',
        'telefone_fixo_2',
        'telefone_celular_2',
        'data_ingresso',
        'data_inativo',
        'data_fila_espera',
        'data_afastamento',
        'contratante',
        'contrato',
        'id_instituicao',
        'status',
        'telefone_celular_1',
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
        'nome' => ['required', 'string', 'max_length[255]'],
        'cpf' => ['max_length[14]'],
        'data_nascimento' => ['required', 'valid_date'],
        'sexo' => ['required', 'in_list[]'],
        'id_deficiencia' => ['is_natural_no_zero', 'max_length[11]'],
        'cadastro_municipal' => ['max_length[30]'],
        'id_hipotese_diagnostica' => ['is_natural_no_zero', 'max_length[11]'],
        'logradouro' => ['max_length[255]'],
        'numero' => ['integer', 'max_length[11]'],
        'complemento' => ['max_length[255]'],
        'bairro' => ['max_length[50]'],
        'cidade' => ['integer', 'max_length[11]'],
        'cidade_nome' => ['max_length[255]'],
        'estado' => ['integer', 'max_length[2]'],
        'cep' => ['max_length[9]'],
        'nome_responsavel_1' => ['string', 'max_length[255]'],
        'telefone_fixo_1' => ['max_length[255]'],
        'nome_responsavel_2' => ['string', 'max_length[255]'],
        'telefone_fixo_2' => ['max_length[255]'],
        'telefone_celular_2' => ['max_length[255]'],
        'data_ingresso' => ['required', 'valid_date'],
        'data_inativo' => ['valid_date'],
        'data_fila_espera' => ['valid_date'],
        'data_afastamento' => ['valid_date'],
        'contratante' => ['max_length[255]'],
        'contrato' => ['max_length[255]'],
        'id_instituicao' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'status' => ['required', 'exact_length[1]'],
        'telefone_celular_1' => ['max_length[255]'],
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
