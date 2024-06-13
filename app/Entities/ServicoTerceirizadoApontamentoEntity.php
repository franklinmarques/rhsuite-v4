<?php

namespace App\Entities;

use App\Entities\Relations\ServicoTerceirizadoAlocacaoTrait;
use App\Models\ServicoTerceirizadoDetalheEventoModel;
use App\Models\UsuarioModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocado
 * @property Time $data
 * @property Time|null $hora_entrada
 * @property Time|null $hora_intervalo
 * @property Time|null $hora_retorno
 * @property Time|null $hora_saida
 * @property int|null $qtde_dias
 * @property Time|null $hora_atraso
 * @property int|null $qtde_req
 * @property int|null $qtde_rev
 * @property Time|null $apontamento_extra
 * @property Time|null $apontamento_desc
 * @property Time|null $apontamento_saldo
 * @property Time|null $apontamento_saldo_old
 * @property Time|null $hora_glosa
 * @property int|null $id_detalhe_evento
 * @property null|string $observacoes
 * @property string $status
 * @property int|null $id_usuario_alocado_bck
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read ServicoTerceirizadoDetalheEventoEntity|array|null $detalhe_evento
 * @property-read UsuarioEntity|array|null $usuario_alocado_backup
 */
class ServicoTerceirizadoApontamentoEntity extends Entity
{
    use ServicoTerceirizadoAlocacaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocado' => 'int',
        'data' => 'datetime',
        'hora_entrada' => '?datetime',
        'hora_intervalo' => '?datetime',
        'hora_retorno' => '?datetime',
        'hora_saida' => '?datetime',
        'qtde_dias' => '?int',
        'hora_atraso' => '?datetime',
        'qtde_req' => '?int',
        'qtde_rev' => '?int',
        'apontamento_extra' => '?datetime',
        'apontamento_desc' => '?datetime',
        'apontamento_saldo' => '?datetime',
        'apontamento_saldo_old' => '?datetime',
        'hora_glosa' => '?datetime',
        'id_detalhe_evento' => '?int',
        'observacoes' => '?string',
        'status' => 'string',
        'id_usuario_alocado_bck' => '?int',
    ];

    public function getDetalheEvento(): ServicoTerceirizadoDetalheEventoEntity|array|null
    {
        return $this->id_detalhe_evento ? (new ServicoTerceirizadoDetalheEventoModel)->find($this->id_detalhe_evento) : null;
    }

    public function getUsuarioAlocadoBackup(): UsuarioEntity|array|null
    {
        return $this->id_usuario_alocado_bck ? (new UsuarioModel)->find($this->id_usuario_alocado_bck) : null;
    }
}
