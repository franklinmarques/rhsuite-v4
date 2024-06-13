<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaAlocadoTrait;
use App\Entities\Relations\EducacaoInclusivaOrdemServicoHorarioTrait;
use App\Models\UsuarioModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocado
 * @property int|null $id_os_horario
 * @property int $dia_semana
 * @property int|null $periodo
 * @property null|string $cargo
 * @property null|string $cargo_mes2
 * @property null|string $cargo_mes3
 * @property null|string $cargo_mes4
 * @property null|string $cargo_mes5
 * @property null|string $cargo_mes6
 * @property null|string $cargo_mes7
 * @property null|string $funcao
 * @property null|string $funcao_mes2
 * @property null|string $funcao_mes3
 * @property null|string $funcao_mes4
 * @property null|string $funcao_mes5
 * @property null|string $funcao_mes6
 * @property null|string $funcao_mes7
 * @property Time|null $horario_inicio_mes1
 * @property Time|null $horario_inicio_mes2
 * @property Time|null $horario_inicio_mes3
 * @property Time|null $horario_inicio_mes4
 * @property Time|null $horario_inicio_mes5
 * @property Time|null $horario_inicio_mes6
 * @property Time|null $horario_inicio_mes7
 * @property Time|null $horario_termino_mes1
 * @property Time|null $horario_termino_mes2
 * @property Time|null $horario_termino_mes3
 * @property Time|null $horario_termino_mes4
 * @property Time|null $horario_termino_mes5
 * @property Time|null $horario_termino_mes6
 * @property Time|null $horario_termino_mes7
 * @property Time|null $total_horas_mes1
 * @property Time|null $total_horas_mes2
 * @property Time|null $total_horas_mes3
 * @property Time|null $total_horas_mes4
 * @property Time|null $total_horas_mes5
 * @property Time|null $total_horas_mes6
 * @property Time|null $total_horas_mes7
 * @property int $total_semanas_mes1
 * @property int $total_semanas_mes2
 * @property int $total_semanas_mes3
 * @property int $total_semanas_mes4
 * @property int $total_semanas_mes5
 * @property int $total_semanas_mes6
 * @property int $total_semanas_mes7
 * @property int|null $total_semanas_sub1
 * @property int|null $total_semanas_sub2
 * @property float|null $desconto_mes1
 * @property float|null $desconto_mes2
 * @property float|null $desconto_mes3
 * @property float|null $desconto_mes4
 * @property float|null $desconto_mes5
 * @property float|null $desconto_mes6
 * @property float|null $desconto_mes7
 * @property float|null $desconto_sub1
 * @property float|null $desconto_sub2
 * @property float|null $endosso_mes1
 * @property float|null $endosso_mes2
 * @property float|null $endosso_mes3
 * @property float|null $endosso_mes4
 * @property float|null $endosso_mes5
 * @property float|null $endosso_mes6
 * @property float|null $endosso_mes7
 * @property float|null $endosso_sub1
 * @property float|null $endosso_sub2
 * @property Time|null $total_mes1
 * @property Time|null $total_mes2
 * @property Time|null $total_mes3
 * @property Time|null $total_mes4
 * @property Time|null $total_mes5
 * @property Time|null $total_mes6
 * @property Time|null $total_mes7
 * @property Time|null $total_sub1
 * @property Time|null $total_sub2
 * @property Time|null $total_endossado_mes1
 * @property Time|null $total_endossado_mes2
 * @property Time|null $total_endossado_mes3
 * @property Time|null $total_endossado_mes4
 * @property Time|null $total_endossado_mes5
 * @property Time|null $total_endossado_mes6
 * @property Time|null $total_endossado_mes7
 * @property Time|null $total_endossado_sub1
 * @property Time|null $total_endossado_sub2
 * @property int|null $id_cuidador_sub1
 * @property null|string $cargo_sub1
 * @property null|string $funcao_sub1
 * @property Time|null $data_substituicao1
 * @property int|null $id_cuidador_sub2
 * @property null|string $cargo_sub2
 * @property null|string $funcao_sub2
 * @property Time|null $data_substituicao2
 * @property Time|null $data_inicio_contrato
 * @property Time|null $data_termino_contrato
 * @property float|null $valor_hora_operacional
 * @property Time|null $horas_mensais_custo
 * @property float|null $valor_hora_funcao
 * @property Time|null $data_inicio_real
 * @property Time|null $data_termino_real
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read UsuarioEntity|array|null $cuidador_sub_1
 * @property-read UsuarioEntity|array|null $cuidador_sub_2
 */
