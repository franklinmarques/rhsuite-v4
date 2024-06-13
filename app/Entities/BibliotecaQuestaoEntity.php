<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Models\BibliotecaQuestaoModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property string $tipo
 * @property string $conteudo
 * @property null|string $feedback_correta
 * @property null|string $feedback_incorreta
 * @property null|string $observacoes
 * @property null|string $aleatorizacao
 * @property int|null $id_copia
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read BibliotecaQuestaoEntity|array|null $copia
 */
class BibliotecaQuestaoEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => '?int',
        'nome' => 'string',
        'tipo' => 'string',
        'conteudo' => 'string',
        'feedback_correta' => '?string',
        'feedback_incorreta' => '?string',
        'observacoes' => '?string',
        'aleatorizacao' => '?string',
        'id_copia' => '?int',
    ];

    public function getCopia(): BibliotecaQuestaoEntity|array|null
    {
        return $this->id_copia ? (new BibliotecaQuestaoModel)->find($this->id_copia) : null;
    }
}
