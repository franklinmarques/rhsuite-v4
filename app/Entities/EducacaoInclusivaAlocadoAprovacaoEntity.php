<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaAlocadoTrait;
use App\Models\EducacaoInclusivaCoordenadorAprovacaoModel;
use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocado
 * @property null|string $cargo
 * @property null|string $funcao
 * @property int $mes_referencia
 * @property Time|null $data_hora_envio_solicitacao
 * @property Time|null $data_hora_aprovacao_escola
 * @property null|string $nome_aprovador_escola
 * @property int|null $status_aprovacao_escola
 * @property null|string $observacoes_escola
 * @property Time|null $data_hora_aprovacao_cps
 * @property null|string $nome_aprovador_cps
 * @property int|null $status_aprovacao_cps
 * @property null|string $observacoes_cps
 * @property null|string $tipo_arquivo
 * @property UploadedFile|null $assinatura_digital
 * @property UploadedFile|null $arquivo_medicao
 * @property int|null $id_aprovacao_coordenador
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EducacaoInclusivaCoordenadorAprovacaoEntity|array|null $aprovacao_coordenador
 */
class EducacaoInclusivaAlocadoAprovacaoEntity extends Entity
{
    use EducacaoInclusivaAlocadoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocado' => 'int',
        'cargo' => '?string',
        'funcao' => '?string',
        'mes_referencia' => 'int',
        'data_hora_envio_solicitacao' => '?datetime',
        'data_hora_aprovacao_escola' => '?datetime',
        'nome_aprovador_escola' => '?string',
        'status_aprovacao_escola' => '?int-bool',
        'observacoes_escola' => '?string',
        'data_hora_aprovacao_cps' => '?datetime',
        'nome_aprovador_cps' => '?string',
        'status_aprovacao_cps' => '?int-bool',
        'observacoes_cps' => '?string',
        'tipo_arquivo' => '?string',
        'assinatura_digital' => '?file-old[arquivos.ei.assinatura_digital]',
        'arquivo_medicao' => '?file-old[arquivos.ei.pdf]',
        'id_aprovacao_coordenador' => '?int',
    ];

    public function getAprovacaoCoordenador(): EducacaoInclusivaCoordenadorAprovacaoEntity|array|null
    {
        return $this->id_aprovacao_coordenador ? (new EducacaoInclusivaCoordenadorAprovacaoModel)->find($this->id_aprovacao_coordenador) : null;
    }
}
