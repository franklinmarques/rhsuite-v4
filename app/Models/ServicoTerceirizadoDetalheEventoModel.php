<?php

namespace App\Models;

use App\Entities\ServicoTerceirizadoDetalheEventoEntity;
use CodeIgniter\Model;

/**
 * @method ServicoTerceirizadoDetalheEventoEntity|array|null|object find($id = null)
 * @method ServicoTerceirizadoDetalheEventoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method ServicoTerceirizadoDetalheEventoEntity|array|null|object first()
 */
class ServicoTerceirizadoDetalheEventoModel extends Model
{
    protected $table            = 'st_detalhes_eventos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = ServicoTerceirizadoDetalheEventoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'codigo',
        'nome',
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
        'codigo' => ['required', 'max_length[30]'],
        'nome' => ['required', 'string', 'max_length[255]'],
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
