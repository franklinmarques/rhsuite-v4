<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaSupervisorTrait;
 use App\Models\EmpresaCargoModel;
use App\Models\EmpresaFuncaoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_supervisor
 * @property int $cargo
 * @property int $id_cargo
 * @property int $funcao
 * @property int $id_funcao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EmpresaCargoEntity|array|null $empresa_cargo
 * @property-read EmpresaFuncaoEntity|array|null $empresa_funcao
 */
class EducacaoInclusivaFuncaoSupervisionadaEntity extends Entity
{
    use EducacaoInclusivaSupervisorTrait;

    protected $datamap = ['id_cargo' => 'cargo', 'id_funcao' => 'funcao'];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_supervisor' => 'int',
        'cargo' => 'int',
        'funcao' => 'int',
    ];

    /**
     * @todo Renomear o campo "cargo" para "id_cargo"
     * @return EmpresaCargoEntity|array|null
     */
    public function getEmpresaCargo(): EmpresaCargoEntity|array|null
    {
        return $this->cargo ? (new EmpresaCargoModel)->find($this->cargo) : null;
    }

    /**
     * @todo Renomear o campo "funcao" para "id_funcao"
     * @return EmpresaFuncaoEntity|array|null
     */
    public function getEmpresaFuncao(): EmpresaFuncaoEntity|array|null
    {
        return $this->funcao ? (new EmpresaFuncaoModel)->find($this->funcao) : null;
    }
}
