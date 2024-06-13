<?php

namespace App\Entities;

use App\Entities\Relations\EmpresaFuncaoTrait;
use App\Entities\Relations\EmpresaSetorTrait;
use App\Entities\Relations\UsuarioSupervisorTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_setor
 * @property int|null $id_supervisor
 * @property int $id_usuario
 * @property int $id_funcao
 * @property string $categoria
 * @property int|null $matricula
 * @property null|string $endereco_ip1
 * @property null|string $endereco_ip2
 * @property float|null $valor_hora_mei
 * @property Time|null $qtde_horas_mei
 * @property Time|null $qtde_horas_dia_mei
 * @property float|null $valor_mes_clt
 * @property Time|null $qtde_meses_clt
 * @property Time|null $qtde_horas_dia_clt
 * @property null|string $dia_semana
 * @property Time|null $horario_entrada
 * @property Time|null $horario_intervalo
 * @property Time|null $horario_retorno
 * @property Time|null $horario_saida
 * @property Time|null $horas_dia
 * @property Time|null $minutos_descanso_dia
 * @property null|string $dia_semana_extra_1
 * @property Time|null $horario_entrada_extra_1
 * @property Time|null $horario_intervalo_extra_1
 * @property Time|null $horario_retorno_extra_1
 * @property Time|null $horario_saida_extra_1
 * @property Time|null $horas_dia_extra_1
 * @property Time|null $minutos_descanso_dia_extra_1
 * @property null|string $dia_semana_extra_2
 * @property Time|null $horario_entrada_extra_2
 * @property Time|null $horario_intervalo_extra_2
 * @property Time|null $horario_retorno_extra_2
 * @property Time|null $horario_saida_extra_2
 * @property Time|null $horas_dia_extra_2
 * @property Time|null $minutos_descanso_dia_extra_2
 * @property Time|null $data_edicao
 * @property null|string $tipo_ultimo_evento
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomPostoEntity extends Entity
{
    use EmpresaFuncaoTrait, EmpresaSetorTrait, UsuarioSupervisorTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_setor' => 'int',
        'id_supervisor' => '?int',
        'id_usuario' => 'int',
        'id_funcao' => 'int',
        'categoria' => 'string',
        'matricula' => '?int',
        'endereco_ip1' => '?string',
        'endereco_ip2' => '?string',
        'valor_hora_mei' => '?float',
        'qtde_horas_mei' => '?datetime',
        'qtde_horas_dia_mei' => '?datetime',
        'valor_mes_clt' => '?float',
        'qtde_meses_clt' => '?datetime',
        'qtde_horas_dia_clt' => '?datetime',
        'dia_semana' => '?string',
        'horario_entrada' => '?datetime',
        'horario_intervalo' => '?datetime',
        'horario_retorno' => '?datetime',
        'horario_saida' => '?datetime',
        'horas_dia' => '?datetime',
        'minutos_descanso_dia' => '?datetime',
        'dia_semana_extra_1' => '?string',
        'horario_entrada_extra_1' => '?datetime',
        'horario_intervalo_extra_1' => '?datetime',
        'horario_retorno_extra_1' => '?datetime',
        'horario_saida_extra_1' => '?datetime',
        'horas_dia_extra_1' => '?datetime',
        'minutos_descanso_dia_extra_1' => '?datetime',
        'dia_semana_extra_2' => '?string',
        'horario_entrada_extra_2' => '?datetime',
        'horario_intervalo_extra_2' => '?datetime',
        'horario_retorno_extra_2' => '?datetime',
        'horario_saida_extra_2' => '?datetime',
        'horas_dia_extra_2' => '?datetime',
        'minutos_descanso_dia_extra_2' => '?datetime',
        'data_edicao' => '?datetime',
        'tipo_ultimo_evento' => '?string',
    ];
}
