<?php

return [
    [
        'title' => 'Início',
        'icon' => 'house',
        'url' => '/',
        'id' => 'IN',
        'value' => '1',
        'hide' => true,
    ],
    /*[
        'title' => 'Gestão de Processos/Atividades',
        'icon' => 'calendar-check',
        'id' => 'PD',
        'value' => '1',
        'children' => [
            [
                'title' => 'Scheduler - Atividades',
                'url' => 'scheduler-atividades',
            ],
            [
                'title' => 'Gerenciar Processos',
                'url' => 'lista-de-pendencias',
            ],
        ],
    ],*/
    [
        'title' => 'Estrutura Organizacional',
        'icon' => 'industry',
        'id' => 'EO',
        'value' => '24',
        'children' => [

            [
                'title' => 'Departamentos/Áreas/Setores',
                'url' => 'departamentos-areas-setores',
            ],
            [
                'title' => 'Cargos/Funções',
                'url' => 'cargos-funcoes',
            ],
        ],
    ],
    [
        'title' => 'Requisições de Pessoal',
        'icon' => 'archive',
        'id' => 'IN',
        'value' => '1',
        'url' => 'requisicoes-de-pessoal',
    ],
    [
        'title' => 'Processos Seletivos',
        'icon' => 'user-plus',
        'id' => 'PS',
        'value' => '14',
        'children' => [
            [
                'title' => 'Modelos de Testes Online',
                'url' => 'processos-seletivos/modelos-de-teste',
            ],
            [
                'title' => 'E-mails de Apoio',
                'url' => 'processos-seletivos/emails-de-apoio',
            ],
            [
                'title' => 'Banco de Candidatos',
                'url' => 'banco-de-candidatos',
            ],
            [
                'title' => 'Gerenciar Vagas Publicadas',
                'url' => 'gestao-de-vagas',
            ],
            [
                'title' => 'Visualizar Vagas Publicadas',
                'url' => 'visualizar-vagas-publicadas',
            ],
            [
                'title' => 'Gerenciar Fontes/Aprovadores',
                'url' => 'processos-seletivos/fontes-aprovadores',
            ],
            [
                'title' => 'Relatórios de Gestão',
                'url' => 'relatorios-de-gestao',
            ],
            [
                'title' => 'Texto de E-mail de Apoio',
                'url' => 'processos-seletivos/textos-de-emails-de-apoio',
            ],
        ],
    ],
    [
        'title' => 'Gestão de Pessoas',
        'icon' => 'users',
        'id' => 'GP',
        'value' => '12',
        'children' => [
            [
                'title' => 'Colaboradores (CLT/PJ)',
                'url' => 'colaboradores',
            ],
            [
                'title' => 'Importação de Colaboradores (CLT)',
                'url' => 'colaboradores/importacao',
            ],
            /*[
                'title' => 'Gestão de Pessoal',
                'url' => 'gestao-de-pessoal',
            ],*/
            [
                'title' => 'Exames Periódicos',
                'url' => 'colaboradores/exames-periodicos',
            ],
            [
                'title' => 'Afastamentos',
                'url' => 'colaboradores/afastamentos',
            ],
            [
                'title' => 'Admissões',
                'url' => 'colaboradores/admissoes',
            ],
            [
                'title' => 'Demissões',
                'url' => 'colaboradores/demissoes',
            ],
            /*[
                'title' => 'Documentos',
                'url' => 'colaboradores/documentos',
            ],*/
            /*[
                'title' => 'Aniversariantes',
                'url' => 'colaboradores/aniversariantes',
            ],*/
            [
                'title' => 'Alocações de Treinamentos',
                'url' => 'alocacoes-de-treinamentos',
            ],
            [
                'title' => 'Avaliações de Experiência',
                'url' => 'avaliacoes-de-experiencia',
            ],
            [
                'title' => 'Avaliações Periódicas',
                'url' => 'avaliacoes-periodicas',
            ],
            [
                'title' => 'PDI - Plano de Desenvolvimento Individuais',
                'url' => 'pdi',
            ],
        ],
    ],
    [
        'title' => 'Job Descriptor',
        'icon' => 'briefcase',
        'url' => 'job-descriptor',
        'id' => 'JD',
        'value' => '13',
    ],
    [
        'title' => 'Programas de Capacitação',
        'icon' => 'graduation-cap',
        'id' => 'PC',
        'value' => '15',
        'children' => [
            [
                'title' => 'Treinamentos',
                'url' => 'treinamentos',
            ],
            [
                'title' => 'Treinamentos de Clientes',
                'url' => 'treinamentos-de-clientes',
            ],
            [
                'title' => 'Pílulas de Conhecimento',
                'url' => 'pilulas-de-conhecimento',
            ],
        ],
    ],
    /*[
        'title' => 'Documentos Corporativos',
        'icon' => 'file',
        'id' => 'IN',
        'value' => '1',
        'url' => 'documentos-corporativos',
    ],*/
    /*[
        'title' => 'Ferramentas de Assessment',
        'icon' => 'bar-chart',
        'id' => 'AS',
        'value' => '17',
        'children' => [
            [
                'title' => 'Modelos de Pesquisa/Assessment',
                'url' => 'modelos-de-pesquisa-assessment',
            ],
            [
                'title' => 'Personalidade - Eneagrama',
                'url' => 'personalidade-eneagrama',
            ],
            [
                'title' => 'Personalidade - Jung',
                'url' => 'personalidade-jung',
            ],
            [
                'title' => 'Personalidade - Estilos LIFO',
                'url' => 'personalidade-estilos-lifo',
            ],
        ],
    ],*/
    [
        'title' => 'Gestão de Desempenho',
        'icon' => 'line-chart',
        'id' => 'DE',
        'value' => '18',
        'children' => [
            [
                'title' => 'Mapeamento de Competências',
                'url' => 'mapeamento-de-competencias',
            ],
            [
                'title' => 'Avaliações de Competências',
                'url' => 'avaliacoes-de-competencias',
            ],
            [
                'title' => 'Modelos de Avaliações',
                'url' => 'modelos-de-avaliacoes',
            ],
            [
                'title' => 'Avaliações por Período de Experiência',
                'url' => 'avaliacoes-por-periodo-de-experiencia',
            ],
            [
                'title' => 'Avaliações Periódicas de Desempenho',
                'url' => 'avaliacoes-periodicas-de-desempenho',
            ],
        ],
    ],
    [
        'title' => 'Gestão de Pesquisas',
        'icon' => 'list-ol',
        'id' => 'PE',
        'value' => '19',
        'children' => [
            [
                'title' => 'Pesquisa de Clima Organizacional',
                'url' => 'pesquisas/clima',
            ],
            [
                'title' => 'Pesquisa de Perfil Profissional',
                'url' => 'pesquisas-de-perfil-profissional',
            ],
            [
                'title' => 'Modelos de Pesquisa/Assessment',
                'url' => 'pesquisas/modelos',
            ],
        ],
    ],
    /*[
        'title' => 'Gestão de Facilities',
        'icon' => 'institution',
        'id' => 'FA',
        'value' => '21',
        'children' => [
            [
                'title' => 'Itens de Vistoria/Manutenção',
                'url' => 'facilities/itens-de-vistoria-manutencao',
            ],
            [
                'title' => 'Cadastro Estrutural',
                'url' => 'facilities/cadastro-estrutural',
            ],
            [
                'title' => 'Modelos de Vistoria/Manutenção',
                'url' => 'facilities/modelos-de-vistoria-manutencao',
            ],
            [
                'title' => 'Gerenciar Vistorias',
                'url' => 'facilities/vistorias',
            ],
            [
                'title' => 'Gerenciar Manutenções',
                'url' => 'facilities/manutencoes',
            ],
            [
                'title' => 'Contas Mensais de Facilities',
                'url' => 'facilities/contas-mensais-de-facilities',
            ],
            [
                'title' => 'Gerenciar Fornecedores',
                'url' => 'facilities/fornecedores',
            ],
        ],
    ],*/
    /*[
        'title' => 'Gestão de Ordens de Serviço',
        'icon' => 'sticky-note',
        'id' => 'OS',
        'value' => '20',
        'url' => 'facilities/ordens-de-servico',
    ],*/
    /*[
        'title' => 'Gestão Comercial',
        'icon' => 'institution',
        'id' => 'IN',
        'value' => '1',
        'children' => [
            [
                'title' => 'Gerenciar Produtos',
                'url' => 'icom/produtos',
            ],
            [
                'title' => 'Gerenciar Clientes',
                'url' => 'icom/clientes',
            ],
            [
                'title' => 'Gerenciar Propostas',
                'url' => 'icom/propostas',
            ],
            [
                'title' => 'Gerenciar Contratos',
                'url' => 'icom/contratos',
            ],
            [
                'title' => 'Modelos de Propostas',
                'url' => 'icom/modelos-de-propostas',
            ],
        ],
    ],*/
    /*[
        'title' => 'Relatórios de Gestão',
        'icon' => 'list',
        'id' => 'IN',
        'value' => '1',
        'url' => 'relatorios-de-gestao',
    ],*/
    /*[
        'title' => 'Gestão de PJs',
        'icon' => 'id-card',
        'id' => 'PJ',
        'value' => '24',
        'url' => 'pj/colaboradores',
    ],*/
    /*[
        'title' => 'Gestão de Processos',
        'icon' => 'truck',
        'id' => 'IN',
        'value' => '1',
        'children' => [
            [
                'title' => 'Estrutura X Processos',
                'url' => 'dimensionamento/estruturas-processos',
            ],
            [
                'title' => 'Gerenciar Equipes',
                'url' => 'dimensionamento/equipes',
            ],
            [
                'title' => 'Crono Análises',
                'url' => 'dimensionamento/crono-analises',
            ],
            [
                'title' => 'Plano de Trabalho',
                'url' => 'dimensionamento/plano-de-trabalho',
            ],
        ],
    ],*/
    [
        'title' => 'Gestão Operacional ST',
        'icon' => 'suitcase',
        'id' => 'IN',
        'value' => '1',
        'children' => [
            [
                'title' => 'Gerenciar Apontamentos',
                'url' => 'st/apontamentos',
            ],
            [
                'title' => 'Requisição de Pessoal',
                'url' => 'requisicoes-de-pessoal/st',
            ],
        ],
    ],
    /*[
        'title' => 'Gestão Operacional CD',
        'icon' => 'blind',
        'id' => 'IN',
        'value' => '1',
        'children' => [
            [
                'title' => 'Gerenciar Apontamentos',
                'url' => 'cd/apontamentos',
            ],
            [
                'title' => 'Requisição de Pessoal',
                'url' => 'requisicoes-de-pessoal/cd',
            ],
        ],
    ],*/
    /*[
        'title' => 'Gestão Operacional EI',
        'icon' => 'history',
        'id' => 'IN',
        'value' => '1',
        'children' => [
            [
                'title' => 'Gerenciar Apontamentos',
                'url' => 'ei/apontamentos',
            ],
            [
                'title' => 'Requisição de Pessoal',
                'url' => 'requisicoes-de-pessoal/ei',
            ],
        ],
    ],*/
    [
        'title' => 'Gestão Operacional PAPD',
        'icon' => 'hospital',
        'id' => 'IN',
        'value' => '1',
        'children' => [
            [
                'title' => 'Gerenciar Pacientes',
                'url' => 'papd/pacientes',
            ],
            [
                'title' => 'Gerenciar Atividades/Deficiências',
                'url' => 'papd/atividades-deficiencias',
            ],
            [
                'title' => 'Relatório de Medição Individual',
                'url' => 'papd/relatorio-de-medicao-individual',
            ],
            [
                'title' => 'Relatório de Medição Equipe',
                'url' => 'papd/relatorio-de-medicao-equipe',
            ],
            [
                'title' => 'Relatório de Medição Consolidado',
                'url' => 'papd/relatorio-de-medicao-consolidado',
            ],
            [
                'title' => 'Requisição de Pessoal',
                'url' => 'requisicoes-de-pessoal/papd',
            ],
        ],
    ],
    /*[
        'title' => 'Gestão Operacional CDH',
        'icon' => 'history',
        'id' => 'IN',
        'value' => '1',
        'children' => [
            [
                'title' => 'Gerenciar Apontamentos',
                'url' => 'cdh/apontamentos',
            ],
            [
                'title' => 'Requisição de Pessoal',
                'url' => 'requisicoes-de-pessoal/cdh',
            ],
        ],
    ],*/
    /*[
        'title' => 'Gestão Operacional Libras',
        'icon' => 'asl-interpreting',
        'id' => 'IN',
        'value' => '1',
        'children' => [
            [
                'title' => 'Gerenciar Agenda',
                'url' => 'icom/sessoes-de-libras',
            ],
            [
                'title' => 'Gerenciar Produtos',
                'url' => 'icom/produtos',
            ],
            [
                'title' => 'Gerenciar Clientes',
                'url' => 'icom/clientes',
            ],
        ],
    ],*/
    [
        'title' => 'Gestão Operacional ICOM',
        'icon' => 'history',
        'id' => 'IN',
        'value' => '1',
        'children' => [
            [
                'title' => 'Gerenciar Apontamentos',
                'url' => 'icom/apontamentos',
            ],
            [
                'title' => 'Requisição de Pessoal',
                'url' => 'requisicoes-de-pessoal/icom',
            ],
            [
                'title' => 'Portal ICOM SP',
                'url' => 'icom/recursos-de-apoio-sp',
            ],
            [
                'title' => 'Portal ICOM OP',
                'url' => 'icom/recursos-de-apoio-op',
            ],
            [
                'title' => 'Configuração de Pesos',
                'url' => 'icom/pesos',
            ],
            [
                'title' => 'Parâmetros Comportamentais',
                'url' => 'icom/parametros-comportamentais',
            ],
            [
                'title' => 'Parâmetros de Qualidade',
                'url' => 'icom/parametros-de-qualidade',
            ],
            [
                'title' => 'Parâmetros de Infraestrutura',
                'url' => 'icom/parametros-de-infraestrutura',
            ],
            [
                'title' => 'Parâmetros Quantitativos',
                'url' => 'icom/parametros-quantitativos',
            ],
        ],
    ],
    /*[
        'title' => 'Gestão Operacional ADM-FIN',
        'icon' => 'history',
        'id' => 'IN',
        'value' => '1',
        'children' => [
            [
                'title' => 'Gerenciar Apontamentos',
                'url' => 'adm-fin/apontamentos',
            ],
            [
                'title' => 'Requisição de Pessoal',
                'url' => 'requisicoes-de-pessoal/adm-fin',
            ],
        ],
    ],*/
    /*[
        'title' => 'Gestão Operacional GExec',
        'icon' => 'history',
        'id' => 'IN',
        'value' => '1',
        'children' => [
            [
                'title' => 'Gerenciar Apontamentos',
                'url' => 'gexec/apontamentos',
            ],
            [
                'title' => 'Requisição de Pessoal',
                'url' => 'requisicoes-de-pessoal/gexec',
            ],
        ],
    ],*/
    /*[
        'title' => 'Gestão Estratégica',
        'icon' => 'star',
        'id' => 'ES',
        'showChildren' => true,
        'children' => [
            [
                'title' => 'Internal Factor Evaluation (IFE)',
                'id' => 'ES',
                'value' => '101',
                'url' => 'analises-ife',
            ],
            [
                'title' => 'External Factor Evaluation (EFE)',
                'id' => 'ES',
                'value' => '102',
                'url' => 'analises-efe',
            ],
            [
                'title' => 'Critical Factor Evaluation (CFE)',
                'id' => 'ES',
                'value' => '103',
                'url' => 'analises-cfe',
            ],
            [
                'title' => 'Análise SWOT',
                'id' => 'ES',
                'value' => '104',
                'url' => 'analises-swot',
            ],
            [
                'title' => 'Análise Concorrência - Multicritérios',
                'id' => 'ES',
                'value' => '105',
                'url' => 'analises-concorrencia-multicriterios',
            ],
            [
                'title' => 'Mapa de Percepção/Grupos',
                'id' => 'ES',
                'value' => '106',
                'url' => 'analises-percepcao-grupos',
            ],
            [
                'title' => 'Matriz ADL - Posição Competitiva',
                'id' => 'ES',
                'value' => '107',
                'url' => 'analises-adl',
            ],
            [
                'title' => 'Matriz Lucratividade X Produtos X Clientes',
                'id' => 'ES',
                'value' => '108',
                'url' => 'analises-lucratividade',
            ],
            [
                'title' => 'Matriz GE - Atratividade X Força Neg.',
                'id' => 'ES',
                'value' => '109',
                'url' => 'analises-ge',
            ],
            [
                'title' => 'Análise da Estrutura das Indústrias',
                'id' => 'ES',
                'value' => '110',
                'url' => 'analises-estrutura-das-industrias',
            ],
            [
                'title' => 'Análise das forças competitivas',
                'id' => 'ES',
                'value' => '111',
                'url' => 'analises-forcas-competitivas',
            ],
            [
                'title' => 'Análise elasticidade de demanda',
                'id' => 'ES',
                'value' => '112',
                'url' => 'analises-elasticidade',
            ],
            [
                'title' => 'Análise do ponto de equilíbrio',
                'id' => 'ES',
                'value' => '113',
                'url' => 'analises-equilibrio',
            ],
            [
                'title' => 'Matriz de tomada de decisão',
                'id' => 'ES',
                'value' => '114',
                'url' => 'analises-tomada-de-decisao',
            ],
            [
                'title' => 'Matriz de Maturidade Digital',
                'id' => 'ES',
                'value' => '115',
                'url' => 'analises-maturidade-digital',
            ],
            [
                'title' => 'Matriz BCG',
                'id' => 'ES',
                'value' => '116',
                'url' => 'analises-bcg',
            ],
            [
                'title' => 'Matriz do Ciclo de Vida do Portifólio',
                'id' => 'ES',
                'value' => '117',
                'url' => 'analises-portifolio',
            ],
            [
                'title' => 'Estrutura das Indústrias',
                'id' => 'ES',
                'value' => '118',
                'url' => 'analises-industrias',
            ],
            [
                'title' => 'Mapa de Grupos',
                'id' => 'ES',
                'value' => '119',
                'url' => 'analises-grupos',
            ],
        ],
    ],*/
    [
        'title' => 'Gestão da Plataforma',
        'icon' => 'server',
        'id' => 'PL',
        'value' => '22',
        'children' => [
            [
                'title' => 'Gestão de Processos',
                'url' => 'gestao-de-processos',
            ],
            [
                'title' => 'Backup/Restore de Database',
                'url' => 'backups',
            ],
            [
                'title' => 'Logs de Acessos',
                'url' => 'logs-acessos',
            ],
            [
                'title' => 'Páginas Visitadas',
                'url' => 'paginas-visitadas',
            ],
            [
                'title' => 'Termos de Uso/Consentimento',
                'url' => 'termos-de-uso-consentimento',
            ],
        ],
    ],
];
