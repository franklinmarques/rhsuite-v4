<?php

namespace App\Entities;

use App\Entities\Relations\FacilityRealizacaoTrait;
use App\Models\FacilityModeloVistoriaModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_realizacao
 * @property int $id_modelo_vistoria
 * @property string $numero_os
 * @property int|null $possui_problema
 * @property int|null $vistoriado
 * @property int $nao_aplicavel
 * @property null|string $descricao_problema
 * @property null|string $observacoes
 * @property Time|null $data_abertura
 * @property Time|null $data_realizacao
 * @property null|string $realizacao_cat
 * @property null|string $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read FacilityModeloVistoriaEntity|array|null $modelo_vistoria
 */
class FacilityRealizacaoVistoriaEntity extends Entity
{
    use FacilityRealizacaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_realizacao' => 'int',
        'id_modelo_vistoria' => 'int',
        'numero_os' => 'string',
        'possui_problema' => '?int-bool',
        'vistoriado' => '?int-bool',
        'nao_aplicavel' => 'int-bool',
        'descricao_problema' => '?string',
        'observacoes' => '?string',
        'data_abertura' => '?datetime',
        'data_realizacao' => '?datetime',
        'realizacao_cat' => '?string',
        'status' => '?string',
    ];

    public function getModeloVistoria(): FacilityModeloVistoriaEntity|array|null
    {
        return $this->id_modelo_vistoria ? (new FacilityModeloVistoriaModel)->find($this->id_modelo_vistoria) : null;
    }
}
