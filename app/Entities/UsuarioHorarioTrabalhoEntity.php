<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property string $turno
 * @property int|null $domingo
 * @property int|null $segunda_feira
 * @property int|null $terca_feira
 * @property int|null $quarta_feira
 * @property int|null $quinta_feira
 * @property int|null $sexta_feira
 * @property int|null $sabado
 * @property Time $horas_dia
 * @property Time|null $minutos_descanso_dia
 * @property Time $horario_entrada
 * @property Time|null $horario_intervalo
 * @property Time|null $horario_retorno
 * @property Time $horario_saida
 * @property int|null $sem_intervalo
 * @property Time $data_cadastro
 * @property Time|null $data_edicao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class UsuarioHorarioTrabalhoEntity extends Entity
{
    use UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'turno' => 'string',
        'domingo' => '?int-bool',
        'segunda_feira' => '?int-bool',
        'terca_feira' => '?int-bool',
        'quarta_feira' => '?int-bool',
        'quinta_feira' => '?int-bool',
        'sexta_feira' => '?int-bool',
        'sabado' => '?int-bool',
        'horas_dia' => 'datetime',
        'minutos_descanso_dia' => '?datetime',
        'horario_entrada' => 'datetime',
        'horario_intervalo' => '?datetime',
        'horario_retorno' => '?datetime',
        'horario_saida' => 'datetime',
        'sem_intervalo' => '?int-bool',
        'data_cadastro' => 'datetime',
        'data_edicao' => '?datetime',
    ];
}
