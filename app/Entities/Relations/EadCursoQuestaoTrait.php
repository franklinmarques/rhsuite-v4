<?php

namespace App\Entities\Relations;

use App\Entities\EadCursoQuestaoEntity;
use App\Models\EadCursoQuestaoModel;

/**
 * @property int|null $id_questao
 * @property-read EadCursoQuestaoEntity|array|null $questao
 */
trait EadCursoQuestaoTrait
{
    public function getCursoQuestao(): EadCursoQuestaoEntity|array|null
    {
        return $this->id_questao ? (new EadCursoQuestaoModel)->find($this->id_questao) : null;
    }
}
