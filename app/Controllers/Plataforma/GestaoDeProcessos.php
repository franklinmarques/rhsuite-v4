<?php

namespace App\Controllers\Plataforma;

use App\Cells\ButtonCell;
use App\Controllers\BaseController;
use App\Entities\Abcbr304ProcessoEntity;
use App\Libraries\DataTables;
use App\Models\Abcbr304ProcessoModel;
use CodeIgniter\HTTP\ResponseInterface;

class GestaoDeProcessos extends BaseController
{
    public function index(): string
    {
        return view('plataforma/gestao_de_processos', ['urlPaginas' => self::getUrlPaginas()]);
    }

    public function list(): ResponseInterface
    {
        $query = db_connect()
            ->table('abcbr304_processos')
            ->select('url_pagina, orientacoes_gerais, id')
            ->where('id_empresa', session('id_empresa'))
            ->get();

        $config = [
            'search' => ['url_pagina', 'orientacoes_gerais'],
        ];
        $output = (new DataTables($config))->generate($query);

        $urlPaginas = self::getUrlPaginas();

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $urlPagina = $urlPaginas[$row->url_pagina] ?? $row->url_pagina,
                $row->orientacoes_gerais,
                ButtonCell::edit(
                    onclick: "editProcesso('" . url_to('gestao_de_processos.edit', $row->id) . "')",
                    title: 'Editar processo'
                ) .
                ButtonCell::delete(
                    onclick: "deleteProcesso('" . url_to('gestao_de_processos.delete', $row->id) . "', '$urlPagina')",
                    title: 'Excluir processo'
                ),
            ];
        }

        $output->data = $data;
        return $this->response->setJSON($output);
    }

    private static function getUrlPaginas(): array
    {
        return [
            '' => 'selecione...',
            'home' => 'Início',
            'atividades' => 'Lista de Pendências | To Do',
            'atividades_scheduler' => 'Scheduler - Atividades',
            'Gestão Operacional GT' => [
                'funcionario/novo' => 'Adicionar Colaborador (CLT/PJ)',
                'funcionario/editar' => 'Editar Colaborador (CLT/PJ)',
                'funcionario' => 'Gerenciar Colaboradores (CLT/PJ)',
                'funcionario/importar_funcionario' => 'Importar Colaboradores (CLT)',
                'gestao_de_pessoal' => 'Relatórios Gestão GP',
                'examePeriodico' => 'Relatórios de Exames Periódicos',
                'usuario_afastamentos' => 'Relatório de Afastamentos',
                'usuario_demissoes' => 'Relatório de Demissões',
                'funcionario/aniversariantes' => 'Lista de Aniversariantes',
                'ead/funcionarios' => 'Gerenciar Alocação Treinamentos',
                'avaliacaoexp_avaliados/status/2' => 'Status Avaliações Experiência',
                'avaliacaoexp_avaliados/status/1' => 'Status Avaliações Periódicas',
                'pdi' => 'PDIs - Plane de Desenvolvimento Individual',
            ],
            'Estrutura Organizacional' => [
                'estruturas' => 'Gerenciar Estruturas',
                'cargo_funcao' => 'Gerenciar Cargos/Funções',
            ],
            'Job Descriptor' => [
                'job_descriptor' => 'Job Descriptor',
            ],
            'Gestão Processos Seletivos' => [
                'recrutamento_modelos' => 'Modelos de Testes Online',
                'requisicao_pessoal_emails' => 'E-mails - De Apoio',
                'recrutamento_candidatos' => 'Banco de Home',
                'requisicao_pessoal' => 'Gerenciar Requisições Pessoal',
                'requisicao_pessoal_fontes' => 'Gerenciar Fontes/Aprovadores',
            ],
            'Programas de Capacitação' => [
                'ead/cursos/novo' => 'Adicionar Treinamento',
                'ead/cursos/editar' => 'Editar Treinamento',
                'ead/cursos' => 'Gerenciar Treinamentos',
                'ead/clientes' => 'Gerenciar Treinamentos Clientes',
                'ead/pilulas_conhecimento' => 'Gerenciar Pílulas Conhecimento',
            ],
            'Gestão de Treinamentos' => [
                'ead/treinamento' => 'Meus Treinamentos',
                'ead/cursos/disponiveis' => 'Treinamentos Disponíveis',
            ],
            'Gestão de Documentos Corporativos' => [
                'documentos/organizacao' => 'Adicionar Documento',
                'documentos/organizacao/gerenciar' => 'Gerenciar Documentos Organizacionais',
                'documentos/colaborador/gerenciar' => 'Meus Documentos',
            ],
            'Ferramentas de Assessment' => [
                'pesquisa_modelos' => 'Modelos de Pesquisa/Assessment',
                'pesquisa/eneagrama' => 'Personalidade - Eneagrama',
                'pesquisa/jung' => 'Personalidade - Jung',
                'pesquisa/lifo' => 'Personalidade - Estilos LIFO',
                'pesquisa/potencial-ninebox' => 'Potencial-NineBox',
            ],
            'Gestão de Desempenho' => [
                'competencias/cargos' => 'Mapeamento de Competências',
                'competencias/avaliacao' => 'Avaliações por Competências',
                'avaliacaoexp_modelos' => 'Modelos de Avaliações',
                'avaliacaoexp_avaliados' => 'Avaliações Período Experiência',
                'avaliacaoexp' => 'Avaliações Periódicas Desempenho',
            ],
            'Gestão de Pesquisas' => [
                'pesquisa/clima' => 'Pesquisa de Clima Organizacional',
                'pesquisa/perfil' => 'Pesquisa de Perfil Profissional',
                'pesquisa_modelos' => 'Modelos de Pesquisa/Assessment',
            ],
            'Gestão de Facilities' => [
                'facilities/empresas' => 'Itens de Vistoria/Manutenção',
                'facilities/estruturas' => 'Cadastro Estrutural',
                'facilities/modelos' => 'Modelos de Vistorias/Manutenções',
                'facilities/vistorias' => 'Gerenciar Vistorias',
                'facilities/manutencoes' => 'Gerenciar Manutenções',
                'facilities/contas_mensais' => 'Contas Mensais Facilities',
                'facilities/fornecedores_prestadores' => 'Gerenciar Fornecedores',
                'facilities/ordens_servico' => 'Gerenciar Ordens de Serviço',
            ],
            'Gestão de Processos' => [
                'relatorios_gestao' => 'Relatórios de Gestão',
            ],
            'Gestão Operacional ST' => [
                'st/apontamento' => 'Gerenciar Apontamentos',
                'requisicao_pessoal/st' => 'Requisição de Pessoal',
            ],
            'Gestão Operacional CD' => [
                'cd/apontamento' => 'Gerenciar Apontamentos',
                'requisicao_pessoal/cd' => 'Requisição de Pessoal',
            ],
            'Gestão Operacional EI' => [
                'ei/apontamento' => 'Gerenciar Apontamentos',
                'requisicao_pessoal/ei' => 'Requisição de Pessoal',
            ],
            'Gestão Operacional PAPD' => [
                'papd/atendimentos' => 'Gerenciar Atendimentos',
                'papd/pacientes' => 'Gerenciar Pacientes',
                'papd/atividades_deficiencias' => 'Gerenciar Atividades/Deficiências',
                'papd/relatorios/medicao_mensal' => 'Relatório de Medição (Individual)',
                'papd/relatorios/medicao_consolidada' => 'Relatório de Medição (Equipe)',
                'papd/relatorios/medicao_anual' => 'Relatório de Medição (Consolidado)',
                'requisicao_pessoal/papd' => 'Gerenciar Requisição de Pessoal',
            ],
            'Gestão Operacional CDH' => [
                'cdh/apontamento' => 'Gerenciar Apontamentos',
                'requisicao_pessoal/cdh' => 'Requisição de Pessoal',
            ],
            'Gestão Operacional ICOM' => [
                'icom/apontamento' => 'Gerenciar Apontamentos',
                'requisicao_pessoal/icom' => 'Requisição de Pessoal',
                'icom/recursos_apoio_sp' => 'Portal ICOM SP',
                'icom/recursos_apoio_op' => 'Portal ICOM OP',
            ],
            'Gestão Operacional ADM-FIN' => [
                'adm-fin/apontamento' => 'Gerenciar Apontamentos',
                'requisicao_pessoal/adm-fin' => 'Requisição de Pessoal',
            ],
            'Gestão Operacional GExec' => [
                'gexec/apontamento' => 'Gerenciar Apontamentos',
                'requisicao_pessoal/gexec' => 'Requisição de Pessoal',
            ],
            'Gestão da Plataforma' => [
                'gestao_processos' => 'Gestão de Processos',
                'backup' => 'Backup/Restore de Database',
                'log_usuarios' => 'Log de Usuários',
            ],
        ];
    }

    public function new(): ResponseInterface
    {
        $data['id_empresa'] = session('id_empresa');
        $data['urlPaginas'] = self::getUrlPaginas();
        return $this->response->setJSON($data);
    }

    public function create(): ResponseInterface
    {
        return $this->baseCreate(new Abcbr304ProcessoModel, new Abcbr304ProcessoEntity, 'Processo criado com sucesso!');
    }

    public function edit(int $id): ResponseInterface
    {
        return $this->baseEdit(new Abcbr304ProcessoModel, $id, 'Processo não encontrado.');
    }

    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new Abcbr304ProcessoModel, $id, 'Processo atualizado com sucesso!', 'Processo não encontrado.');

    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new Abcbr304ProcessoModel, $id, 'Processo excluído com sucesso!');
    }
}