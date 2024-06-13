<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property null|string $laudo_comportamental_padrao
 * @property string $perfil_preponderante
 * @property string $atitude_primaria
 * @property string $atitude_secundaria
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class PesquisaJungEstiloEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'laudo_comportamental_padrao' => '?string',
        'perfil_preponderante' => 'string',
        'atitude_primaria' => 'string',
        'atitude_secundaria' => 'string',
    ];
}
