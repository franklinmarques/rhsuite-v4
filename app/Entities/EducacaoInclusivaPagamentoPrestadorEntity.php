<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaAlocacaoTrait;
use App\Entities\Relations\UsuarioCuidadorTrait;
use App\Models\EducacaoInclusivaPagamentoPrestadorModel;
use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocacao
 * @property int|null $id_cuidador
 * @property null|string $cuidador
 * @property null|string $cargo
 * @property null|string $cargo_mes2
 * @property null|string $cargo_mes3
 * @property null|string $cargo_mes4
 * @property null|string $cargo_mes5
 * @property null|string $cargo_mes6
 * @property null|string $cargo_mes7
 * @property null|string $funcao
 * @property null|string $funcao_mes2
 * @property null|string $funcao_mes3
 * @property null|string $funcao_mes4
 * @property null|string $funcao_mes5
 * @property null|string $funcao_mes6
 * @property null|string $funcao_mes7
 * @property int|null $id_substituto
 * @property null|string $nome_substituto
 * @property null|string $funcao_substituto
 * @property int|null $mes_substituticao
 * @property int|null $nota_complementar
 * @property int|null $id_complementar_1
 * @property int|null $id_complementar_2
 * @property null|string $nota_fiscal_mes1
 * @property null|string $nota_fiscal_mes2
 * @property null|string $nota_fiscal_mes3
 * @property null|string $nota_fiscal_mes4
 * @property null|string $nota_fiscal_mes5
 * @property null|string $nota_fiscal_mes6
 * @property null|string $nota_fiscal_mes7
 * @property null|string $nota_fiscal_sub
 * @property Time|null $data_solicitacao_nota_mes1
 * @property Time|null $data_solicitacao_nota_mes2
 * @property Time|null $data_solicitacao_nota_mes3
 * @property Time|null $data_solicitacao_nota_mes4
 * @property Time|null $data_solicitacao_nota_mes5
 * @property Time|null $data_solicitacao_nota_mes6
 * @property Time|null $data_solicitacao_nota_mes7
 * @property Time|null $data_solicitacao_nota_sub
 * @property Time|null $data_emissao_mes1
 * @property Time|null $data_emissao_mes2
 * @property Time|null $data_emissao_mes3
 * @property Time|null $data_emissao_mes4
 * @property Time|null $data_emissao_mes5
 * @property Time|null $data_emissao_mes6
 * @property Time|null $data_emissao_mes7
 * @property Time|null $data_emissao_sub
 * @property null|string $codigo_alfa_mes1
 * @property null|string $codigo_alfa_mes2
 * @property null|string $codigo_alfa_mes3
 * @property null|string $codigo_alfa_mes4
 * @property null|string $codigo_alfa_mes5
 * @property null|string $codigo_alfa_mes6
 * @property null|string $codigo_alfa_mes7
 * @property null|string $codigo_alfa_sub
 * @property float|null $valor_extra1_mes1
 * @property float|null $valor_extra1_mes2
 * @property float|null $valor_extra1_mes3
 * @property float|null $valor_extra1_mes4
 * @property float|null $valor_extra1_mes5
 * @property float|null $valor_extra1_mes6
 * @property float|null $valor_extra1_mes7
 * @property float|null $valor_extra1_sub
 * @property float|null $valor_extra2_mes1
 * @property float|null $valor_extra2_mes2
 * @property float|null $valor_extra2_mes3
 * @property float|null $valor_extra2_mes4
 * @property float|null $valor_extra2_mes5
 * @property float|null $valor_extra2_mes6
 * @property float|null $valor_extra2_mes7
 * @property float|null $valor_extra2_sub
 * @property null|string $justificativa1_mes1
 * @property null|string $justificativa1_mes2
 * @property null|string $justificativa1_mes3
 * @property null|string $justificativa1_mes4
 * @property null|string $justificativa1_mes5
 * @property null|string $justificativa1_mes6
 * @property null|string $justificativa1_sub
 * @property null|string $justificativa1_mes7
 * @property null|string $justificativa2_mes1
 * @property null|string $justificativa2_mes2
 * @property null|string $justificativa2_mes3
 * @property null|string $justificativa2_mes4
 * @property null|string $justificativa2_mes5
 * @property null|string $justificativa2_mes6
 * @property null|string $justificativa2_mes7
 * @property null|string $justificativa2_sub
 * @property Time|null $data_liberacao_pagto_mes1
 * @property Time|null $data_liberacao_pagto_mes2
 * @property Time|null $data_liberacao_pagto_mes3
 * @property Time|null $data_liberacao_pagto_mes4
 * @property Time|null $data_liberacao_pagto_mes5
 * @property Time|null $data_liberacao_pagto_mes6
 * @property Time|null $data_liberacao_pagto_mes7
 * @property Time|null $data_liberacao_pagto_sub
 * @property Time|null $data_inicio_contrato_mes1
 * @property Time|null $data_inicio_contrato_mes2
 * @property Time|null $data_inicio_contrato_mes3
 * @property Time|null $data_inicio_contrato_mes4
 * @property Time|null $data_inicio_contrato_mes5
 * @property Time|null $data_inicio_contrato_mes6
 * @property Time|null $data_inicio_contrato_mes7
 * @property Time|null $data_inicio_contrato_sub
 * @property Time|null $data_termino_contrato_mes1
 * @property Time|null $data_termino_contrato_mes2
 * @property Time|null $data_termino_contrato_mes3
 * @property Time|null $data_termino_contrato_mes4
 * @property Time|null $data_termino_contrato_mes5
 * @property Time|null $data_termino_contrato_mes6
 * @property Time|null $data_termino_contrato_mes7
 * @property Time|null $data_termino_contrato_sub
 * @property Time|null $falta_anterior_mes1
 * @property Time|null $falta_anterior_mes2
 * @property Time|null $falta_anterior_mes3
 * @property Time|null $falta_anterior_mes4
 * @property Time|null $falta_anterior_mes5
 * @property Time|null $falta_anterior_mes6
 * @property Time|null $falta_anterior_mes7
 * @property Time|null $falta_anterior_sub
 * @property Time|null $falta_atual_mes1
 * @property Time|null $falta_atual_mes2
 * @property Time|null $falta_atual_mes3
 * @property Time|null $falta_atual_mes4
 * @property Time|null $falta_atual_mes5
 * @property Time|null $falta_atual_mes6
 * @property Time|null $falta_atual_mes7
 * @property Time|null $falta_atual_sub
 * @property Time|null $falta_posterior_mes7
 * @property Time|null $desconto_anterior_mes1
 * @property Time|null $desconto_anterior_mes2
 * @property Time|null $desconto_anterior_mes3
 * @property Time|null $desconto_anterior_mes4
 * @property Time|null $desconto_anterior_mes5
 * @property Time|null $desconto_anterior_mes6
 * @property Time|null $desconto_anterior_mes7
 * @property Time|null $desconto_anterior_sub
 * @property Time|null $desconto_atual_mes1
 * @property Time|null $desconto_atual_mes2
 * @property Time|null $desconto_atual_mes3
 * @property Time|null $desconto_atual_mes4
 * @property Time|null $desconto_atual_mes5
 * @property Time|null $desconto_atual_mes6
 * @property Time|null $desconto_atual_mes7
 * @property Time|null $desconto_atual_sub
 * @property Time|null $desconto_posterior_mes7
 * @property int|null $pagamento_proporcional_inicio
 * @property int|null $pagamento_proporcional_termino
 * @property int|null $tipo_pagamento_mes1
 * @property int|null $tipo_pagamento_mes2
 * @property int|null $tipo_pagamento_mes3
 * @property int|null $tipo_pagamento_mes4
 * @property int|null $tipo_pagamento_mes5
 * @property int|null $tipo_pagamento_mes6
 * @property int|null $tipo_pagamento_mes7
 * @property int|null $tipo_pagamento_sub
 * @property int|null $status_mes1
 * @property int|null $status_mes2
 * @property int|null $status_mes3
 * @property int|null $status_mes4
 * @property int|null $status_mes5
 * @property int|null $status_mes6
 * @property int|null $status_mes7
 * @property int|null $status_sub
 * @property UploadedFile|null $arquivo_nota_fiscal_mes1
 * @property UploadedFile|null $arquivo_nota_fiscal_mes2
 * @property UploadedFile|null $arquivo_nota_fiscal_mes3
 * @property UploadedFile|null $arquivo_nota_fiscal_mes4
 * @property UploadedFile|null $arquivo_nota_fiscal_mes5
 * @property UploadedFile|null $arquivo_nota_fiscal_mes6
 * @property UploadedFile|null $arquivo_nota_fiscal_mes7
 * @property UploadedFile|null $arquivo_nota_fiscal_sub
 * @property int|null $validacao_nota_fiscal_mes1
 * @property int|null $validacao_nota_fiscal_mes2
 * @property int|null $validacao_nota_fiscal_mes3
 * @property int|null $validacao_nota_fiscal_mes4
 * @property int|null $validacao_nota_fiscal_mes5
 * @property int|null $validacao_nota_fiscal_mes6
 * @property int|null $validacao_nota_fiscal_mes7
 * @property int|null $validacao_nota_fiscal_sub
 * @property null|string $observacoes_mes1
 * @property null|string $observacoes_mes2
 * @property null|string $observacoes_mes3
 * @property null|string $observacoes_mes4
 * @property null|string $observacoes_mes5
 * @property null|string $observacoes_mes6
 * @property null|string $observacoes_mes7
 * @property null|string $observacoes_sub
 * @property int|null $mes_competencia_1
 * @property int|null $mes_competencia_2
 * @property int|null $mes_competencia_3
 * @property int|null $mes_competencia_4
 * @property int|null $mes_competencia_5
 * @property int|null $mes_competencia_6
 * @property int|null $mes_competencia_7
 * @property int|null $mes_competencia_sub
 * @property int|null $preservar_edicao_mes1
 * @property int|null $preservar_edicao_mes2
 * @property int|null $preservar_edicao_mes3
 * @property int|null $preservar_edicao_mes4
 * @property int|null $preservar_edicao_mes5
 * @property int|null $preservar_edicao_mes6
 * @property int|null $preservar_edicao_mes7
 * @property int|null $preservar_edicao_sub
 * @property Time|null $data_criacao_mes1
 * @property Time|null $data_criacao_mes2
 * @property Time|null $data_criacao_mes3
 * @property Time|null $data_criacao_mes4
 * @property Time|null $data_criacao_mes5
 * @property Time|null $data_criacao_mes6
 * @property Time|null $data_criacao_mes7
 * @property Time|null $data_criacao_sub
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EducacaoInclusivaPagamentoPrestadorEntity|array|null $pagamento_prestador_1
 * @property-read EducacaoInclusivaPagamentoPrestadorEntity|array|null $pagamento_prestador_2
 */
