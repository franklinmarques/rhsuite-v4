<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsuariosTable extends Migration
{
    public function up(): void
    {
        $this->forge
            ->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'id_empresa' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                ],
                'nome' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'tipo' => [
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                ],
                'url' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'data_nascimento' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'sexo' => [
                    'type' => "ENUM('M','F')",
                    'null' => true,
                ],
                'id_depto' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                ],
                'id_area' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                ],
                'id_setor' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                ],
                'id_cargo' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                ],
                'id_funcao' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                ],
                'municipio' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'local_trabalho' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'foto' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'foto_descricao' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'cabecalho' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'imagem_inicial' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'tipo_tela_inicial' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'comment' => "1 - imagem padrão; 2 - vídeo padrão; 3 - imagem personalizada; 4 - vídeo personalizado",
                    'default' => 1,
                ],
                'pagina_inicial' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'recolher_menu' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'null' => true,
                ],
                'imagem_fundo' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'video_fundo' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'assinatura_digital' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'tipo_vinculo' => [
                    'type' => 'SMALLINT',
                    'constraint' => 1,
                    'comment' => "1 - CLT; 2 - MEI; 3 - PJ",
                    'null' => true,
                ],
                'rg' => [
                    'type' => 'VARCHAR',
                    'constraint' => 13,
                    'null' => true,
                ],
                'cpf' => [
                    'type' => 'VARCHAR',
                    'constraint' => 14,
                    'null' => true,
                ],
                'cnpj' => [
                    'type' => 'VARCHAR',
                    'constraint' => 18,
                    'null' => true,
                ],
                'pis' => [
                    'type' => 'VARCHAR',
                    'constraint' => 14,
                    'null' => true,
                ],
                'razao_social' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'nome_fantasia' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'nome_mae' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'nome_pai' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'endereco' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'numero' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => true,
                ],
                'complemento' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'bairro' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'id_cidade' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                ],
                'id_estado' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                ],
                'cep' => [
                    'type' => 'VARCHAR',
                    'constraint' => 9,
                    'null' => true,
                ],
                'telefone' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'email' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'unique' => true,
                ],
                'senha' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'nova_senha' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'token' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'unique' => true,
                ],
                'email_verificado_em' => [
                    'type' => 'TIMESTAMP',
                    'null' => true,
                ],
                'email_anterior' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'unique' => true,
                    'null' => true,
                ],
                'endereco_ip1' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'endereco_ip2' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'geolocalizacao_1' => [
                    'type' => 'VARCHAR',
                    'constraint' => 30,
                    'null' => true,
                ],
                'geolocalizacao_2' => [
                    'type' => 'VARCHAR',
                    'constraint' => 30,
                    'null' => true,
                ],
                'matricula' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'codigo_pj' => [
                    'type' => 'VARCHAR',
                    'constraint' => 10,
                    'null' => true,
                ],
                'contrato' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'centro_custo' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'nome_banco' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'agencia_bancaria' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'conta_bancaria' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'tipo_conta_bancaria' => [
                    'type' => 'CHAR',
                    'constraint' => 1,
                    'comment' => "C - Corrente; P - Poupança",
                    'null' => true,
                ],
                'operacao_conta_bancaria' => [
                    'type' => 'VARCHAR',
                    'constraint' => 200,
                    'null' => true,
                ],
                'pessoa_conta_bancaria' => [
                    'type' => 'CHAR',
                    'constraint' => 1,
                    'comment' => "F- física; J - juríduca",
                    'null' => true,
                ],
                'nome_cartao' => [
                    'type' => 'VARCHAR',
                    'constraint' => 200,
                    'null' => true,
                ],
                'valor_vt' => [
                    'type' => 'VARCHAR',
                    'constraint' => 200,
                    'null' => true,
                ],
                'data_cadastro' => [
                    'type' => 'DATETIME',
                ],
                'data_editado' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'data_admissao' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'data_demissao' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'tipo_demissao' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => true,
                ],
                'observacoes_demissao' => [
                    'type' => 'LONGTEXT',
                    'null' => true,
                ],
                'nivel_acesso' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => true,
                ],
                'hash_acesso' => [
                    'type' => 'LONGTEXT',
                    'null' => true,
                ],
                'hash_acesso_original' => [
                    'type' => 'LONGTEXT',
                    'null' => true,
                ],
                'max_colaboradores' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => true,
                ],
                'observacoes_histórico' => [
                    'type' => 'LONGTEXT',
                    'null' => true,
                ],
                'observacoes_avaliacao_exp' => [
                    'type' => 'LONGTEXT',
                    'null' => true,
                ],
                'status' => [
                    'type' => 'INT',
                    'constraint' => 2,
                    'null' => true,
                ],
                'ativo' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'null' => true,
                ],
                'possui_apontamento_horas' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'null' => true,
                ],
                'faz_somente_apontamento' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'null' => true,
                ],
                'saldo_apontamentos' => [
                    'type' => 'TIME',
                    'null' => true,
                ],
                'flag_ultimo_apontamento' => [
                    'type' => 'CHAR',
                    'constraint' => 1,
                    'comment' => "E - entrada; S - saída",
                    'null' => true,
                ],
                'data_hora_ultimo_apontamento' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'visualizacao_pilula_conhecimento' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'null' => true,
                ],
                'visualizacao_rodape' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'null' => true,
                ],
                'banco_horas_icom' => [
                    'type' => 'VARCHAR',
                    'constraint' => 10,
                    'null' => true,
                ],
                'banco_horas_icom_2' => [
                    'type' => 'VARCHAR',
                    'constraint' => 10,
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'deleted_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ])
            ->addPrimaryKey('id')
            ->addForeignKey('id_empresa', 'usuarios', 'id', 'CASCADE', 'RESTRICT')
            ->createTable('usuarios', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('usuarios');
    }
}
