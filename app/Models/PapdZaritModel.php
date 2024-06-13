<?php

namespace App\Models;

use App\Entities\PapdZaritEntity;
use CodeIgniter\Model;

/**
 * @method PapdZaritEntity|array|null|object find($id = null)
 * @method PapdZaritEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method PapdZaritEntity|array|null|object first()
 */
class PapdZaritModel extends Model
{
    protected $table            = 'papd_zarit';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = PapdZaritEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_paciente',
        'avaliador',
        'pessoa_pesquisada',
        'data_avaliacao',
        'zarit',
        'observacoes',
        'assistencia_excessiva',
        'tempo_desperdicado',
        'estresse_cotidiano',
        'constrangimento_alheio',
        'influencia_negativa',
        'futuro_receoso',
        'dependencia',
        'impacto_saude',
        'perda_privacidade',
        'perda_vida_social',
        'dependencia_exclusiva',
        'tempo_desgaste',
        'perda_controle',
        'duvida_prestatividade',
        'expectativa_qualidade',
        'sobrecarga',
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
        'id_paciente' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'avaliador' => ['required', 'max_length[255]'],
        'pessoa_pesquisada' => ['max_length[255]'],
        'data_avaliacao' => ['required', 'valid_date'],
        'zarit' => ['integer', 'max_length[3]'],
        'observacoes' => [],
        'assistencia_excessiva' => ['integer', 'max_length[1]'],
        'tempo_desperdicado' => ['integer', 'max_length[1]'],
        'estresse_cotidiano' => ['integer', 'max_length[1]'],
        'constrangimento_alheio' => ['integer', 'max_length[1]'],
        'influencia_negativa' => ['integer', 'max_length[1]'],
        'futuro_receoso' => ['integer', 'max_length[1]'],
        'dependencia' => ['integer', 'max_length[1]'],
        'impacto_saude' => ['integer', 'max_length[1]'],
        'perda_privacidade' => ['integer', 'max_length[1]'],
        'perda_vida_social' => ['integer', 'max_length[1]'],
        'dependencia_exclusiva' => ['integer', 'max_length[1]'],
        'tempo_desgaste' => ['integer', 'max_length[1]'],
        'perda_controle' => ['integer', 'max_length[1]'],
        'duvida_prestatividade' => ['integer', 'max_length[1]'],
        'expectativa_qualidade' => ['integer', 'max_length[1]'],
        'sobrecarga' => ['integer', 'max_length[1]'],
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