class EducacaoInclusivaPagamentoPrestadorEntity extends Entity
{
    use EducacaoInclusivaAlocacaoTrait, UsuarioCuidadorTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'id_cuidador' => '?int',
        'cuidador' => '?string',
        'cargo' => '?string',
        'cargo_mes2' => '?string',
        'cargo_mes3' => '?string',
        'cargo_mes4' => '?string',
        'cargo_mes5' => '?string',
        'cargo_mes6' => '?string',
        'cargo_mes7' => '?string',
        'funcao' => '?string',
        'funcao_mes2' => '?string',
        'funcao_mes3' => '?string',
        'funcao_mes4' => '?string',
        'funcao_mes5' => '?string',
        'funcao_mes6' => '?string',
        'funcao_mes7' => '?string',
        'id_substituto' => '?int',
        'nome_substituto' => '?string',
        'funcao_substituto' => '?string',
        'mes_substituticao' => '?int-bool',
        'nota_complementar' => '?int-bool',
        'id_complementar_1' => '?int',
        'id_complementar_2' => '?int',
        'nota_fiscal_mes1' => '?string',
        'nota_fiscal_mes2' => '?string',
        'nota_fiscal_mes3' => '?string',
        'nota_fiscal_mes4' => '?string',
        'nota_fiscal_mes5' => '?string',
        'nota_fiscal_mes6' => '?string',
        'nota_fiscal_mes7' => '?string',
        'nota_fiscal_sub' => '?string',
        'data_solicitacao_nota_mes1' => '?datetime',
        'data_solicitacao_nota_mes2' => '?datetime',
        'data_solicitacao_nota_mes3' => '?datetime',
        'data_solicitacao_nota_mes4' => '?datetime',
        'data_solicitacao_nota_mes5' => '?datetime',
        'data_solicitacao_nota_mes6' => '?datetime',
        'data_solicitacao_nota_mes7' => '?datetime',
        'data_solicitacao_nota_sub' => '?datetime',
        'data_emissao_mes1' => '?datetime',
        'data_emissao_mes2' => '?datetime',
        'data_emissao_mes3' => '?datetime',
        'data_emissao_mes4' => '?datetime',
        'data_emissao_mes5' => '?datetime',
        'data_emissao_mes6' => '?datetime',
        'data_emissao_mes7' => '?datetime',
        'data_emissao_sub' => '?datetime',
        'codigo_alfa_mes1' => '?string',
        'codigo_alfa_mes2' => '?string',
        'codigo_alfa_mes3' => '?string',
        'codigo_alfa_mes4' => '?string',
        'codigo_alfa_mes5' => '?string',
        'codigo_alfa_mes6' => '?string',
        'codigo_alfa_mes7' => '?string',
        'codigo_alfa_sub' => '?string',
        'valor_extra1_mes1' => '?float',
        'valor_extra1_mes2' => '?float',
        'valor_extra1_mes3' => '?float',
        'valor_extra1_mes4' => '?float',
        'valor_extra1_mes5' => '?float',
        'valor_extra1_mes6' => '?float',
        'valor_extra1_mes7' => '?float',
        'valor_extra1_sub' => '?float',
        'valor_extra2_mes1' => '?float',
        'valor_extra2_mes2' => '?float',
        'valor_extra2_mes3' => '?float',
        'valor_extra2_mes4' => '?float',
        'valor_extra2_mes5' => '?float',
        'valor_extra2_mes6' => '?float',
        'valor_extra2_mes7' => '?float',
        'valor_extra2_sub' => '?float',
        'justificativa1_mes1' => '?string',
        'justificativa1_mes2' => '?string',
        'justificativa1_mes3' => '?string',
        'justificativa1_mes4' => '?string',
        'justificativa1_mes5' => '?string',
        'justificativa1_mes6' => '?string',
        'justificativa1_sub' => '?string',
        'justificativa1_mes7' => '?string',
        'justificativa2_mes1' => '?string',
        'justificativa2_mes2' => '?string',
        'justificativa2_mes3' => '?string',
        'justificativa2_mes4' => '?string',
        'justificativa2_mes5' => '?string',
        'justificativa2_mes6' => '?string',
        'justificativa2_mes7' => '?string',
        'justificativa2_sub' => '?string',
        'data_liberacao_pagto_mes1' => '?datetime',
        'data_liberacao_pagto_mes2' => '?datetime',
        'data_liberacao_pagto_mes3' => '?datetime',
        'data_liberacao_pagto_mes4' => '?datetime',
        'data_liberacao_pagto_mes5' => '?datetime',
        'data_liberacao_pagto_mes6' => '?datetime',
        'data_liberacao_pagto_mes7' => '?datetime',
        'data_liberacao_pagto_sub' => '?datetime',
        'data_inicio_contrato_mes1' => '?datetime',
        'data_inicio_contrato_mes2' => '?datetime',
        'data_inicio_contrato_mes3' => '?datetime',
        'data_inicio_contrato_mes4' => '?datetime',
        'data_inicio_contrato_mes5' => '?datetime',
        'data_inicio_contrato_mes6' => '?datetime',
        'data_inicio_contrato_mes7' => '?datetime',
        'data_inicio_contrato_sub' => '?datetime',
        'data_termino_contrato_mes1' => '?datetime',
        'data_termino_contrato_mes2' => '?datetime',
        'data_termino_contrato_mes3' => '?datetime',
        'data_termino_contrato_mes4' => '?datetime',
        'data_termino_contrato_mes5' => '?datetime',
        'data_termino_contrato_mes6' => '?datetime',
        'data_termino_contrato_mes7' => '?datetime',
        'data_termino_contrato_sub' => '?datetime',
        'falta_anterior_mes1' => '?datetime',
        'falta_anterior_mes2' => '?datetime',
        'falta_anterior_mes3' => '?datetime',
        'falta_anterior_mes4' => '?datetime',
        'falta_anterior_mes5' => '?datetime',
        'falta_anterior_mes6' => '?datetime',
        'falta_anterior_mes7' => '?datetime',
        'falta_anterior_sub' => '?datetime',
        'falta_atual_mes1' => '?datetime',
        'falta_atual_mes2' => '?datetime',
        'falta_atual_mes3' => '?datetime',
        'falta_atual_mes4' => '?datetime',
        'falta_atual_mes5' => '?datetime',
        'falta_atual_mes6' => '?datetime',
        'falta_atual_mes7' => '?datetime',
        'falta_atual_sub' => '?datetime',
        'falta_posterior_mes7' => '?datetime',
        'desconto_anterior_mes1' => '?datetime',
        'desconto_anterior_mes2' => '?datetime',
        'desconto_anterior_mes3' => '?datetime',
        'desconto_anterior_mes4' => '?datetime',
        'desconto_anterior_mes5' => '?datetime',
        'desconto_anterior_mes6' => '?datetime',
        'desconto_anterior_mes7' => '?datetime',
        'desconto_anterior_sub' => '?datetime',
        'desconto_atual_mes1' => '?datetime',
        'desconto_atual_mes2' => '?datetime',
        'desconto_atual_mes3' => '?datetime',
        'desconto_atual_mes4' => '?datetime',
        'desconto_atual_mes5' => '?datetime',
        'desconto_atual_mes6' => '?datetime',
        'desconto_atual_mes7' => '?datetime',
        'desconto_atual_sub' => '?datetime',
        'desconto_posterior_mes7' => '?datetime',
        'pagamento_proporcional_inicio' => '?int-bool',
        'pagamento_proporcional_termino' => '?int-bool',
        'tipo_pagamento_mes1' => '?int-bool',
        'tipo_pagamento_mes2' => '?int-bool',
        'tipo_pagamento_mes3' => '?int-bool',
        'tipo_pagamento_mes4' => '?int-bool',
        'tipo_pagamento_mes5' => '?int-bool',
        'tipo_pagamento_mes6' => '?int-bool',
        'tipo_pagamento_mes7' => '?int-bool',
        'tipo_pagamento_sub' => '?int-bool',
        'status_mes1' => '?int-bool',
        'status_mes2' => '?int-bool',
        'status_mes3' => '?int-bool',
        'status_mes4' => '?int-bool',
        'status_mes5' => '?int-bool',
        'status_mes6' => '?int-bool',
        'status_mes7' => '?int-bool',
        'status_sub' => '?int-bool',
        'arquivo_nota_fiscal_mes1' => '?file-old[arquivos.ei.notas_fiscais]',
        'arquivo_nota_fiscal_mes2' => '?file-old[arquivos.ei.notas_fiscais]',
        'arquivo_nota_fiscal_mes3' => '?file-old[arquivos.ei.notas_fiscais]',
        'arquivo_nota_fiscal_mes4' => '?file-old[arquivos.ei.notas_fiscais]',
        'arquivo_nota_fiscal_mes5' => '?file-old[arquivos.ei.notas_fiscais]',
        'arquivo_nota_fiscal_mes6' => '?file-old[arquivos.ei.notas_fiscais]',
        'arquivo_nota_fiscal_mes7' => '?file-old[arquivos.ei.notas_fiscais]',
        'arquivo_nota_fiscal_sub' => '?file-old[arquivos.ei.notas_fiscais]',
        'validacao_nota_fiscal_mes1' => '?int-bool',
        'validacao_nota_fiscal_mes2' => '?int-bool',
        'validacao_nota_fiscal_mes3' => '?int-bool',
        'validacao_nota_fiscal_mes4' => '?int-bool',
        'validacao_nota_fiscal_mes5' => '?int-bool',
        'validacao_nota_fiscal_mes6' => '?int-bool',
        'validacao_nota_fiscal_mes7' => '?int-bool',
        'validacao_nota_fiscal_sub' => '?int-bool',
        'observacoes_mes1' => '?string',
        'observacoes_mes2' => '?string',
        'observacoes_mes3' => '?string',
        'observacoes_mes4' => '?string',
        'observacoes_mes5' => '?string',
        'observacoes_mes6' => '?string',
        'observacoes_mes7' => '?string',
        'observacoes_sub' => '?string',
        'mes_competencia_1' => '?int-bool',
        'mes_competencia_2' => '?int-bool',
        'mes_competencia_3' => '?int-bool',
        'mes_competencia_4' => '?int-bool',
        'mes_competencia_5' => '?int-bool',
        'mes_competencia_6' => '?int-bool',
        'mes_competencia_7' => '?int-bool',
        'mes_competencia_sub' => '?int-bool',
        'preservar_edicao_mes1' => '?int-bool',
        'preservar_edicao_mes2' => '?int-bool',
        'preservar_edicao_mes3' => '?int-bool',
        'preservar_edicao_mes4' => '?int-bool',
        'preservar_edicao_mes5' => '?int-bool',
        'preservar_edicao_mes6' => '?int-bool',
        'preservar_edicao_mes7' => '?int-bool',
        'preservar_edicao_sub' => '?int-bool',
        'data_criacao_mes1' => '?datetime',
        'data_criacao_mes2' => '?datetime',
        'data_criacao_mes3' => '?datetime',
        'data_criacao_mes4' => '?datetime',
        'data_criacao_mes5' => '?datetime',
        'data_criacao_mes6' => '?datetime',
        'data_criacao_mes7' => '?datetime',
        'data_criacao_sub' => '?datetime',
    ];

    public function getPagamentoPrestador1(): EducacaoInclusivaPagamentoPrestadorEntity|array|null
    {
        return $this->id_complementar_1 ? (new EducacaoInclusivaPagamentoPrestadorModel)->find($this->id_complementar_1) : null;
    }

    public function getPagamentoPrestador2(): EducacaoInclusivaPagamentoPrestadorEntity|array|null
    {
        return $this->id_complementar_2 ? (new EducacaoInclusivaPagamentoPrestadorModel)->find($this->id_complementar_2) : null;
    }
}
