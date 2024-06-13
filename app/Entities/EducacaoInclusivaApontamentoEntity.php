<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaAlocadoTrait;
use App\Models\EducacaoInclusivaAlocadoHorarioModel;
use App\Models\UsuarioModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocado
 * @property Time $data
 * @property int|null $id_horario
 * @property int|null $periodo
 * @property Time|null $horario_inicio
 * @property string $status
 * @property int|null $id_usuario
 * @property int|null $id_alocado_sub1
 * @property int|null $id_alocado_sub2
 * @property Time|null $horario_entrada_1
 * @property Time|null $horario_saida_1
 * @property int|null $substituto_horario_1
 * @property Time|null $horario_entrada_2
 * @property Time|null $horario_saida_2
 * @property int|null $substituto_horario_2
 * @property Time|null $horario_entrada_3
 * @property Time|null $horario_saida_3
 * @property int|null $substituto_horario_3
 * @property Time|null $desconto
 * @property Time|null $desconto_1
 * @property Time|null $desconto_2
 * @property Time|null $desconto_3
 * @property Time|null $desconto_sub1
 * @property Time|null $desconto_sub2
 * @property null|string $observacoes
 * @property null|string $ocorrencia_cuidador_aluno
 * @property null|string $ocorrencia_professor
 * @property Time|null $criado_em
 * @property Time|null $atualizado_em
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EducacaoInclusivaAlocadoHorarioEntity|array|null $horario
 * @property-read UsuarioEntity|array|null $alocado_sub_1
 * @property-read UsuarioEntity|array|null $alocado_sub_2
 */
class EducacaoInclusivaApontamentoEntity extends Entity
{
    use EducacaoInclusivaAlocadoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocado' => 'int',
        'data' => 'datetime',
        'id_horario' => '?int',
        'periodo' => '?int-bool',
        'horario_inicio' => '?datetime',
        'status' => 'string',
        'id_usuario' => '?int',
        'id_alocado_sub1' => '?int',
        'id_alocado_sub2' => '?int',
        'horario_entrada_1' => '?datetime',
        'horario_saida_1' => '?datetime',
        'substituto_horario_1' => '?int-bool',
        'horario_entrada_2' => '?datetime',
        'horario_saida_2' => '?datetime',
        'substituto_horario_2' => '?int-bool',
        'horario_entrada_3' => '?datetime',
        'horario_saida_3' => '?datetime',
        'substituto_horario_3' => '?int-bool',
        'desconto' => '?datetime',
        'desconto_1' => '?datetime',
        'desconto_2' => '?datetime',
        'desconto_3' => '?datetime',
        'desconto_sub1' => '?datetime',
        'desconto_sub2' => '?datetime',
        'observacoes' => '?string',
        'ocorrencia_cuidador_aluno' => '?string',
        'ocorrencia_professor' => '?string',
        'criado_em' => '?timestamp',
        'atualizado_em' => '?timestamp',
    ];

    public function getHorario(): EducacaoInclusivaAlocadoHorarioEntity|array|null
    {
        return $this->id_horario ? (new EducacaoInclusivaAlocadoHorarioModel)->find($this->id_horario) : null;
    }

    public function getAlocadoSub1(): UsuarioEntity|array|null
    {
        return $this->id_alocado_sub1 ? (new UsuarioModel)->find($this->id_alocado_sub1) : null;
    }

    public function getAlocadoSub2(): UsuarioEntity|array|null
    {
        return $this->id_alocado_sub2 ? (new UsuarioModel)->find($this->id_alocado_sub2) : null;
    }
}
