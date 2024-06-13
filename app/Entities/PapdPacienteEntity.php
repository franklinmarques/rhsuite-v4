<?php

namespace App\Entities;

use App\Entities\Relations\UsuarioEmpresaTrait;
use App\Models\DeficienciaModel;
use App\Models\EstadoModel;
use App\Models\MunicipioModel;
use App\Models\PapdHipoteseDiagnosticaModel;
use App\Libraries\Entity;
use CodeIgniter\I18n\Time;

/**
 * @property int $id
 * @property int $id_empresa
 * @property string $nome
 * @property null|string $cpf
 * @property Time $data_nascimento
 * @property string $sexo
 * @property int|null $id_deficiencia
 * @property null|string $cadastro_municipal
 * @property int|null $id_hipotese_diagnostica
 * @property null|string $logradouro
 * @property int|null $numero
 * @property null|string $complemento
 * @property null|string $bairro
 * @property int|null $cidade
 * @property null|string $cidade_nome
 * @property int|null $estado
 * @property null|string $cep
 * @property null|string $nome_responsavel_1
 * @property null|string $telefone_fixo_1
 * @property null|string $nome_responsavel_2
 * @property null|string $telefone_fixo_2
 * @property null|string $telefone_celular_2
 * @property Time $data_ingresso
 * @property Time|null $data_inativo
 * @property Time|null $data_fila_espera
 * @property Time|null $data_afastamento
 * @property null|string $contratante
 * @property null|string $contrato
 * @property int $id_instituicao
 * @property string $status
 * @property null|string $telefone_celular_1
 * @property Time|null $created_at
 * @property Time|null $updated_at
 * @property-read EstadoEntity|array|null $estado_entity
 * @property-read MunicipioEntity|array|null $cidade_entity
 * @property-read DeficienciaEntity|array|null $deficiencia
 * @property-read PapdHipoteseDiagnosticaEntity|array|null $hipotese_diagnostica
 */
class PapdPacienteEntity extends Entity
{
    use UsuarioEmpresaTrait;

    protected $datamap = ['id_estado' => 'estado', 'id_cidade' => 'cidade', 'cod_uf' => 'estado', 'cod_mun' => 'cidade'];
    protected $dates   = ['created_at', 'updated_at'];
    protected $casts   = [
        'id' => 'int',
        'id_empresa' => 'int',
        'nome' => 'string',
        'cpf' => '?string',
        'data_nascimento' => 'datetime',
        'sexo' => 'string',
        'id_deficiencia' => '?int',
        'cadastro_municipal' => '?string',
        'id_hipotese_diagnostica' => '?int',
        'logradouro' => '?string',
        'numero' => '?int',
        'complemento' => '?string',
        'bairro' => '?string',
        'cidade' => '?int',
        'cidade_nome' => '?string',
        'estado' => '?int',
        'cep' => '?string',
        'nome_responsavel_1' => '?string',
        'telefone_fixo_1' => '?string',
        'nome_responsavel_2' => '?string',
        'telefone_fixo_2' => '?string',
        'telefone_celular_2' => '?string',
        'data_ingresso' => 'datetime',
        'data_inativo' => '?datetime',
        'data_fila_espera' => '?datetime',
        'data_afastamento' => '?datetime',
        'contratante' => '?string',
        'contrato' => '?string',
        'id_instituicao' => 'int',
        'status' => 'string',
        'telefone_celular_1' => '?string',
    ];

    /**
     * @return EstadoEntity|array|null
     * @todo Renomear campo para "cod_uf" ou "id_estado"
     */
    public function getEstadoEntity(): EstadoEntity|array|null
    {
        return $this->estado ? (new EstadoModel)->find($this->estado) : null;
    }

    /**
     * @return MunicipioEntity|array|null
     * @todo Renomear campo para "cod_mun" ou "id_cidade"
     */
    public function getCidadeEntity(): MunicipioEntity|array|null
    {
        return $this->cidade ? (new MunicipioModel)->find($this->cidade) : null;
    }

    public function getDeficiencia(): DeficienciaEntity|array|null
    {
        return $this->id_deficiencia ? (new DeficienciaModel)->find($this->id_deficiencia) : null;
    }

    public function getHipoteseDiagnostica(): PapdHipoteseDiagnosticaEntity|array|null
    {
        return $this->id_hipotese_diagnostica ? (new PapdHipoteseDiagnosticaModel)->find($this->id_hipotese_diagnostica) : null;
    }
}
