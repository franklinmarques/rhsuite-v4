<?php

namespace App\Entities;

use App\Models\CuidadorDiretoriaModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property int $id_diretoria
 * @property null|string $endereco
 * @property int|null $numero
 * @property null|string $complemento
 * @property null|string $bairro
 * @property string $municipio
 * @property null|string $telefone
 * @property null|string $telefone_contato
 * @property null|string $email
 * @property null|string $cep
 * @property int|null $periodo_manha
 * @property int|null $periodo_tarde
 * @property int|null $periodo_noite
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read CuidadorDiretoriaEntity|array|null $diretoria
 */
class CuidadorEscolaEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'nome' => 'string',
        'id_diretoria' => 'int',
        'endereco' => '?string',
        'numero' => '?int',
        'complemento' => '?string',
        'bairro' => '?string',
        'municipio' => 'string',
        'telefone' => '?string',
        'telefone_contato' => '?string',
        'email' => '?string',
        'cep' => '?string',
        'periodo_manha' => '?int',
        'periodo_tarde' => '?int',
        'periodo_noite' => '?int',
    ];

    public function getDiretoria(): CuidadorDiretoriaEntity|array|null
    {
        return $this->id_diretoria ? (new CuidadorDiretoriaModel)->find($this->id_diretoria) : null;
    }
}
