<?php

namespace App\Entities;

use App\Entities\Relations\EmpresaAreaTrait;
use App\Entities\Relations\EmpresaDepartamentoTrait;
use App\Entities\Relations\EmpresaSetorTrait;
use App\Entities\Relations\UsuarioRequisitanteTrait;
use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $numero_os
 * @property int|null $id_usuario
 * @property Time $data_abertura
 * @property Time|null $data_resolucao_problema
 * @property Time|null $data_tratamento
 * @property Time|null $data_fechamento
 * @property string $status
 * @property int $prioridade
 * @property int $id_requisitante
 * @property int|null $id_depto
 * @property int|null $id_area
 * @property int|null $id_setor
 * @property null|string $descricao_problema
 * @property null|string $descricao_solicitacao
 * @property null|string $complemento
 * @property null|string $observacoes
 * @property UploadedFile|null $arquivo
 * @property null|string $resolucao_satisfatoria
 * @property null|string $observacoes_positivas
 * @property null|string $observacoes_negativas
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class FacilityOrdemServicoEntity extends Entity
{
    use EmpresaAreaTrait, EmpresaDepartamentoTrait, EmpresaSetorTrait, UsuarioRequisitanteTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'numero_os' => 'int',
        'id_usuario' => '?int',
        'data_abertura' => 'datetime',
        'data_resolucao_problema' => '?datetime',
        'data_tratamento' => '?datetime',
        'data_fechamento' => '?datetime',
        'status' => 'string',
        'prioridade' => 'int',
        'id_requisitante' => 'int',
        'id_depto' => '?int',
        'id_area' => '?int',
        'id_setor' => '?int',
        'descricao_problema' => '?string',
        'descricao_solicitacao' => '?string',
        'complemento' => '?string',
        'observacoes' => '?string',
        'arquivo' => '?file-old[arquivos.pdf]',
        'resolucao_satisfatoria' => '?string',
        'observacoes_positivas' => '?string',
        'observacoes_negativas' => '?string',
    ];
}
