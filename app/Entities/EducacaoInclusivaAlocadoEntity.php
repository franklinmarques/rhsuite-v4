<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaAlocacaoEscolaTrait;
use App\Entities\Relations\EducacaoInclusivaOrdemServicoProfissionalTrait;
use App\Entities\Relations\UsuarioCuidadorTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocacao_escola
 * @property int|null $id_os_profissional
 * @property int|null $id_cuidador
 * @property null|string $cuidador
 * @property float|null $valor_hora
 * @property float|null $valor_hora_operacional
 * @property float|null $valor_hora_pagamento
 * @property float|null $horas_diarias
 * @property float|null $horas_semanais
 * @property float|null $qtde_dias
 * @property float|null $horas_semestre
 * @property int $total_dias_letivos
 * @property Time|null $data_inicio_contrato
 * @property Time|null $data_termino_contrato
 * @property Time|null $horas_mensais_custo
 * @property float|null $valor_total
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaAlocadoEntity extends Entity
{
    use EducacaoInclusivaAlocacaoEscolaTrait,
        EducacaoInclusivaOrdemServicoProfissionalTrait,
        UsuarioCuidadorTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocacao_escola' => 'int',
        'id_os_profissional' => '?int',
        'id_cuidador' => '?int',
        'cuidador' => '?string',
        'valor_hora' => '?float',
        'valor_hora_operacional' => '?float',
        'valor_hora_pagamento' => '?float',
        'horas_diarias' => '?float',
        'horas_semanais' => '?float',
        'qtde_dias' => '?float',
        'horas_semestre' => '?float',
        'total_dias_letivos' => 'int',
        'data_inicio_contrato' => '?datetime',
        'data_termino_contrato' => '?datetime',
        'horas_mensais_custo' => '?datetime',
        'valor_total' => '?float',
    ];
}