class EducacaoInclusivaAlocadoHorarioEntity extends Entity
{
    use EducacaoInclusivaAlocadoTrait, EducacaoInclusivaOrdemServicoHorarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocado' => 'int',
        'id_os_horario' => '?int',
        'dia_semana' => 'int',
        'periodo' => '?int-bool',
        'cargo' => '?string',
        'cargo_mes2' => '?string',
        'cargo_mes3' => '?string',
        'cargo_mes4' => '?string',
        'cargo_mes5' => '?string',
        'cargo_mes6' => '?string',
        'cargo_mes7' => '?string',
        'funcao' => '?string',
        'funcao_mes2' => '?string',
        'funcao_mes3' => '?string',
        'funcao_mes4' => '?string',
        'funcao_mes5' => '?string',
        'funcao_mes6' => '?string',
        'funcao_mes7' => '?string',
        'horario_inicio_mes1' => '?datetime',
        'horario_inicio_mes2' => '?datetime',
        'horario_inicio_mes3' => '?datetime',
        'horario_inicio_mes4' => '?datetime',
        'horario_inicio_mes5' => '?datetime',
        'horario_inicio_mes6' => '?datetime',
        'horario_inicio_mes7' => '?datetime',
        'horario_termino_mes1' => '?datetime',
        'horario_termino_mes2' => '?datetime',
        'horario_termino_mes3' => '?datetime',
        'horario_termino_mes4' => '?datetime',
        'horario_termino_mes5' => '?datetime',
        'horario_termino_mes6' => '?datetime',
        'horario_termino_mes7' => '?datetime',
        'total_horas_mes1' => '?datetime',
        'total_horas_mes2' => '?datetime',
        'total_horas_mes3' => '?datetime',
        'total_horas_mes4' => '?datetime',
        'total_horas_mes5' => '?datetime',
        'total_horas_mes6' => '?datetime',
        'total_horas_mes7' => '?datetime',
        'total_semanas_mes1' => 'int',
        'total_semanas_mes2' => 'int',
        'total_semanas_mes3' => 'int',
        'total_semanas_mes4' => 'int',
        'total_semanas_mes5' => 'int',
        'total_semanas_mes6' => 'int',
        'total_semanas_mes7' => 'int',
        'total_semanas_sub1' => '?int',
        'total_semanas_sub2' => '?int',
        'desconto_mes1' => '?float',
        'desconto_mes2' => '?float',
        'desconto_mes3' => '?float',
        'desconto_mes4' => '?float',
        'desconto_mes5' => '?float',
        'desconto_mes6' => '?float',
        'desconto_mes7' => '?float',
        'desconto_sub1' => '?float',
        'desconto_sub2' => '?float',
        'endosso_mes1' => '?float',
        'endosso_mes2' => '?float',
        'endosso_mes3' => '?float',
        'endosso_mes4' => '?float',
        'endosso_mes5' => '?float',
        'endosso_mes6' => '?float',
        'endosso_mes7' => '?float',
        'endosso_sub1' => '?float',
        'endosso_sub2' => '?float',
        'total_mes1' => '?datetime',
        'total_mes2' => '?datetime',
        'total_mes3' => '?datetime',
        'total_mes4' => '?datetime',
        'total_mes5' => '?datetime',
        'total_mes6' => '?datetime',
        'total_mes7' => '?datetime',
        'total_sub1' => '?datetime',
        'total_sub2' => '?datetime',
        'total_endossado_mes1' => '?datetime',
        'total_endossado_mes2' => '?datetime',
        'total_endossado_mes3' => '?datetime',
        'total_endossado_mes4' => '?datetime',
        'total_endossado_mes5' => '?datetime',
        'total_endossado_mes6' => '?datetime',
        'total_endossado_mes7' => '?datetime',
        'total_endossado_sub1' => '?datetime',
        'total_endossado_sub2' => '?datetime',
        'id_cuidador_sub1' => '?int',
        'cargo_sub1' => '?string',
        'funcao_sub1' => '?string',
        'data_substituicao1' => '?datetime',
        'id_cuidador_sub2' => '?int',
        'cargo_sub2' => '?string',
        'funcao_sub2' => '?string',
        'data_substituicao2' => '?datetime',
        'data_inicio_contrato' => '?datetime',
        'data_termino_contrato' => '?datetime',
        'valor_hora_operacional' => '?float',
        'horas_mensais_custo' => '?datetime',
        'valor_hora_funcao' => '?float',
        'data_inicio_real' => '?datetime',
        'data_termino_real' => '?datetime',
    ];

    public function getCuidadorSub1(): UsuarioEntity|array|null
    {
        return $this->id_cuidador_sub1 ? (new UsuarioModel)->find($this->id_cuidador_sub1) : null;
    }

    public function getCuidadorSub2(): UsuarioEntity|array|null
    {
        return $this->id_cuidador_sub2 ? (new UsuarioModel)->find($this->id_cuidador_sub2) : null;
    }
}
