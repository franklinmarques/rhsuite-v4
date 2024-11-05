<?php

namespace App\Entities;

use App\Entities\Relations\EmpresaCargoTrait;
use App\Entities\Relations\EmpresaFuncaoTrait;
use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Enums\GestaoDeVaga\StatusEnum;
use App\Enums\GestaoDeVaga\TipoVinculoEnum;
use App\Models\RequisicaoDePessoalModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $codigo
 * @property int $id_empresa
 * @property Time $data_abertura
 * @property int $status
 * @property int $id_requisicao_pessoal
 * @property int|null $id_cargo
 * @property int|null $id_funcao
 * @property null|string $cargo_funcao_alternativo
 * @property int|null $formacao_minima
 * @property null|string $formacao_especifica_minima
 * @property null|string $perfil_profissional_desejado
 * @property int $quantidade
 * @property null|string $estado_vaga
 * @property null|string $cidade_vaga
 * @property null|string $bairro_vaga
 * @property int $tipo_vinculo
 * @property float $remuneracao
 * @property null|string $beneficios
 * @property null|string $horario_trabalho
 * @property null|string $contato_selecionador
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read RequisicaoDePessoalEntity|array|null $requisicao_de_pessoal
 */
class GestaoDeVagaEntity extends Entity
{
    use EmpresaCargoTrait, EmpresaFuncaoTrait, UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'codigo' => 'int',
        'id_empresa' => 'int',
        'data_abertura' => 'datetime',
        'status' => 'int',
        'id_requisicao_pessoal' => 'int',
        'id_cargo' => '?int',
        'id_funcao' => '?int',
        'cargo_funcao_alternativo' => '?string',
        'formacao_minima' => '?int',
        'formacao_especifica_minima' => '?string',
        'perfil_profissional_desejado' => '?string',
        'quantidade' => 'int',
        'estado_vaga' => '?string',
        'cidade_vaga' => '?string',
        'bairro_vaga' => '?string',
        'tipo_vinculo' => 'int',
        'remuneracao' => 'float',
        'beneficios' => '?string',
        'horario_trabalho' => '?string',
        'contato_selecionador' => '?string',
    ];

    public function getRequisicaoDePessoal(): RequisicaoDePessoalEntity|array|null
    {
        return $this->id_requisicao_pessoal ? (new RequisicaoDePessoalModel)->find($this->id_requisicao_pessoal) : null;
    }

    public function setStatus(int $value): void
    {
        $this->attributes['status'] = StatusEnum::tryFrom($value)?->value;
    }

    public function setTipoVinculo(int $value): void
    {
        $this->attributes['tipo_vinculo'] = TipoVinculoEnum::tryFrom($value)?->value;
    }
}
