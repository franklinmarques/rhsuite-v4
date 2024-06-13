<?php

namespace App\Entities;

use App\Models\UsuarioModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int|null $id_usuario
 * @property int|null $id_alocacao
 * @property int|null $id_alocado
 * @property int|null $id_usuario_orientador
 * @property string $nome_usuario_orientador
 * @property Time $data
 * @property null|string $descricao
 * @property null|string $avaliacao_desempenho
 * @property null|string $plano_desenvolvimento_melhorias
 * @property null|string $resultado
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
 * @property float|null $infraestrutura_1
 * @property float|null $infraestrutura_2
 * @property float|null $infraestrutura_3
 * @property float|null $infraestrutura_4
 * @property float|null $infraestrutura_5
 * @property float|null $infraestrutura_6
 * @property float|null $infraestrutura_7
 * @property float|null $infraestrutura_8
 * @property null|string $quantitativo_1
 * @property null|string $quantitativo_2
 * @property null|string $quantitativo_3
 * @property null|string $quantitativo_4
 * @property null|string $quantitativo_5
 * @property null|string $quantitativo_6
 * @property null|string $quantitativo_7
 * @property null|string $quantitativo_8
 * @property null|string $quantitativo_9
 * @property null|string $quantitativo_10
 * @property null|string $quantitativo_11
 * @property null|string $quantitativo_12
 * @property null|string $quantitativo_13
 * @property null|string $quantitativo_14
 * @property null|string $quantitativo_15
 * @property null|string $quantitativo_16
 * @property null|string $quantitativo_17
 * @property null|string $quantitativo_18
 * @property null|string $quantitativo_19
 * @property null|string $observacoes
 * @property float|null $desempenho_cp
 * @property float|null $desempenho_mq
 * @property float|null $desempenho_dq
 * @property float|null $desempenho_global
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read UsuarioEntity|array|null $usuario_orientador
 */
class IcomAlocadoFeedbackEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => '?int',
        'id_alocacao' => '?int',
        'id_alocado' => '?int',
        'id_usuario_orientador' => '?int',
        'nome_usuario_orientador' => 'string',
        'data' => 'datetime',
        'descricao' => '?string',
        'avaliacao_desempenho' => '?string',
        'plano_desenvolvimento_melhorias' => '?string',
        'resultado' => '?string',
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
        'infraestrutura_1' => '?float',
        'infraestrutura_2' => '?float',
        'infraestrutura_3' => '?float',
        'infraestrutura_4' => '?float',
        'infraestrutura_5' => '?float',
        'infraestrutura_6' => '?float',
        'infraestrutura_7' => '?float',
        'infraestrutura_8' => '?float',
        'quantitativo_1' => '?string',
        'quantitativo_2' => '?string',
        'quantitativo_3' => '?string',
        'quantitativo_4' => '?string',
        'quantitativo_5' => '?string',
        'quantitativo_6' => '?string',
        'quantitativo_7' => '?string',
        'quantitativo_8' => '?string',
        'quantitativo_9' => '?string',
        'quantitativo_10' => '?string',
        'quantitativo_11' => '?string',
        'quantitativo_12' => '?string',
        'quantitativo_13' => '?string',
        'quantitativo_14' => '?string',
        'quantitativo_15' => '?string',
        'quantitativo_16' => '?string',
        'quantitativo_17' => '?string',
        'quantitativo_18' => '?string',
        'quantitativo_19' => '?string',
        'observacoes' => '?string',
        'desempenho_cp' => '?float',
        'desempenho_mq' => '?float',
        'desempenho_dq' => '?float',
        'desempenho_global' => '?float',
    ];

    public function getUsuarioOrientador(): UsuarioEntity|array|null
    {
        return $this->id_usuario_orientador ? (new UsuarioModel)->find($this->id_usuario_orientador) : null;
    }
}
