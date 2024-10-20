<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Models\EadAreaConhecimentoModel;
use App\Models\EadCategoriaModel;
use App\Models\EadCursoModel;
use App\Libraries\Entity;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property string $nome
 * @property int $id_empresa
 * @property int $publico
 * @property int $gratuito
 * @property null|string $descricao
 * @property Time $data_cadastro
 * @property Time|null $data_editado
 * @property int $horas_duracao
 * @property null|string $objetivos
 * @property null|string $competencias_genericas
 * @property null|string $competencias_especificas
 * @property null|string $competencias_comportamentais
 * @property null|string $categoria
 * @property int|null $id_categoria
 * @property null|string $area_conhecimento
 * @property int|null $id_area
 * @property null|string $consultor
 * @property UploadedFile|null $foto_consultor
 * @property null|string $curriculo
 * @property UploadedFile|null $foto_treinamento
 * @property null|string $pre_requisitos
 * @property int $progressao_linear
 * @property int $status
 * @property int|null $id_copia
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EadAreaConhecimentoEntity|array|null $area
 * @property-read EadCategoriaEntity|array|null $categoria_ead
 * @property-read self|array|null $copia
 */
class EadCursoEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'nome' => 'string',
        'id_empresa' => 'int',
        'publico' => 'int',
        'gratuito' => 'int',
        'descricao' => '?string',
        'data_cadastro' => 'datetime',
        'data_editado' => '?datetime',
        'horas_duracao' => 'int',
        'objetivos' => '?string',
        'competencias_genericas' => '?string',
        'competencias_especificas' => '?string',
        'competencias_comportamentais' => '?string',
        'categoria' => '?string',
        'id_categoria' => '?int',
        'area_conhecimento' => '?string',
        'id_area' => '?int',
        'consultor' => '?string',
        'foto_consultor' => '?file-old[imagens.usuarios]',
        'curriculo' => '?string',
        'foto_treinamento' => '?file-old[imagens.usuarios]',
        'pre_requisitos' => '?string',
        'progressao_linear' => 'int',
        'status' => 'int',
        'id_copia' => '?int',
    ];

    public function getArea(): EadAreaConhecimentoEntity|array|null
    {
        return $this->id_area ? (new EadAreaConhecimentoModel)->find($this->id_area) : null;
    }

    public function getCategoriaEad(): EadCategoriaEntity|array|null
    {
        return $this->id_categoria ? (new EadCategoriaModel)->find($this->id_categoria) : null;
    }

    public function getCopia(): self|array|null
    {
        return $this->id_copia ? (new EadCursoModel)->find($this->id_copia) : null;
    }
}
