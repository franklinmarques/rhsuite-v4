<?php

namespace App\Entities;

use App\Models\IcomRecursoApoioComunicadoCategoriaModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_categoria
 * @property string $nome
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read IcomRecursoApoioComunicadoCategoriaEntity|array|null $categoria
 */
class IcomRecursoApoioComunicadoSubcategoriaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_categoria' => 'int',
        'nome' => 'string',
    ];

    public function getCategoria(): IcomRecursoApoioComunicadoCategoriaEntity|array|null
    {
        return $this->id_categoria ? (new IcomRecursoApoioComunicadoCategoriaModel)->find($this->id_categoria) : null;
    }
}
