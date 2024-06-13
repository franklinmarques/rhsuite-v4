<?php

namespace App\Entities;

use App\Entities\Relations\RecrutamentoUsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property string $instituicao
 * @property Time $data_entrada
 * @property Time|null $data_saida
 * @property string $cargo_entrada
 * @property null|string $cargo_saida
 * @property float|null $salario_entrada
 * @property float|null $salario_saida
 * @property null|string $motivo_saida
 * @property null|string $realizacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class RecrutamentoExperienciaProfissionalEntity extends Entity
{
    use RecrutamentoUsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'instituicao' => 'string',
        'data_entrada' => 'datetime',
        'data_saida' => '?datetime',
        'cargo_entrada' => 'string',
        'cargo_saida' => '?string',
        'salario_entrada' => '?float',
        'salario_saida' => '?float',
        'motivo_saida' => '?string',
        'realizacoes' => '?string',
    ];
}
