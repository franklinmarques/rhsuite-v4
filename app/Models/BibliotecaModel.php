<?php

namespace App\Models;

use App\Entities\BibliotecaEntity;
use CodeIgniter\Model;

/**
 * @method BibliotecaEntity|array|null|object find($id = null)
 * @method BibliotecaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method BibliotecaEntity|array|null|object first()
 */
class BibliotecaModel extends Model
{
    protected $table            = 'biblioteca';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = BibliotecaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_usuario',
        'tipo',
        'id_categoria',
        'titulo',
        'descricao',
        'link',
        'disciplina',
        'ano_serie',
        'tema_curricular',
        'uso',
        'licenca',
        'produzido_por',
        'tags',
        'data_cadastro',
        'data_editado',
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
        'tipo' => ['required', 'integer', 'max_length[11]'],
        'id_categoria' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'titulo' => ['required', 'max_length[255]'],
        'descricao' => ['required'],
        'link' => ['required', 'max_length[255]'],
        'disciplina' => ['required', 'max_length[255]'],
        'ano_serie' => ['required', 'max_length[255]'],
        'tema_curricular' => ['required', 'max_length[255]'],
        'uso' => ['required', 'max_length[255]'],
        'licenca' => ['required', 'max_length[255]'],
        'produzido_por' => ['required', 'max_length[255]'],
        'tags' => ['required'],
        'data_cadastro' => ['required', 'valid_date'],
        'data_editado' => ['required', 'valid_date'],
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
