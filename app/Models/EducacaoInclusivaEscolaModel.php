<?php

namespace App\Models;

use App\Entities\EducacaoInclusivaEscolaEntity;
use CodeIgniter\Model;

/**
 * @method EducacaoInclusivaEscolaEntity|array|null|object find($id = null)
 * @method EducacaoInclusivaEscolaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EducacaoInclusivaEscolaEntity|array|null|object first()
 */
class EducacaoInclusivaEscolaModel extends Model
{
    protected $table            = 'ei_escolas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EducacaoInclusivaEscolaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nome',
        'id_diretoria',
        'codigo',
        'endereco',
        'numero',
        'complemento',
        'bairro',
        'municipio',
        'id_estado',
        'telefone',
        'telefone_contato',
        'email',
        'cep',
        'geolocalizacao_1',
        'geolocalizacao_2',
        'pessoas_contato',
        'periodo_manha',
        'periodo_tarde',
        'periodo_noite',
        'nome_diretor',
        'email_diretor',
        'nome_coordenador',
        'email_coordenador',
        'nome_administrativo',
        'email_administrativo',
        'unidade_apoio_1',
        'codigo_apoio_1',
        'unidade_apoio_2',
        'codigo_apoio_2',
        'unidade_apoio_3',
        'codigo_apoio_3',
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
        'id_diretoria' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'codigo' => ['integer', 'max_length[4]'],
        'endereco' => ['max_length[255]'],
        'numero' => ['integer', 'max_length[11]'],
        'complemento' => ['max_length[255]'],
        'bairro' => ['max_length[50]'],
        'municipio' => ['required', 'max_length[100]'],
        'id_estado' => ['is_natural_no_zero', 'max_length[11]'],
        'telefone' => ['max_length[30]'],
        'telefone_contato' => ['max_length[30]'],
        'email' => ['max_length[255]'],
        'cep' => ['max_length[20]'],
        'geolocalizacao_1' => ['max_length[30]'],
        'geolocalizacao_2' => ['max_length[30]'],
        'pessoas_contato' => [],
        'periodo_manha' => ['integer', 'max_length[1]'],
        'periodo_tarde' => ['integer', 'max_length[1]'],
        'periodo_noite' => ['integer', 'max_length[1]'],
        'nome_diretor' => ['string', 'max_length[255]'],
        'email_diretor' => ['max_length[255]'],
        'nome_coordenador' => ['string', 'max_length[255]'],
        'email_coordenador' => ['max_length[255]'],
        'nome_administrativo' => ['string', 'max_length[255]'],
        'email_administrativo' => ['max_length[255]'],
        'unidade_apoio_1' => ['max_length[100]'],
        'codigo_apoio_1' => ['integer', 'max_length[4]'],
        'unidade_apoio_2' => ['max_length[100]'],
        'codigo_apoio_2' => ['integer', 'max_length[4]'],
        'unidade_apoio_3' => ['max_length[100]'],
        'codigo_apoio_3' => ['integer', 'max_length[4]'],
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
