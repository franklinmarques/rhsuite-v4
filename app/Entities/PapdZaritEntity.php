<?php

namespace App\Entities;

use App\Entities\Relations\PapdPacienteTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_paciente
 * @property string $avaliador
 * @property null|string $pessoa_pesquisada
 * @property Time $data_avaliacao
 * @property int|null $zarit
 * @property null|string $observacoes
 * @property int|null $assistencia_excessiva
 * @property int|null $tempo_desperdicado
 * @property int|null $estresse_cotidiano
 * @property int|null $constrangimento_alheio
 * @property int|null $influencia_negativa
 * @property int|null $futuro_receoso
 * @property int|null $dependencia
 * @property int|null $impacto_saude
 * @property int|null $perda_privacidade
 * @property int|null $perda_vida_social
 * @property int|null $dependencia_exclusiva
 * @property int|null $tempo_desgaste
 * @property int|null $perda_controle
 * @property int|null $duvida_prestatividade
 * @property int|null $expectativa_qualidade
 * @property int|null $sobrecarga
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class PapdZaritEntity extends Entity
{
    use PapdPacienteTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_paciente' => 'int',
        'avaliador' => 'string',
        'pessoa_pesquisada' => '?string',
        'data_avaliacao' => 'datetime',
        'zarit' => '?int',
        'observacoes' => '?string',
        'assistencia_excessiva' => '?int-bool',
        'tempo_desperdicado' => '?int-bool',
        'estresse_cotidiano' => '?int-bool',
        'constrangimento_alheio' => '?int-bool',
        'influencia_negativa' => '?int-bool',
        'futuro_receoso' => '?int-bool',
        'dependencia' => '?int-bool',
        'impacto_saude' => '?int-bool',
        'perda_privacidade' => '?int-bool',
        'perda_vida_social' => '?int-bool',
        'dependencia_exclusiva' => '?int-bool',
        'tempo_desgaste' => '?int-bool',
        'perda_controle' => '?int-bool',
        'duvida_prestatividade' => '?int-bool',
        'expectativa_qualidade' => '?int-bool',
        'sobrecarga' => '?int-bool',
    ];
}
