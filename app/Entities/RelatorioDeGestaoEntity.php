<?php

namespace App\Entities;

use App\Entities\Relations\EmpresaAreaTrait;
use App\Entities\Relations\EmpresaDepartamentoTrait;
use App\Entities\Relations\EmpresaSetorTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int $id_usuario
 * @property int|null $id_depto
 * @property int|null $id_area
 * @property int|null $id_setor
 * @property int $mes_referencia
 * @property int $ano_referencia
 * @property Time $data_fechamento
 * @property null|string $indicadores
 * @property null|string $riscos_oportunidades
 * @property null|string $ocorrencias
 * @property null|string $necessidades_investimentos
 * @property null|string $objetivos_imediatos
 * @property null|string $objetivos_futuros
 * @property null|string $parecer_final
 * @property null|string $observacoes
 * @property string $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RelatorioDeGestaoEntity extends Entity
{
    use EmpresaAreaTrait,
        EmpresaDepartamentoTrait,
        EmpresaSetorTrait,
        UsuarioEmpresaTrait,
        UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_usuario' => 'int',
        'id_depto' => '?int',
        'id_area' => '?int',
        'id_setor' => '?int',
        'mes_referencia' => 'int-bool',
        'ano_referencia' => 'int',
        'data_fechamento' => 'datetime',
        'indicadores' => '?string',
        'riscos_oportunidades' => '?string',
        'ocorrencias' => '?string',
        'necessidades_investimentos' => '?string',
        'objetivos_imediatos' => '?string',
        'objetivos_futuros' => '?string',
        'parecer_final' => '?string',
        'observacoes' => '?string',
        'status' => 'string',
    ];
}
