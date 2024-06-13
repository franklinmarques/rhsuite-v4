<?php

namespace App\Entities;

use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property Time $data
 * @property int|null $mes_faturamento
 * @property int $id_usuario
 * @property string $nome_usuario
 * @property string $escola
 * @property string $colaborador
 * @property null|string $alunos
 * @property null|string $observacoes
 * @property null|string $quantidades
 * @property null|string $valores
 * @property null|string $valores_totais
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaLogPagamentoPrestadorEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'data' => 'datetime',
        'mes_faturamento' => '?int',
        'id_usuario' => 'int',
        'nome_usuario' => 'string',
        'escola' => 'string',
        'colaborador' => 'string',
        'alunos' => '?string',
        'observacoes' => '?string',
        'quantidades' => '?string',
        'valores' => '?string',
        'valores_totais' => '?string',
    ];
}
