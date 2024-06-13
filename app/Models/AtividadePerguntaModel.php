<?php

namespace App\Models;

use App\Entities\AtividadePerguntaEntity;
use CodeIgniter\Model;

/**
 * @method AtividadePerguntaEntity|array|null|object find($id = null)
 * @method AtividadePerguntaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method AtividadePerguntaEntity|array|null|object first()
 */
class AtividadePerguntaModel extends Model
{
    protected $table            = 'atividadesperguntas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = AtividadePerguntaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'pagina',
        'tipo',
        'pergunta',
        'respostacorreta',
        'respostaerrada',
        'copia_de',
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
        'pagina' => ['required', 'integer', 'max_length[11]'],
        'tipo' => ['required', 'integer', 'max_length[1]'],
        'pergunta' => ['required'],
        'respostacorreta' => ['required'],
        'respostaerrada' => ['required'],
        'copia_de' => ['required', 'integer', 'max_length[11]'],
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
