<?php

namespace App\Entities;

use App\Models\EducacaoInclusivaDiretoriaModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_cliente
 * @property string $contrato
 * @property Time $data_inicio
 * @property Time $data_termino
 * @property Time|null $data_reajuste1
 * @property float|null $indice_reajuste1
 * @property Time|null $data_reajuste2
 * @property float|null $indice_reajuste2
 * @property Time|null $data_reajuste3
 * @property float|null $indice_reajuste3
 * @property Time|null $data_reajuste4
 * @property float|null $indice_reajuste4
 * @property Time|null $data_reajuste5
 * @property float|null $indice_reajuste5
 * @property int|null $minutos_tolerancia_entrada_saida
 * @property int|null $horario_padrao_banda_morta
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EducacaoInclusivaDiretoriaEntity|array|null $cliente
 */
class EducacaoInclusivaContratoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_cliente' => 'int',
        'contrato' => 'string',
        'data_inicio' => 'datetime',
        'data_termino' => 'datetime',
        'data_reajuste1' => '?datetime',
        'indice_reajuste1' => '?float',
        'data_reajuste2' => '?datetime',
        'indice_reajuste2' => '?float',
        'data_reajuste3' => '?datetime',
        'indice_reajuste3' => '?float',
        'data_reajuste4' => '?datetime',
        'indice_reajuste4' => '?float',
        'data_reajuste5' => '?datetime',
        'indice_reajuste5' => '?float',
        'minutos_tolerancia_entrada_saida' => '?int',
        'horario_padrao_banda_morta' => '?int-bool',
    ];

    public function getCliente(): EducacaoInclusivaDiretoriaEntity|array|null
    {
        return $this->id_cliente ? (new EducacaoInclusivaDiretoriaModel)->find($this->id_cliente) : null;
    }
}
