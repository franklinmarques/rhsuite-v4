<?php

namespace App\Models;

use App\Entities\GeolocalizacaoEntity;
use CodeIgniter\Model;

/**
 * @method GeolocalizacaoEntity|array|null|object find($id = null)
 * @method GeolocalizacaoEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method GeolocalizacaoEntity|array|null|object first()
 */
class GeolocalizacaoModel extends Model
{
    protected $table            = 'geolocalizacoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = GeolocalizacaoEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_empresa',
        'local',
        'endereco',
        'numero',
        'bairro',
        'id_cidade',
        'id_estado',
        'latitude',
        'longitude',
        'email',
        'usuario',
        'senha',
        'ativo',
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
        'local' => ['max_length[255]'],
        'endereco' => ['max_length[255]'],
        'numero' => ['integer', 'max_length[11]'],
        'bairro' => ['max_length[255]'],
        'id_cidade' => ['is_natural_no_zero', 'max_length[11]'],
        'id_estado' => ['is_natural_no_zero', 'max_length[11]'],
        'latitude' => ['max_length[10]'],
        'longitude' => ['max_length[10]'],
        'email' => ['max_length[255]'],
        'usuario' => ['max_length[255]'],
        'senha' => ['max_length[255]'],
        'ativo' => ['required', 'integer', 'max_length[1]'],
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
