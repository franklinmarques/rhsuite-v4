<?php

namespace App\Entities;

use App\Entities\Relations\AnalisePercepcaoConcorrenteTrait;
use App\Entities\Relations\AnalisePercepcaoGrupoTrait;
use App\Models\AnalisePercepcaoAtributoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_atributo
 * @property int|null $id_concorrente
 * @property int|null $id_grupo
 * @property int $pontuacao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read AnalisePercepcaoAtributoEntity|array|null $analise_percepcao_atributo
 */
class AnalisePercepcaoPontuacaoEntity extends Entity
{
    use AnalisePercepcaoConcorrenteTrait, AnalisePercepcaoGrupoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_atributo' => 'int',
        'id_concorrente' => '?int',
        'id_grupo' => '?int',
        'pontuacao' => 'int',
    ];

    public function getAnalisePercepcaoAtributo(): AnalisePercepcaoAtributoEntity|array|null
    {
        return $this->id_atributo ? (new AnalisePercepcaoAtributoModel)->find($this->id_atributo) : null;
    }
}
