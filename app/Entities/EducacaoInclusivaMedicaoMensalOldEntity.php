<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $depto
 * @property int $id_diretoria
 * @property int|null $id_supervisor
 * @property int $ano
 * @property int $semestre
 * @property int|null $total_escolas_mes1
 * @property int|null $total_escolas_mes2
 * @property int|null $total_escolas_mes3
 * @property int|null $total_escolas_mes4
 * @property int|null $total_escolas_mes5
 * @property int|null $total_escolas_mes6
 * @property int|null $total_escolas_mes7
 * @property int|null $total_alunos_mes1
 * @property int|null $total_alunos_mes2
 * @property int|null $total_alunos_mes3
 * @property int|null $total_alunos_mes4
 * @property int|null $total_alunos_mes5
 * @property int|null $total_alunos_mes6
 * @property int|null $total_alunos_mes7
 * @property null|string $total_horas_mes1
 * @property null|string $total_horas_mes2
 * @property null|string $total_horas_mes3
 * @property null|string $total_horas_mes4
 * @property null|string $total_horas_mes5
 * @property null|string $total_horas_mes6
 * @property null|string $total_horas_mes7
 * @property float|null $valor_total_mes1
 * @property float|null $valor_total_mes2
 * @property float|null $valor_total_mes3
 * @property float|null $valor_total_mes4
 * @property float|null $valor_total_mes5
 * @property float|null $valor_total_mes6
 * @property float|null $valor_total_mes7
 * @property null|string $observacoes_mes1
 * @property null|string $observacoes_mes2
 * @property null|string $observacoes_mes3
 * @property null|string $observacoes_mes4
 * @property null|string $observacoes_mes5
 * @property null|string $observacoes_mes6
 * @property null|string $observacoes_mes7
 */
class EducacaoInclusivaMedicaoMensalOldEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = [];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'depto' => 'string',
        'id_diretoria' => 'int',
        'id_supervisor' => '?int',
        'ano' => 'int',
        'semestre' => 'int-bool',
        'total_escolas_mes1' => '?int',
        'total_escolas_mes2' => '?int',
        'total_escolas_mes3' => '?int',
        'total_escolas_mes4' => '?int',
        'total_escolas_mes5' => '?int',
        'total_escolas_mes6' => '?int',
        'total_escolas_mes7' => '?int',
        'total_alunos_mes1' => '?int',
        'total_alunos_mes2' => '?int',
        'total_alunos_mes3' => '?int',
        'total_alunos_mes4' => '?int',
        'total_alunos_mes5' => '?int',
        'total_alunos_mes6' => '?int',
        'total_alunos_mes7' => '?int',
        'total_horas_mes1' => '?string',
        'total_horas_mes2' => '?string',
        'total_horas_mes3' => '?string',
        'total_horas_mes4' => '?string',
        'total_horas_mes5' => '?string',
        'total_horas_mes6' => '?string',
        'total_horas_mes7' => '?string',
        'valor_total_mes1' => '?float',
        'valor_total_mes2' => '?float',
        'valor_total_mes3' => '?float',
        'valor_total_mes4' => '?float',
        'valor_total_mes5' => '?float',
        'valor_total_mes6' => '?float',
        'valor_total_mes7' => '?float',
        'observacoes_mes1' => '?string',
        'observacoes_mes2' => '?string',
        'observacoes_mes3' => '?string',
        'observacoes_mes4' => '?string',
        'observacoes_mes5' => '?string',
        'observacoes_mes6' => '?string',
        'observacoes_mes7' => '?string',
    ];
}
