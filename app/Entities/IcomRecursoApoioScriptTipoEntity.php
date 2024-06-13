<?php

namespace App\Entities;

use App\Models\IcomRecursoApoioScriptClienteModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_cliente
 * @property int $id_script_cliente
 * @property string $nome
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read IcomRecursoApoioScriptClienteEntity|array|null $script_cliente
 */
class IcomRecursoApoioScriptTipoEntity extends Entity
{
    protected $datamap = ['id_script_cliente' => 'id_cliente'];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_cliente' => 'int',
        'nome' => 'string',
    ];

    /**
     * @return IcomRecursoApoioScriptClienteEntity|array|null
     * @todo Renomear campo para "id_script_cliente"
     */
    public function getScriptCliente(): IcomRecursoApoioScriptClienteEntity|array|null
    {
        return $this->id_cliente ? (new IcomRecursoApoioScriptClienteModel)->find($this->id_cliente) : null;
    }
}
