<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaSupervisaoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_supervisao
 * @property Time $data
 * @property Time|null $horario_entrada
 * @property Time|null $horario_saida
 * @property Time|null $horario_entrada_1
 * @property Time|null $horario_saida_1
 * @property Time|null $total
 * @property Time|null $carga_horaria
 * @property Time|null $saldo_dia
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaCargaHorariaEntity extends Entity
{
    use EducacaoInclusivaSupervisaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_supervisao' => 'int',
        'data' => 'datetime',
        'horario_entrada' => '?datetime',
        'horario_saida' => '?datetime',
        'horario_entrada_1' => '?datetime',
        'horario_saida_1' => '?datetime',
        'total' => '?datetime',
        'carga_horaria' => '?datetime',
        'saldo_dia' => '?datetime',
        'observacoes' => '?string',
    ];
}
