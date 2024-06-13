<?php

namespace App\Entities;

use App\Entities\Relations\RecrutamentoModeloTrait;
use App\Entities\Relations\RequisicaoDePessoalCandidatoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_candidato
 * @property string $tipo_teste
 * @property int|null $id_modelo
 * @property null|string $nome
 * @property Time $data_inicio
 * @property Time|null $data_termino
 * @property int|null $minutos_duracao
 * @property null|string $aleatorizacao
 * @property Time|null $data_acesso
 * @property Time|null $data_envio
 * @property float|null $nota_aproveitamento
 * @property null|string $observacoes
 * @property null|string $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RequisicaoDePessoalTesteEntity extends Entity
{
    use RecrutamentoModeloTrait, RequisicaoDePessoalCandidatoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_candidato' => 'int',
        'tipo_teste' => 'string',
        'id_modelo' => '?int',
        'nome' => '?string',
        'data_inicio' => 'datetime',
        'data_termino' => '?datetime',
        'minutos_duracao' => '?int',
        'aleatorizacao' => '?string',
        'data_acesso' => '?datetime',
        'data_envio' => '?datetime',
        'nota_aproveitamento' => '?float',
        'observacoes' => '?string',
        'status' => '?string',
    ];
}
