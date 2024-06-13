<?php

namespace App\Entities;

use App\Models\BibliotecaQuestaoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_questao
 * @property string $alternativa
 * @property int $peso
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read BibliotecaQuestaoEntity|array|null $questao
 */
class BibliotecaAlternativaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_questao' => 'int',
        'alternativa' => 'string',
        'peso' => 'int',
    ];

    public function getQuestao(): BibliotecaQuestaoEntity|array|null
    {
        return $this->id_questao ? (new BibliotecaQuestaoModel)->find($this->id_questao) : null;
    }
}
