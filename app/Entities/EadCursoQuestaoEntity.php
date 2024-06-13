<?php

namespace App\Entities;

use App\Entities\Relations\EadCursoPaginaTrait;
use App\Models\BibliotecaQuestaoModel;
use App\Models\EadCursoQuestaoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property int $id_pagina
 * @property null|string $tipo
 * @property null|string $conteudo
 * @property null|string $feedback_correta
 * @property null|string $feedback_incorreta
 * @property null|string $observacoes
 * @property null|string $aleatorizacao
 * @property int|null $id_biblioteca
 * @property int|null $id_copia
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read BibliotecaQuestaoEntity|array|null $biblioteca_questao
 * @property-read self|array|null $copia
 */
class EadCursoQuestaoEntity extends Entity
{
    use EadCursoPaginaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'nome' => 'string',
        'id_pagina' => 'int',
        'tipo' => '?string',
        'conteudo' => '?string',
        'feedback_correta' => '?string',
        'feedback_incorreta' => '?string',
        'observacoes' => '?string',
        'aleatorizacao' => '?string',
        'id_biblioteca' => '?int',
        'id_copia' => '?int',
    ];

    public function getBibliotecaQuestao(): BibliotecaQuestaoEntity|array|null
    {
        return $this->id_biblioteca ? (new BibliotecaQuestaoModel)->find($this->id_biblioteca) : null;
    }

    public function getCopia(): self|array|null
    {
        return $this->id_copia ? (new EadCursoQuestaoModel)->find($this->id_copia) : null;
    }
}
