<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaAlocadoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocado
 * @property int|null $periodo
 * @property int $id_cuidador
 * @property null|string $cuidador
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
 * @property int|null $substituicao_semestral
 * @property int|null $substituicao_eventual
 * @property int|null $total_dias_mes1
 * @property int|null $total_dias_mes2
 * @property int|null $total_dias_mes3
 * @property int|null $total_dias_mes4
 * @property int|null $total_dias_mes5
 * @property int|null $total_dias_mes6
 * @property int|null $total_dias_mes7
 * @property Time|null $dias_descontados_mes1
 * @property Time|null $dias_descontados_mes2
 * @property Time|null $dias_descontados_mes3
 * @property Time|null $dias_descontados_mes4
 * @property Time|null $dias_descontados_mes5
 * @property Time|null $dias_descontados_mes6
 * @property Time|null $dias_descontados_mes7
 * @property int|null $total_dias_sub1
 * @property int|null $total_dias_sub2
 * @property Time|null $total_horas_mes1
 * @property Time|null $total_horas_mes2
 * @property Time|null $total_horas_mes3
 * @property Time|null $total_horas_mes4
 * @property Time|null $total_horas_mes5
 * @property Time|null $total_horas_mes6
 * @property Time|null $total_horas_mes7
 * @property Time|null $total_horas_sub1
 * @property Time|null $total_horas_sub2
 * @property Time|null $horas_descontadas_mes1
 * @property Time|null $horas_descontadas_mes2
 * @property Time|null $horas_descontadas_mes3
 * @property Time|null $horas_descontadas_mes4
 * @property Time|null $horas_descontadas_mes5
 * @property Time|null $horas_descontadas_mes6
 * @property Time|null $horas_descontadas_mes7
 * @property Time|null $horas_descontadas_sub1
 * @property Time|null $horas_descontadas_sub2
 * @property Time|null $total_horas_faturadas_mes1
 * @property Time|null $total_horas_faturadas_mes2
 * @property Time|null $total_horas_faturadas_mes3
 * @property Time|null $total_horas_faturadas_mes4
 * @property Time|null $total_horas_faturadas_mes5
 * @property Time|null $total_horas_faturadas_mes6
 * @property Time|null $total_horas_faturadas_mes7
 * @property Time|null $total_horas_faturadas_sub1
 * @property Time|null $total_horas_faturadas_sub2
 * @property Time|null $total_descontos_mes1
 * @property Time|null $total_descontos_mes2
 * @property Time|null $total_descontos_mes3
 * @property Time|null $total_descontos_mes4
 * @property Time|null $total_descontos_mes5
 * @property Time|null $total_descontos_mes6
 * @property Time|null $total_descontos_mes7
 * @property Time|null $total_descontos_sub1
 * @property Time|null $total_descontos_sub2
 * @property float|null $valor_pagamento_mes1
 * @property float|null $valor_pagamento_mes2
 * @property float|null $valor_pagamento_mes3
 * @property float|null $valor_pagamento_mes4
 * @property float|null $valor_pagamento_mes5
 * @property float|null $valor_pagamento_mes6
 * @property float|null $valor_pagamento_mes7
 * @property float|null $valor_pagamento_sub1
 * @property float|null $valor_pagamento_sub2
 * @property float|null $valor_total_mes1
 * @property float|null $valor_total_mes2
 * @property float|null $valor_total_mes3
 * @property float|null $valor_total_mes4
 * @property float|null $valor_total_mes5
 * @property float|null $valor_total_mes6
 * @property float|null $valor_total_mes7
 * @property float|null $valor_total_sub1
 * @property float|null $valor_total_sub2
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaAlocadoTotalizacaoEntity extends Entity
{
    use EducacaoInclusivaAlocadoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocado' => 'int',
        'periodo' => '?int-bool',
        'id_cuidador' => 'int',
        'cuidador' => '?string',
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
        'substituicao_semestral' => '?int-bool',
        'substituicao_eventual' => '?int-bool',
        'total_dias_mes1' => '?int',
        'total_dias_mes2' => '?int',
        'total_dias_mes3' => '?int',
        'total_dias_mes4' => '?int',
        'total_dias_mes5' => '?int',
        'total_dias_mes6' => '?int',
        'total_dias_mes7' => '?int',
        'dias_descontados_mes1' => '?datetime',
        'dias_descontados_mes2' => '?datetime',
        'dias_descontados_mes3' => '?datetime',
        'dias_descontados_mes4' => '?datetime',
        'dias_descontados_mes5' => '?datetime',
        'dias_descontados_mes6' => '?datetime',
        'dias_descontados_mes7' => '?datetime',
        'total_dias_sub1' => '?int',
        'total_dias_sub2' => '?int',
        'total_horas_mes1' => '?datetime',
        'total_horas_mes2' => '?datetime',
        'total_horas_mes3' => '?datetime',
        'total_horas_mes4' => '?datetime',
        'total_horas_mes5' => '?datetime',
        'total_horas_mes6' => '?datetime',
        'total_horas_mes7' => '?datetime',
        'total_horas_sub1' => '?datetime',
        'total_horas_sub2' => '?datetime',
        'horas_descontadas_mes1' => '?datetime',
        'horas_descontadas_mes2' => '?datetime',
        'horas_descontadas_mes3' => '?datetime',
        'horas_descontadas_mes4' => '?datetime',
        'horas_descontadas_mes5' => '?datetime',
        'horas_descontadas_mes6' => '?datetime',
        'horas_descontadas_mes7' => '?datetime',
        'horas_descontadas_sub1' => '?datetime',
        'horas_descontadas_sub2' => '?datetime',
        'total_horas_faturadas_mes1' => '?datetime',
        'total_horas_faturadas_mes2' => '?datetime',
        'total_horas_faturadas_mes3' => '?datetime',
        'total_horas_faturadas_mes4' => '?datetime',
        'total_horas_faturadas_mes5' => '?datetime',
        'total_horas_faturadas_mes6' => '?datetime',
        'total_horas_faturadas_mes7' => '?datetime',
        'total_horas_faturadas_sub1' => '?datetime',
        'total_horas_faturadas_sub2' => '?datetime',
        'total_descontos_mes1' => '?datetime',
        'total_descontos_mes2' => '?datetime',
        'total_descontos_mes3' => '?datetime',
        'total_descontos_mes4' => '?datetime',
        'total_descontos_mes5' => '?datetime',
        'total_descontos_mes6' => '?datetime',
        'total_descontos_mes7' => '?datetime',
        'total_descontos_sub1' => '?datetime',
        'total_descontos_sub2' => '?datetime',
        'valor_pagamento_mes1' => '?float',
        'valor_pagamento_mes2' => '?float',
        'valor_pagamento_mes3' => '?float',
        'valor_pagamento_mes4' => '?float',
        'valor_pagamento_mes5' => '?float',
        'valor_pagamento_mes6' => '?float',
        'valor_pagamento_mes7' => '?float',
        'valor_pagamento_sub1' => '?float',
        'valor_pagamento_sub2' => '?float',
        'valor_total_mes1' => '?float',
        'valor_total_mes2' => '?float',
        'valor_total_mes3' => '?float',
        'valor_total_mes4' => '?float',
        'valor_total_mes5' => '?float',
        'valor_total_mes6' => '?float',
        'valor_total_mes7' => '?float',
        'valor_total_sub1' => '?float',
        'valor_total_sub2' => '?float',
    ];
}
