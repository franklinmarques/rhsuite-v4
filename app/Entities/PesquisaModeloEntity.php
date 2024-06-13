<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property string $tipo
 * @property null|string $observacoes
 * @property null|string $instrucoes
 * @property int $exclusao_bloqueada
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class PesquisaModeloEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'tipo' => 'string',
        'observacoes' => '?string',
        'instrucoes' => '?string',
        'exclusao_bloqueada' => 'int-bool',
    ];

//    public function setExclusaoBloqueada($value = 0): void
//    {
//        $this->attributes['exclusao_bloqueada'] = $value;
//    }
}
