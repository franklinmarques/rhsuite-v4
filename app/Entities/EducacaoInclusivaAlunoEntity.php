<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaEscolaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property int|null $id_escola
 * @property null|string $endereco
 * @property int|null $numero
 * @property null|string $complemento
 * @property null|string $municipio
 * @property null|string $telefone
 * @property null|string $contato
 * @property null|string $email
 * @property null|string $cep
 * @property null|string $hipotese_diagnostica
 * @property null|string $nome_responsavel
 * @property null|string $observacoes
 * @property Time|null $data_matricula
 * @property Time|null $data_afastamento
 * @property Time|null $data_desligamento
 * @property string $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaAlunoEntity extends Entity
{
    use EducacaoInclusivaEscolaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'nome' => 'string',
        'id_escola' => '?int',
        'endereco' => '?string',
        'numero' => '?int',
        'complemento' => '?string',
        'municipio' => '?string',
        'telefone' => '?string',
        'contato' => '?string',
        'email' => '?string',
        'cep' => '?string',
        'hipotese_diagnostica' => '?string',
        'nome_responsavel' => '?string',
        'observacoes' => '?string',
        'data_matricula' => '?datetime',
        'data_afastamento' => '?datetime',
        'data_desligamento' => '?datetime',
        'status' => 'string',
    ];
}
