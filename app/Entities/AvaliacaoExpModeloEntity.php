<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Models\AvaliacaoExpModeloModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property string $tipo
 * @property null|string $observacao
 * @property int|null $id_copia
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read UsuarioEntity|array|null $empresa
 * @property-read self|array|null $copia
 */
class AvaliacaoExpModeloEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'tipo' => 'string',
        'observacao' => '?string',
        'id_copia' => '?int',
    ];

    public function getCopia(): self|array|null
    {
        return $this->id_copia ? (new AvaliacaoExpModeloModel)->find($this->id_copia) : null;
    }
}
