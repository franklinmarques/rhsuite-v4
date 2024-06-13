<?php

namespace App\Entities;

use App\Entities\Relations\EadCursoPaginaTrait;
use App\Models\EadUsuarioModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_curso_usuario
 * @property int $id_pagina
 * @property Time $data_acesso
 * @property Time|null $data_atualizacao
 * @property Time|null $tempo_estudo
 * @property Time|null $data_finalizacao
 * @property int $status
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EadUsuarioEntity|array|null $curso_usuario
 */
class EadAcessoEntity extends Entity
{
    use EadCursoPaginaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_curso_usuario' => 'int',
        'id_pagina' => 'int',
        'data_acesso' => 'datetime',
        'data_atualizacao' => '?datetime',
        'tempo_estudo' => '?datetime',
        'data_finalizacao' => '?datetime',
        'status' => 'int',
    ];

    public function getCursoUsuario(): EadUsuarioEntity|array|null
    {
        return $this->id_curso_usuario ? (new EadUsuarioModel)->find($this->id_curso_usuario) : null;
    }
}
