<?php

namespace App\Entities;

use App\Models\EducacaoInclusivaMedicaoMensalModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_medicao_mensal
 * @property string $cargo
 * @property string $funcao
 * @property int $total_pessoas
 * @property string $total_horas
 * @property float $receita_efetuada
 * @property float $pagamentos_efetuados
 * @property float $resultado_monetario
 * @property float $resultado_percentual
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EducacaoInclusivaMedicaoMensalEntity|array|null $medicao_mensal
 */
class EducacaoInclusivaMedicaoMensalFuncaoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_medicao_mensal' => 'int',
        'cargo' => 'string',
        'funcao' => 'string',
        'total_pessoas' => 'int',
        'total_horas' => 'string',
        'receita_efetuada' => 'float',
        'pagamentos_efetuados' => 'float',
        'resultado_monetario' => 'float',
        'resultado_percentual' => 'float',
    ];

    public function getMedicaoMensal(): EducacaoInclusivaMedicaoMensalEntity|array|null
    {
        return $this->id_medicao_mensal ? (new EducacaoInclusivaMedicaoMensalModel)->find($this->id_medicao_mensal) : null;
    }
}
