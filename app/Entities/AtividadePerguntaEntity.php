<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $pagina
 * @property int $tipo
 * @property string $pergunta
 * @property string $respostacorreta
 * @property string $respostaerrada
 * @property int $copia_de
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AtividadePerguntaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'pagina' => 'int',
        'tipo' => 'int',
        'pergunta' => 'string',
        'respostacorreta' => 'string',
        'respostaerrada' => 'string',
        'copia_de' => 'int',
    ];
}
