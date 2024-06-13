<?php

namespace App\Entities;

use App\Entities\Relations\EadCursoAlternativaTrait;
use App\Entities\Relations\EadCursoQuestaoTrait;
use App\Models\EadClienteAcessoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_acesso
 * @property int $id_questao
 * @property int|null $id_alternativa
 * @property int|null $valor
 * @property null|string $resposta
 * @property int|null $nota
 * @property Time $data_avaliacao
 * @property int $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EadClienteAcessoEntity|array|null $acesso
 */
class EadClienteResultadoEntity extends Entity
{
    use EadCursoAlternativaTrait, EadCursoQuestaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_acesso' => 'int',
        'id_questao' => 'int',
        'id_alternativa' => '?int',
        'valor' => '?int',
        'resposta' => '?string',
        'nota' => '?int',
        'data_avaliacao' => 'datetime',
        'status' => 'int',
    ];

    public function getAcesso(): EadClienteAcessoEntity|array|null
    {
        return $this->id_acesso ? (new EadClienteAcessoModel)->find($this->id_acesso) : null;
    }
}
