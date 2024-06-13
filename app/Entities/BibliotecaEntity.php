<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property int $tipo
 * @property int $id_categoria
 * @property string $titulo
 * @property string $descricao
 * @property string $link
 * @property string $disciplina
 * @property string $ano_serie
 * @property string $tema_curricular
 * @property string $uso
 * @property string $licenca
 * @property string $produzido_por
 * @property string $tags
 * @property Time $data_cadastro
 * @property Time $data_editado
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class BibliotecaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'tipo' => 'int',
        'id_categoria' => 'int',
        'titulo' => 'string',
        'descricao' => 'string',
        'link' => 'string',
        'disciplina' => 'string',
        'ano_serie' => 'string',
        'tema_curricular' => 'string',
        'uso' => 'string',
        'licenca' => 'string',
        'produzido_por' => 'string',
        'tags' => 'string',
        'data_cadastro' => 'datetime',
        'data_editado' => 'datetime',
    ];
}
