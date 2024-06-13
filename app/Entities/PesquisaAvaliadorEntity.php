<?php

namespace App\Entities;

use App\Entities\Relations\PesquisaTrait;
use App\Entities\Relations\UsuarioAvaliadorTrait;
use App\Models\PesquisaAvaliadoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_pesquisa
 * @property int $id_avaliador
 * @property int|null $id_avaliado
 * @property Time|null $data_acesso
 * @property Time|null $data_finalizacao
 * @property null|string $estilo_personalidade_majoritario
 * @property null|string $estilo_personalidade_secundario
 * @property null|string $laudo_comportamental_padrao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read PesquisaAvaliadoEntity|array|null $avaliado
 */
class PesquisaAvaliadorEntity extends Entity
{
    use PesquisaTrait, UsuarioAvaliadorTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_pesquisa' => 'int',
        'id_avaliador' => 'int',
        'id_avaliado' => '?int',
        'data_acesso' => '?datetime',
        'data_finalizacao' => '?datetime',
        'estilo_personalidade_majoritario' => '?string',
        'estilo_personalidade_secundario' => '?string',
        'laudo_comportamental_padrao' => '?string',
    ];

    public function getAvaliado(): PesquisaAvaliadoEntity|array|null
    {
        return $this->id_avaliado ? (new PesquisaAvaliadoModel)->find($this->id_avaliado) : null;
    }
}
