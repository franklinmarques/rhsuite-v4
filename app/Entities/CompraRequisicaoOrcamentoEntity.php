<?php

namespace App\Entities;

use App\Entities\Relations\EmpresaAreaTrait;
use App\Entities\Relations\EmpresaDepartamentoTrait;
use App\Entities\Relations\EmpresaSetorTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Entities\Relations\UsuarioRequisitanteTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $status
 * @property int $prioridade
 * @property Time|null $data_desejada
 * @property Time $data_abertura
 * @property Time|null $data_recebimento
 * @property Time|null $data_encerramento
 * @property int $id_depto
 * @property int $id_area
 * @property int $id_setor
 * @property int $id_requisitante
 * @property string $itens_solicitados
 * @property null|string $sugestao_fornecedor_preferencial
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read UsuarioEntity|array|null $requisitante
 */
class CompraRequisicaoOrcamentoEntity extends Entity
{
    use EmpresaAreaTrait,
        EmpresaDepartamentoTrait,
        EmpresaSetorTrait,
        UsuarioEmpresaTrait,
        UsuarioRequisitanteTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'status' => 'string',
        'prioridade' => 'int',
        'data_desejada' => '?datetime',
        'data_abertura' => 'datetime',
        'data_recebimento' => '?datetime',
        'data_encerramento' => '?datetime',
        'id_depto' => 'int',
        'id_area' => 'int',
        'id_setor' => 'int',
        'id_requisitante' => 'int',
        'itens_solicitados' => 'string',
        'sugestao_fornecedor_preferencial' => '?string',
    ];
}
