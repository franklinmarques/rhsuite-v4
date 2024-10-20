<?php

namespace App\Models;

use App\Entities\EadCursoPaginaEntity;
use CodeIgniter\Model;

/**
 * @method EadCursoPaginaEntity|array|null|object find($id = null)
 * @method EadCursoPaginaEntity[]|array findAll(int $limit = 0, int $offset = 0)
 * @method EadCursoPaginaEntity|array|null|object first()
 */
class EadCursoPaginaModel extends Model
{
    use UploadTrait;

    protected $table            = 'ead_cursos_paginas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = EadCursoPaginaEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_curso',
        'ordem',
        'modulo',
        'titulo',
        'conteudo',
        'pdf',
        'url',
        'arquivo_video',
        'categoria_biblioteca',
        'titulo_biblioteca',
        'tags_biblioteca',
        'biblioteca',
        'audio',
        'video',
        'autoplay',
        'nota_corte',
        'id_pagina_aprovacao',
        'id_pagina_reprovacao',
        'aleatorizacao',
        'data_cadastro',
        'data_editado',
        'id_copia',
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
        'id_curso' => ['required', 'is_natural_no_zero', 'max_length[11]'],
        'ordem' => ['required', 'integer', 'max_length[11]'],
        'modulo' => ['required', 'max_length[20]'],
        'titulo' => ['required', 'max_length[255]'],
        'conteudo' => [],
        'pdf' => ['max_length[255]'],
        'url' => ['max_length[255]'],
        'arquivo_video' => ['max_length[255]'],
        'categoria_biblioteca' => ['integer', 'max_length[11]'],
        'titulo_biblioteca' => ['max_length[255]'],
        'tags_biblioteca' => ['max_length[255]'],
        'biblioteca' => ['integer', 'max_length[11]'],
        'audio' => ['max_length[255]'],
        'video' => ['max_length[255]'],
        'autoplay' => ['required', 'integer', 'max_length[1]'],
        'nota_corte' => ['integer', 'max_length[3]'],
        'id_pagina_aprovacao' => ['is_natural_no_zero', 'max_length[11]'],
        'id_pagina_reprovacao' => ['is_natural_no_zero', 'max_length[11]'],
        'aleatorizacao' => ['exact_length[1]'],
        'data_cadastro' => ['required', 'valid_date'],
        'data_editado' => ['valid_date'],
        'id_copia' => ['is_natural_no_zero', 'max_length[11]'],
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
