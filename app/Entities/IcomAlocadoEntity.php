<?php

namespace App\Entities;

use App\Entities\Relations\IcomAlocacaoTrait;
use App\Entities\Relations\UsuarioAprovadorPagamentoTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_alocacao
 * @property string $nome_usuario
 * @property int|null $id_funcao
 * @property int|null $matricula
 * @property string $categoria
 * @property null|string $nota_fiscal_pagto
 * @property Time|null $data_emissao_pagto
 * @property null|string $codigo_alfa_pagto
 * @property int|null $status_pagto
 * @property null|string $justificativa_pagto
 * @property Time|null $data_liberacao_pagto
 * @property Time|null $data_emissao_nota
 * @property Time|null $data_aprovacao_pagto
 * @property int|null $id_usuario_aprovador_pagto
 * @property null|string $nome_aprovador_pagto
 * @property null|string $observacoes_pagto
 * @property Time|null $qtde_horas_pagto
 * @property float|null $valor_total_pagto
 * @property float|null $valor_hora_mei
 * @property Time|null $qtde_horas_mei
 * @property Time|null $qtde_horas_dia_mei
 * @property float|null $valor_mes_clt
 * @property Time|null $qtde_meses_clt
 * @property Time|null $qtde_horas_dia_clt
 * @property Time|null $horario_entrada
 * @property Time|null $horario_intervalo
 * @property Time|null $horario_retorno
 * @property Time|null $horario_saida
 * @property null|string $desconto_folha
 * @property float|null $comportamental_1
 * @property float|null $comportamental_2
 * @property float|null $comportamental_3
 * @property float|null $comportamental_4
 * @property float|null $comportamental_5
 * @property float|null $comportamental_6
 * @property float|null $qualidade_1
 * @property float|null $qualidade_2
 * @property float|null $qualidade_3
 * @property float|null $qualidade_4
 * @property float|null $qualidade_5
 * @property float|null $qualidade_6
 * @property float|null $qualidade_7
 * @property float|null $qualidade_8
 * @property float|null $qualidade_9
 * @property float|null $qualidade_10
 * @property float|null $qualidade_11
 * @property float|null $qualidade_12
 * @property float|null $qualidade_13
 * @property float|null $qualidade_14
 * @property float|null $qualidade_15
 * @property Time|null $tempo_medio
 * @property int|null $qtde_atendidas
 * @property int|null $qtde_recusadas
 * @property float|null $taxa_ocupacao
 * @property float|null $taxa_absenteismo
 * @property int|null $qtde_reclamacoes
 * @property float|null $infraestrutura_1
 * @property float|null $infraestrutura_2
 * @property float|null $infraestrutura_3
 * @property float|null $infraestrutura_4
 * @property float|null $infraestrutura_5
 * @property float|null $infraestrutura_6
 * @property float|null $infraestrutura_7
 * @property float|null $peso_comportamental_1
 * @property float|null $peso_comportamental_2
 * @property float|null $peso_comportamental_3
 * @property float|null $peso_comportamental_4
 * @property float|null $peso_comportamental_5
 * @property float|null $peso_comportamental_6
 * @property float|null $peso_qualidade_1
 * @property float|null $peso_qualidade_2
 * @property float|null $peso_qualidade_3
 * @property float|null $peso_qualidade_4
 * @property float|null $peso_qualidade_5
 * @property float|null $peso_qualidade_6
 * @property float|null $peso_qualidade_7
 * @property float|null $peso_qualidade_8
 * @property float|null $peso_qualidade_9
 * @property float|null $peso_qualidade_10
 * @property float|null $peso_qualidade_11
 * @property float|null $peso_qualidade_12
 * @property float|null $peso_qualidade_13
 * @property float|null $peso_qualidade_14
 * @property float|null $peso_qualidade_15
 * @property float|null $peso_infraestrutura_1
 * @property float|null $peso_infraestrutura_2
 * @property float|null $peso_infraestrutura_3
 * @property float|null $peso_infraestrutura_4
 * @property float|null $peso_infraestrutura_5
 * @property float|null $peso_infraestrutura_6
 * @property float|null $peso_infraestrutura_7
 * @property null|string $quantitativo_1
 * @property null|string $quantitativo_2
 * @property null|string $quantitativo_3
 * @property null|string $quantitativo_4
 * @property null|string $quantitativo_5
 * @property null|string $quantitativo_6
 * @property null|string $quantitativo_7
 * @property int|null $evento_critico_comportamental
 * @property int|null $evento_critico_qualidade
 * @property float|null $desempenho_cp
 * @property float|null $desempenho_mq
 * @property float|null $desempenho_dq
 * @property float|null $desempenho_global
 * @property int|null $extra_1
 * @property int|null $extra_2
 * @property int|null $extra_3
 * @property null|string $feedback
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomAlocadoEntity extends Entity
{
    use IcomAlocacaoTrait, UsuarioAprovadorPagamentoTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_alocacao' => 'int',
        'id_usuario' => '?int',
        'nome_usuario' => 'string',
        'id_funcao' => '?int',
        'matricula' => '?int',
        'categoria' => 'string',
        'nota_fiscal_pagto' => '?string',
        'data_emissao_pagto' => '?datetime',
        'codigo_alfa_pagto' => '?string',
        'status_pagto' => '?int-bool',
        'justificativa_pagto' => '?string',
        'data_liberacao_pagto' => '?datetime',
        'data_emissao_nota' => '?datetime',
        'data_aprovacao_pagto' => '?datetime',
        'id_usuario_aprovador_pagto' => '?int',
        'nome_aprovador_pagto' => '?string',
        'observacoes_pagto' => '?string',
        'qtde_horas_pagto' => '?datetime',
        'valor_total_pagto' => '?float',
        'valor_hora_mei' => '?float',
        'qtde_horas_mei' => '?datetime',
        'qtde_horas_dia_mei' => '?datetime',
        'valor_mes_clt' => '?float',
        'qtde_meses_clt' => '?datetime',
        'qtde_horas_dia_clt' => '?datetime',
        'horario_entrada' => '?datetime',
        'horario_intervalo' => '?datetime',
        'horario_retorno' => '?datetime',
        'horario_saida' => '?datetime',
        'desconto_folha' => '?string',
        'comportamental_1' => '?float',
        'comportamental_2' => '?float',
        'comportamental_3' => '?float',
        'comportamental_4' => '?float',
        'comportamental_5' => '?float',
        'comportamental_6' => '?float',
        'qualidade_1' => '?float',
        'qualidade_2' => '?float',
        'qualidade_3' => '?float',
        'qualidade_4' => '?float',
        'qualidade_5' => '?float',
        'qualidade_6' => '?float',
        'qualidade_7' => '?float',
        'qualidade_8' => '?float',
        'qualidade_9' => '?float',
        'qualidade_10' => '?float',
        'qualidade_11' => '?float',
        'qualidade_12' => '?float',
        'qualidade_13' => '?float',
        'qualidade_14' => '?float',
        'qualidade_15' => '?float',
        'tempo_medio' => '?datetime',
        'qtde_atendidas' => '?int',
        'qtde_recusadas' => '?int',
        'taxa_ocupacao' => '?float',
        'taxa_absenteismo' => '?float',
        'qtde_reclamacoes' => '?int',
        'infraestrutura_1' => '?float',
        'infraestrutura_2' => '?float',
        'infraestrutura_3' => '?float',
        'infraestrutura_4' => '?float',
        'infraestrutura_5' => '?float',
        'infraestrutura_6' => '?float',
        'infraestrutura_7' => '?float',
        'peso_comportamental_1' => '?float',
        'peso_comportamental_2' => '?float',
        'peso_comportamental_3' => '?float',
        'peso_comportamental_4' => '?float',
        'peso_comportamental_5' => '?float',
        'peso_comportamental_6' => '?float',
        'peso_qualidade_1' => '?float',
        'peso_qualidade_2' => '?float',
        'peso_qualidade_3' => '?float',
        'peso_qualidade_4' => '?float',
        'peso_qualidade_5' => '?float',
        'peso_qualidade_6' => '?float',
        'peso_qualidade_7' => '?float',
        'peso_qualidade_8' => '?float',
        'peso_qualidade_9' => '?float',
        'peso_qualidade_10' => '?float',
        'peso_qualidade_11' => '?float',
        'peso_qualidade_12' => '?float',
        'peso_qualidade_13' => '?float',
        'peso_qualidade_14' => '?float',
        'peso_qualidade_15' => '?float',
        'peso_infraestrutura_1' => '?float',
        'peso_infraestrutura_2' => '?float',
        'peso_infraestrutura_3' => '?float',
        'peso_infraestrutura_4' => '?float',
        'peso_infraestrutura_5' => '?float',
        'peso_infraestrutura_6' => '?float',
        'peso_infraestrutura_7' => '?float',
        'quantitativo_1' => '?string',
        'quantitativo_2' => '?string',
        'quantitativo_3' => '?string',
        'quantitativo_4' => '?string',
        'quantitativo_5' => '?string',
        'quantitativo_6' => '?string',
        'quantitativo_7' => '?string',
        'evento_critico_comportamental' => '?int-bool',
        'evento_critico_qualidade' => '?int-bool',
        'desempenho_cp' => '?float',
        'desempenho_mq' => '?float',
        'desempenho_dq' => '?float',
        'desempenho_global' => '?float',
        'extra_1' => '?int-bool',
        'extra_2' => '?int-bool',
        'extra_3' => '?int-bool',
        'feedback' => '?string',
    ];
}
