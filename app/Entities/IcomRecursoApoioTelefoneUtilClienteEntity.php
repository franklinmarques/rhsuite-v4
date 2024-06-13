<?php

namespace App\Entities;

use App\Entities\Relations\EstadoTrait;
use App\Entities\Relations\MunicipioTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Models\IcomRecursoApoioTelefoneUtilCategoriaModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int $id_categoria
 * @property string $nome
 * @property int|null $id_estado
 * @property int|null $id_cidade
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read IcomRecursoApoioTelefoneUtilCategoriaEntity|array|null $categoria
 */
class IcomRecursoApoioTelefoneUtilClienteEntity extends Entity
{
    use EstadoTrait, MunicipioTrait, UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_categoria' => 'int',
        'nome' => 'string',
        'id_estado' => '?int',
        'id_cidade' => '?int',
        'observacoes' => '?string',
    ];

    public function getCategoria(): IcomRecursoApoioTelefoneUtilCategoriaEntity|array|null
    {
        return $this->id_categoria ? (new IcomRecursoApoioTelefoneUtilCategoriaModel)->find($this->id_categoria) : null;
    }
}
