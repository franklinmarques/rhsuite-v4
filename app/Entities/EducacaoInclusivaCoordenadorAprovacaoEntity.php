<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Models\UsuarioModel;
use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property int $id_aprovador
 * @property int $ano_referencia
 * @property int $semestre_referencia
 * @property int $mes_referencia
 * @property null|string $cliente_aprovacao
 * @property null|string $depto_aprovacao
 * @property null|string $cargo_aprovacao
 * @property Time $data_liberacao
 * @property UploadedFile|null $arquivo_assinatura_aprovacao
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read UsuarioEntity|array|null $aprovador
 */
class EducacaoInclusivaCoordenadorAprovacaoEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'id_aprovador' => 'int',
        'ano_referencia' => 'int',
        'semestre_referencia' => 'int-bool',
        'mes_referencia' => 'int',
        'cliente_aprovacao' => '?string',
        'depto_aprovacao' => '?string',
        'cargo_aprovacao' => '?string',
        'data_liberacao' => 'datetime',
        'arquivo_assinatura_aprovacao' => '?file-old[arquivos.ei.assinatura_digital]',
    ];

    public function getAprovador(): UsuarioEntity|array|null
    {
        return $this->id_aprovador ? (new UsuarioModel)->find($this->id_aprovador) : null;
    }
}
