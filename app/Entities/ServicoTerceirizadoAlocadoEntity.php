<?php

namespace App\Entities;

use App\Entities\Relations\ServicoTerceirizadoAlocacaoTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Models\ServicoTerceirizadoPostoModel;
use App\Models\UsuarioModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocacao
 * @property int $id_usuario
 * @property string $nome
 * @property null|string $cargo
 * @property null|string $funcao
 * @property int|null $id_posto
 * @property string $tipo_horario
 * @property string $nivel
 * @property null|string $tipo_bck
 * @property Time|null $data_recesso
 * @property Time|null $data_retorno
 * @property int|null $id_usuario_bck
 * @property null|string $nome_bck
 * @property Time|null $data_desligamento
 * @property int|null $id_usuario_sub
 * @property null|string $nome_sub
 * @property float|null $dias_acrescidos
 * @property float|null $horas_acrescidas
 * @property float|null $total_acrescido
 * @property Time|null $total_faltas
 * @property Time|null $total_atrasos
 * @property Time|null $horas_saldo
 * @property Time|null $horas_saldo_acumulado
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read ServicoTerceirizadoPostoEntity|array|null $posto
 * @property-read UsuarioEntity|array|null $usuario_backup
 * @property-read UsuarioEntity|array|null $usuario_substituto
 */
class ServicoTerceirizadoAlocadoEntity extends Entity
{
    use ServicoTerceirizadoAlocacaoTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'id_usuario' => 'int',
        'nome' => 'string',
        'cargo' => '?string',
        'funcao' => '?string',
        'id_posto' => '?int',
        'tipo_horario' => 'string',
        'nivel' => 'string',
        'tipo_bck' => '?string',
        'data_recesso' => '?datetime',
        'data_retorno' => '?datetime',
        'id_usuario_bck' => '?int',
        'nome_bck' => '?string',
        'data_desligamento' => '?datetime',
        'id_usuario_sub' => '?int',
        'nome_sub' => '?string',
        'dias_acrescidos' => '?float',
        'horas_acrescidas' => '?float',
        'total_acrescido' => '?float',
        'total_faltas' => '?datetime',
        'total_atrasos' => '?datetime',
        'horas_saldo' => '?datetime',
        'horas_saldo_acumulado' => '?datetime',
    ];

    public function getPosto(): ServicoTerceirizadoPostoEntity|array|null
    {
        return $this->id_posto ? (new ServicoTerceirizadoPostoModel)->find($this->id_posto) : null;
    }

    public function getUsuarioBackup(): UsuarioEntity|array|null
    {
        return $this->id_usuario_bck ? (new UsuarioModel)->find($this->id_usuario_bck) : null;
    }

    public function getUsuarioSubstituto(): UsuarioEntity|array|null
    {
        return $this->id_usuario_sub ? (new UsuarioModel)->find($this->id_usuario_sub) : null;
    }
}
