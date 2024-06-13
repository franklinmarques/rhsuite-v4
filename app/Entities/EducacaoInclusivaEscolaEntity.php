<?php

namespace App\Entities;

use App\Entities\Relations\EducacaoInclusivaDiretoriaTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property int $id_diretoria
 * @property int|null $codigo
 * @property null|string $endereco
 * @property int|null $numero
 * @property null|string $complemento
 * @property null|string $bairro
 * @property string $municipio
 * @property int|null $id_estado
 * @property null|string $telefone
 * @property null|string $telefone_contato
 * @property null|string $email
 * @property null|string $cep
 * @property null|string $geolocalizacao_1
 * @property null|string $geolocalizacao_2
 * @property null|string $pessoas_contato
 * @property int|null $periodo_manha
 * @property int|null $periodo_tarde
 * @property int|null $periodo_noite
 * @property null|string $nome_diretor
 * @property null|string $email_diretor
 * @property null|string $nome_coordenador
 * @property null|string $email_coordenador
 * @property null|string $nome_administrativo
 * @property null|string $email_administrativo
 * @property null|string $unidade_apoio_1
 * @property int|null $codigo_apoio_1
 * @property null|string $unidade_apoio_2
 * @property int|null $codigo_apoio_2
 * @property null|string $unidade_apoio_3
 * @property int|null $codigo_apoio_3
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EducacaoInclusivaEscolaEntity extends Entity
{
    use EducacaoInclusivaDiretoriaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'nome' => 'string',
        'id_diretoria' => 'int',
        'codigo' => '?int',
        'endereco' => '?string',
        'numero' => '?int',
        'complemento' => '?string',
        'bairro' => '?string',
        'municipio' => 'string',
        'id_estado' => '?int',
        'telefone' => '?string',
        'telefone_contato' => '?string',
        'email' => '?string',
        'cep' => '?string',
        'geolocalizacao_1' => '?string',
        'geolocalizacao_2' => '?string',
        'pessoas_contato' => '?string',
        'periodo_manha' => '?int',
        'periodo_tarde' => '?int',
        'periodo_noite' => '?int',
        'nome_diretor' => '?string',
        'email_diretor' => '?string',
        'nome_coordenador' => '?string',
        'email_coordenador' => '?string',
        'nome_administrativo' => '?string',
        'email_administrativo' => '?string',
        'unidade_apoio_1' => '?string',
        'codigo_apoio_1' => '?int',
        'unidade_apoio_2' => '?string',
        'codigo_apoio_2' => '?int',
        'unidade_apoio_3' => '?string',
        'codigo_apoio_3' => '?int',
    ];
}
