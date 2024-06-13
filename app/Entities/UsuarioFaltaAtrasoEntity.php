<?php

namespace App\Entities;

use App\Entities\Relations\EmpresaAreaTrait;
use App\Entities\Relations\EmpresaDepartamentoTrait;
use App\Entities\Relations\EmpresaSetorTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Models\UsuarioModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int $id_usuario
 * @property int|null $id_colaborador
 * @property int $id_depto
 * @property int $id_area
 * @property int $id_setor
 * @property Time $data
 * @property int|null $falta
 * @property Time|null $horas_atraso
 * @property int|null $id_colaborador_sub
 * @property string $status
 * @property Time|null $glosa_horas
 * @property int|null $glosa_dias
 * @property Time|null $horario_entrada
 * @property Time|null $horario_intervalo
 * @property Time|null $horario_retorno
 * @property Time|null $horario_saida
 * @property Time|null $apontamento_positivo
 * @property Time|null $apontamento_negativo
 * @property Time|null $desconto_folha
 * @property int|null $id_detalhes
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read UsuarioEntity|array|null $colaborador
 * @property-read UsuarioEntity|array|null $colaborador_substituto
 */
class UsuarioFaltaAtrasoEntity extends Entity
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
        'id_colaborador' => '?int',
        'id_depto' => 'int',
        'id_area' => 'int',
        'id_setor' => 'int',
        'data' => 'datetime',
        'falta' => '?int-bool',
        'horas_atraso' => '?datetime',
        'id_colaborador_sub' => '?int',
        'status' => 'string',
        'glosa_horas' => '?datetime',
        'glosa_dias' => '?int',
        'horario_entrada' => '?datetime',
        'horario_intervalo' => '?datetime',
        'horario_retorno' => '?datetime',
        'horario_saida' => '?datetime',
        'apontamento_positivo' => '?datetime',
        'apontamento_negativo' => '?datetime',
        'desconto_folha' => '?datetime',
        'id_detalhes' => '?int',
        'observacoes' => '?string',
    ];

    public function getColaborador(): UsuarioEntity|array|null
    {
        return (new UsuarioModel)->find($this->id_colaborador);
    }

    public function getColaboradorSubstituto(): UsuarioEntity|array|null
    {
        return (new UsuarioModel)->find($this->id_colaborador_sub);
    }
}
