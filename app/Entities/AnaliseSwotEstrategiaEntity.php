<?php

namespace App\Entities;

use App\Models\AnaliseSwotConsolidacaoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_consolidacao
 * @property string $estrategia
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read AnaliseSwotConsolidacaoEntity|array|null $analise_swot_consolidacao
 */
class AnaliseSwotEstrategiaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_consolidacao' => 'int',
        'estrategia' => 'string',
    ];

    public function getAnaliseSwotConsolidacao(): AnaliseSwotConsolidacaoEntity|array|null
    {
        return $this->id_consolidacao ? (new AnaliseSwotConsolidacaoModel)->find($this->id_consolidacao) : null;
    }
}
