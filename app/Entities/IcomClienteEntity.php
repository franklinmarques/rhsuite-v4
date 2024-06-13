<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property null|string $nome_fantasia
 * @property null|string $cnpj
 * @property Time|null $data_vencimento_contrato
 * @property null|string $tipo
 * @property null|string $centro_custo
 * @property null|string $condicoes_pagamento
 * @property float|null $valor_contratual_mensal
 * @property float|null $valor_minutos_excedidos
 * @property float|null $qtde_horas_contratadas
 * @property null|string $endereco
 * @property null|string $observacoes
 * @property null|string $contato_principal
 * @property null|string $telefone_contato_principal
 * @property null|string $email_contato_principal
 * @property null|string $cargo_contato_principal
 * @property null|string $contato_secundario
 * @property null|string $telefone_contato_secundario
 * @property null|string $email_contato_secundario
 * @property null|string $cargo_contato_secundario
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class IcomClienteEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'nome_fantasia' => '?string',
        'cnpj' => '?string',
        'data_vencimento_contrato' => '?datetime',
        'tipo' => '?string',
        'centro_custo' => '?string',
        'condicoes_pagamento' => '?string',
        'valor_contratual_mensal' => '?float',
        'valor_minutos_excedidos' => '?float',
        'qtde_horas_contratadas' => '?float',
        'endereco' => '?string',
        'observacoes' => '?string',
        'contato_principal' => '?string',
        'telefone_contato_principal' => '?string',
        'email_contato_principal' => '?string',
        'cargo_contato_principal' => '?string',
        'contato_secundario' => '?string',
        'telefone_contato_secundario' => '?string',
        'email_contato_secundario' => '?string',
        'cargo_contato_secundario' => '?string',
    ];
}
