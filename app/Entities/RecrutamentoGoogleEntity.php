<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property null|string $cliente
 * @property null|string $cargo
 * @property null|string $cidade
 * @property string $nome
 * @property Time|null $data_nascimento
 * @property null|string $deficiencia
 * @property null|string $telefone
 * @property null|string $email
 * @property null|string $fonte_contratacao
 * @property null|string $status
 * @property null|string $data_entrevista_rh
 * @property null|string $resultado_entrevista_rh
 * @property null|string $data_entrevista_cliente
 * @property null|string $resultado_entrevista_cliente
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RecrutamentoGoogleEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'cliente' => '?string',
        'cargo' => '?string',
        'cidade' => '?string',
        'nome' => 'string',
        'data_nascimento' => '?datetime',
        'deficiencia' => '?string',
        'telefone' => '?string',
        'email' => '?string',
        'fonte_contratacao' => '?string',
        'status' => '?string',
        'data_entrevista_rh' => '?string',
        'resultado_entrevista_rh' => '?string',
        'data_entrevista_cliente' => '?string',
        'resultado_entrevista_cliente' => '?string',
        'observacoes' => '?string',
    ];
}
