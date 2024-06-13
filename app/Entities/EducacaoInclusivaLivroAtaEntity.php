<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaAlocadoTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int|null $id_usuario_frequencia
 * @property int $id_usuario
 * @property Time $data
 * @property int|null $periodo
 * @property null|string $periodo_relatorio
 * @property Time|null $data_inicio_periodo
 * @property Time|null $data_termino_periodo
 * @property null|string $profissional
 * @property null|string $alunos
 * @property null|string $curso
 * @property null|string $modulo
 * @property null|string $escola
 * @property null|string $atividades_realizadas
 * @property null|string $dificuldades_encontradas
 * @property null|string $sugestoes_observacoes
 * @property int|null $id_alocado
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaLivroAtaEntity extends Entity
{
    use EducacaoInclusivaAlocadoTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario_frequencia' => '?int',
        'id_usuario' => 'int',
        'data' => 'datetime',
        'periodo' => '?int-bool',
        'periodo_relatorio' => '?string',
        'data_inicio_periodo' => '?datetime',
        'data_termino_periodo' => '?datetime',
        'profissional' => '?string',
        'alunos' => '?string',
        'curso' => '?string',
        'modulo' => '?string',
        'escola' => '?string',
        'atividades_realizadas' => '?string',
        'dificuldades_encontradas' => '?string',
        'sugestoes_observacoes' => '?string',
        'id_alocado' => '?int',
    ];
}
