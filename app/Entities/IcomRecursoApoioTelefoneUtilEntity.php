<?php

namespace App\Entities;

use App\Entities\Relations\IcomRecursoApoioTelefoneUtilClienteTrait;
use App\Models\IcomRecursoApoioTelefoneUtilServicoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_cliente
 * @property int $id_servico
 * @property string $descricao
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read IcomRecursoApoioTelefoneUtilServicoEntity|array|null $servico
 */
class IcomRecursoApoioTelefoneUtilEntity extends Entity
{
    use IcomRecursoApoioTelefoneUtilClienteTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_cliente' => 'int',
        'id_servico' => 'int',
        'descricao' => 'string',
        'observacoes' => '?string',
    ];

    public function getServico(): IcomRecursoApoioTelefoneUtilServicoEntity|array|null
    {
        return $this->id_servico ? (new IcomRecursoApoioTelefoneUtilServicoModel)->find($this->id_servico) : null;
    }
}
