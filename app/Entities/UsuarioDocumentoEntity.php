<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioTrait;
use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_usuario
 * @property int $tipo
 * @property string $nome
 * @property UploadedFile|null $arquivo
 * @property Time|null $data_inicio
 * @property Time|null $data_termino
 * @property float|null $valor_hora_periodo
 * @property float|null $valor_mensal
 * @property Time|null $qtde_horas_mensais
 * @property null|string $localidade
 * @property int|null $status_ativo
 * @property Time|null $created_at
 * @property Time|null $updated_at
 */
class UsuarioDocumentoEntity extends Entity
{
    use UsuarioTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_usuario' => 'int',
        'tipo' => 'int-bool',
        'nome' => 'string',
        'arquivo' => '?file-old[arquivos.documentos.colaborador]',
        'data_inicio' => '?datetime',
        'data_termino' => '?datetime',
        'valor_hora_periodo' => '?float',
        'valor_mensal' => '?float',
        'qtde_horas_mensais' => '?datetime',
        'localidade' => '?string',
        'status_ativo' => '?int-bool',
    ];
}
