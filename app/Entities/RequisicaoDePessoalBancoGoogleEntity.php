<?php

namespace App\Entities;

use App\Entities\Relations\RequisicaoDePessoalTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_requisicao
 * @property int $cliente
 * @property string $nome_candidato
 * @property int $cargo
 * @property int $cidade
 * @property int|null $deficiencia
 * @property null|string $telefone
 * @property int|null $fonte_contratacao
 * @property Time|null $data_captacao
 * @property Time|null $data_entrevista_rh
 * @property int|null $resultado_entrevista_rh
 * @property Time|null $data_entrevista_cliente
 * @property int|null $resultado_entrevista_cliente
 * @property int|null $status
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RequisicaoDePessoalBancoGoogleEntity extends Entity
{
    use RequisicaoDePessoalTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_requisicao' => 'int',
        'cliente' => 'int',
        'nome_candidato' => 'string',
        'cargo' => 'int',
        'cidade' => 'int',
        'deficiencia' => '?int',
        'telefone' => '?string',
        'fonte_contratacao' => '?int',
        'data_captacao' => '?datetime',
        'data_entrevista_rh' => '?datetime',
        'resultado_entrevista_rh' => '?int',
        'data_entrevista_cliente' => '?datetime',
        'resultado_entrevista_cliente' => '?int',
        'status' => '?int',
        'observacoes' => '?string',
    ];
}
