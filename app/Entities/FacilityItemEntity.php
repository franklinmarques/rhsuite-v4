<?php

namespace App\Entities;

use App\Models\FacilitySalaModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_sala
 * @property int $ativo
 * @property string $nome
 * @property null|string $codigo
 * @property null|string $tipo
 * @property Time|null $data_entrada_operacao
 * @property int|null $anos_duracao
 * @property null|string $periodicidade_vistoria
 * @property int|null $mes_vistoria_jan
 * @property int|null $mes_vistoria_fev
 * @property int|null $mes_vistoria_mar
 * @property int|null $mes_vistoria_abr
 * @property int|null $mes_vistoria_mai
 * @property int|null $mes_vistoria_jun
 * @property int|null $mes_vistoria_jul
 * @property int|null $mes_vistoria_ago
 * @property int|null $mes_vistoria_set
 * @property int|null $mes_vistoria_out
 * @property int|null $mes_vistoria_nov
 * @property int|null $mes_vistoria_dez
 * @property null|string $periodicidade_manutencao
 * @property int|null $mes_manutencao_jan
 * @property int|null $mes_manutencao_fev
 * @property int|null $mes_manutencao_mar
 * @property int|null $mes_manutencao_abr
 * @property int|null $mes_manutencao_mai
 * @property int|null $mes_manutencao_jun
 * @property int|null $mes_manutencao_jul
 * @property int|null $mes_manutencao_ago
 * @property int|null $mes_manutencao_set
 * @property int|null $mes_manutencao_out
 * @property int|null $mes_manutencao_nov
 * @property int|null $mes_manutencao_dez
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read FacilitySalaEntity|array|null $sala
 */
class FacilityItemEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_sala' => 'int',
        'ativo' => 'int-bool',
        'nome' => 'string',
        'codigo' => '?string',
        'tipo' => '?string',
        'data_entrada_operacao' => '?datetime',
        'anos_duracao' => '?int',
        'periodicidade_vistoria' => '?string',
        'mes_vistoria_jan' => '?int-bool',
        'mes_vistoria_fev' => '?int-bool',
        'mes_vistoria_mar' => '?int-bool',
        'mes_vistoria_abr' => '?int-bool',
        'mes_vistoria_mai' => '?int-bool',
        'mes_vistoria_jun' => '?int-bool',
        'mes_vistoria_jul' => '?int-bool',
        'mes_vistoria_ago' => '?int-bool',
        'mes_vistoria_set' => '?int-bool',
        'mes_vistoria_out' => '?int-bool',
        'mes_vistoria_nov' => '?int-bool',
        'mes_vistoria_dez' => '?int-bool',
        'periodicidade_manutencao' => '?string',
        'mes_manutencao_jan' => '?int-bool',
        'mes_manutencao_fev' => '?int-bool',
        'mes_manutencao_mar' => '?int-bool',
        'mes_manutencao_abr' => '?int-bool',
        'mes_manutencao_mai' => '?int-bool',
        'mes_manutencao_jun' => '?int-bool',
        'mes_manutencao_jul' => '?int-bool',
        'mes_manutencao_ago' => '?int-bool',
        'mes_manutencao_set' => '?int-bool',
        'mes_manutencao_out' => '?int-bool',
        'mes_manutencao_nov' => '?int-bool',
        'mes_manutencao_dez' => '?int-bool',
    ];

    public function getSala(): FacilitySalaEntity|array|null
    {
        return $this->id_sala ? (new FacilitySalaModel)->find($this->id_sala) : null;
    }
}
