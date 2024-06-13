<?php

namespace App\Entities;

use App\Entities\Relations\IcomAlocacaoTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id_alocacao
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
 * @property float|null $qtde_atendidas
 * @property float|null $qtde_recusadas
 * @property float|null $taxa_ocupacao
 * @property float|null $taxa_absenteismo
 * @property float|null $qtde_reclamacoes
 * @property float|null $infraestrutura_1
 * @property float|null $infraestrutura_2
 * @property float|null $infraestrutura_3
 * @property float|null $infraestrutura_4
 * @property float|null $infraestrutura_5
 * @property float|null $infraestrutura_6
 * @property float|null $infraestrutura_7
 * @property float|null $extra_1
 * @property float|null $extra_2
 * @property float|null $extra_3
 * @property float|null $total_comportamento_performance
 * @property float|null $total_monitoria_qualidade
 * @property float|null $total_desempenho_quantitativo
 * @property float|null $total
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomAlocacaoMediaDesempenhoEntity extends Entity
{
    use IcomAlocacaoTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id_alocacao' => 'int',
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
        'qtde_atendidas' => '?float',
        'qtde_recusadas' => '?float',
        'taxa_ocupacao' => '?float',
        'taxa_absenteismo' => '?float',
        'qtde_reclamacoes' => '?float',
        'infraestrutura_1' => '?float',
        'infraestrutura_2' => '?float',
        'infraestrutura_3' => '?float',
        'infraestrutura_4' => '?float',
        'infraestrutura_5' => '?float',
        'infraestrutura_6' => '?float',
        'infraestrutura_7' => '?float',
        'extra_1' => '?float',
        'extra_2' => '?float',
        'extra_3' => '?float',
        'total_comportamento_performance' => '?float',
        'total_monitoria_qualidade' => '?float',
        'total_desempenho_quantitativo' => '?float',
        'total' => '?float',
    ];
}
