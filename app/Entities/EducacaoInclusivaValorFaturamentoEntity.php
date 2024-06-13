<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaContratoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_contrato
 * @property int $ano
 * @property int $semestre
 * @property int|null $id_cargo
 * @property int $id_funcao
 * @property float|null $qtde_horas
 * @property float|null $valor
 * @property float|null $valor_pagamento
 * @property float|null $valor2
 * @property float|null $valor_pagamento2
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaValorFaturamentoEntity extends Entity
{
    use EducacaoInclusivaContratoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_contrato' => 'int',
        'ano' => 'int',
        'semestre' => 'int-bool',
        'id_cargo' => '?int',
        'id_funcao' => 'int',
        'qtde_horas' => '?float',
        'valor' => '?float',
        'valor_pagamento' => '?float',
        'valor2' => '?float',
        'valor_pagamento2' => '?float',
    ];
}
