<?php

namespace App\Entities;

use App\Entities\Relations\EadCursoTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property int|null $id_curso
 * @property Time $data_cadastro
 * @property Time|null $data_inicio
 * @property Time|null $data_maxima
 * @property int|null $colaboradores_maximo
 * @property int|null $nota_aprovacao
 * @property null|string $tipo_treinamento
 * @property null|string $local_treinamento
 * @property null|string $nome
 * @property Time|null $carga_horaria_presencial
 * @property int|null $avaliacao_presencial
 * @property null|string $nome_fornecedor
 * @property null|string $observacoes
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class EadUsuarioEntity extends Entity
{
    use EadCursoTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'id_curso' => '?int',
        'data_cadastro' => 'datetime',
        'data_inicio' => '?datetime',
        'data_maxima' => '?datetime',
        'colaboradores_maximo' => '?int',
        'nota_aprovacao' => '?int',
        'tipo_treinamento' => '?string',
        'local_treinamento' => '?string',
        'nome' => '?string',
        'carga_horaria_presencial' => '?datetime',
        'avaliacao_presencial' => '?int',
        'nome_fornecedor' => '?string',
        'observacoes' => '?string',
    ];
}
