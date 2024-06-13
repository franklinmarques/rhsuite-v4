<?php

namespace App\Entities;

use App\Entities\Relations\RecrutamentoUsuarioTrait;
use App\Entities\Relations\RequisicaoDePessoalTrait;
use App\Models\RecrutamentoGoogleModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_requisicao
 * @property int|null $id_usuario
 * @property int|null $id_usuario_banco
 * @property Time|null $data_inscricao
 * @property null|string $status
 * @property Time|null $data_selecao
 * @property null|string $resultado_selecao
 * @property Time|null $data_requisitante
 * @property null|string $resultado_requisitante
 * @property int|null $antecedentes_criminais
 * @property int|null $restricoes_financeiras
 * @property Time|null $data_exame_admissional
 * @property null|string $endereco_exame_admissional
 * @property int|null $resultado_exame_admissional
 * @property int|null $aprovado
 * @property int|null $aprovado_indicacao
 * @property Time|null $data_admissao
 * @property null|string $observacoes
 * @property null|string $desempenho_perfil
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read RecrutamentoGoogleEntity|array|null $usuario_banco
 */
class RequisicaoDePessoalCandidatoEntity extends Entity
{
    use RequisicaoDePessoalTrait, RecrutamentoUsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_requisicao' => 'int',
        'id_usuario' => '?int',
        'id_usuario_banco' => '?int',
        'data_inscricao' => '?datetime',
        'status' => '?string',
        'data_selecao' => '?datetime',
        'resultado_selecao' => '?string',
        'data_requisitante' => '?datetime',
        'resultado_requisitante' => '?string',
        'antecedentes_criminais' => '?int-bool',
        'restricoes_financeiras' => '?int-bool',
        'data_exame_admissional' => '?datetime',
        'endereco_exame_admissional' => '?string',
        'resultado_exame_admissional' => '?int-bool',
        'aprovado' => '?int-bool',
        'aprovado_indicacao' => '?int-bool',
        'data_admissao' => '?datetime',
        'observacoes' => '?string',
        'desempenho_perfil' => '?string',
    ];

    public function getUsuarioBanco(): RecrutamentoGoogleEntity|array|null
    {
        return $this->id_usuario_banco ? (new RecrutamentoGoogleModel)->find($this->id_usuario_banco) : null;
    }
}
