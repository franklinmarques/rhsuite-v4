<?php

namespace App\Entities;

use App\Models\IcomPagamentoAprovacaoModel;
use App\Models\UsuarioModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_aprovacao
 * @property int $id_usuario_prestador
 * @property float|null $total_horas
 * @property float|null $valor_total
 * @property Time|null $data_validacao
 * @property null|string $assinatura_validador
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read IcomPagamentoAprovacaoEntity|array|null $pagamento_aprovacao
 * @property-read UsuarioEntity|array|null $usuario_prestador
 */
class IcomPagamentoConsolidadoEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_aprovacao' => 'int',
        'id_usuario_prestador' => 'int',
        'total_horas' => '?float',
        'valor_total' => '?float',
        'data_validacao' => '?datetime',
        'assinatura_validador' => '?string',
    ];

    public function getPagamentoAprovacao(): IcomPagamentoAprovacaoEntity|array|null
    {
        return $this->id_aprovacao ? (new IcomPagamentoAprovacaoModel)->find($this->id_aprovacao) : null;
    }

    public function getUsuarioPrestador(): UsuarioEntity|array|null
    {
        return $this->id_usuario_prestador ? (new UsuarioModel)->find($this->id_usuario_prestador) : null;
    }
}
