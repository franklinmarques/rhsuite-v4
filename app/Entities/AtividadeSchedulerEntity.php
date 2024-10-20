<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $atividade
 * @property int|null $dia
 * @property int|null $semana
 * @property int|null $mes
 * @property string $objetivos
 * @property Time $data_cadastro
 * @property null|string $data_limite
 * @property string $envolvidos
 * @property null|string $observacoes
 * @property null|string $processo_roteiro
 * @property UploadedFile|null $documento_1
 * @property UploadedFile|null $documento_2
 * @property UploadedFile|null $documento_3
 * @property int $lembrar
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class AtividadeSchedulerEntity extends Entity
{
    use UsuarioEmpresaTrait, UsuarioTrait;

    protected $datamap = [];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_usuario' => '?int',
        'atividade' => 'string',
        'dia' => '?int-bool',
        'semana' => '?int-bool',
        'mes' => '?int-bool',
        'objetivos' => 'string',
        'data_cadastro' => 'datetime',
        'data_limite' => '?string',
        'envolvidos' => 'string',
        'observacoes' => '?string',
        'processo_roteiro' => '?string',
        'documento_1' => '?file-old[arquivos.pdf]',
        'documento_2' => '?file-old[arquivos.pdf]',
        'documento_3' => '?file-old[arquivos.pdf]',
        'lembrar' => 'int-bool',
    ];
}
