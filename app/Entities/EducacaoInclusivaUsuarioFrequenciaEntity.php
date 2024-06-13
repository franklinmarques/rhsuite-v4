<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaEscolaTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property Time $data_evento
 * @property int $periodo_atual
 * @property Time|null $horario_entrada_1
 * @property Time|null $horario_entrada_real_1
 * @property Time|null $horario_saida_1
 * @property Time|null $horario_saida_real_1
 * @property Time|null $horario_entrada_2
 * @property Time|null $horario_entrada_real_2
 * @property Time|null $horario_saida_2
 * @property Time|null $horario_saida_real_2
 * @property Time|null $horario_entrada_3
 * @property Time|null $horario_entrada_real_3
 * @property Time|null $horario_saida_3
 * @property Time|null $horario_saida_real_3
 * @property null|string $observacoes
 * @property null|string $justificativa
 * @property null|string $avaliacao_justificativa
 * @property int|null $status_justificativa
 * @property int|null $id_escola
 * @property int|null $alunos
 * @property null|string $status_entrada_1
 * @property null|string $status_entrada_2
 * @property null|string $status_entrada_3
 * @property null|string $status_saida_1
 * @property null|string $status_saida_2
 * @property null|string $status_saida_3
 * @property int|null $automatico_entrada_1
 * @property int|null $automatico_saida_1
 * @property int|null $automatico_entrada_2
 * @property int|null $automatico_saida_2
 * @property int|null $automatico_entrada_3
 * @property int|null $automatico_saida_3
 * @property Time|null $criado_em
 * @property Time|null $atualizado_em
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaUsuarioFrequenciaEntity extends Entity
{
    use EducacaoInclusivaEscolaTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'data_evento' => 'datetime',
        'periodo_atual' => 'int-bool',
        'horario_entrada_1' => '?datetime',
        'horario_entrada_real_1' => '?datetime',
        'horario_saida_1' => '?datetime',
        'horario_saida_real_1' => '?datetime',
        'horario_entrada_2' => '?datetime',
        'horario_entrada_real_2' => '?datetime',
        'horario_saida_2' => '?datetime',
        'horario_saida_real_2' => '?datetime',
        'horario_entrada_3' => '?datetime',
        'horario_entrada_real_3' => '?datetime',
        'horario_saida_3' => '?datetime',
        'horario_saida_real_3' => '?datetime',
        'observacoes' => '?string',
        'justificativa' => '?string',
        'avaliacao_justificativa' => '?string',
        'status_justificativa' => '?int-bool',
        'id_escola' => '?int',
        'alunos' => '?int',
        'status_entrada_1' => '?string',
        'status_entrada_2' => '?string',
        'status_entrada_3' => '?string',
        'status_saida_1' => '?string',
        'status_saida_2' => '?string',
        'status_saida_3' => '?string',
        'automatico_entrada_1' => '?int-bool',
        'automatico_saida_1' => '?int-bool',
        'automatico_entrada_2' => '?int-bool',
        'automatico_saida_2' => '?int-bool',
        'automatico_entrada_3' => '?int-bool',
        'automatico_saida_3' => '?int-bool',
        'criado_em' => '?timestamp',
        'atualizado_em' => '?timestamp',
    ];
}
