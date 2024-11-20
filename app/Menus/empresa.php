<?php

return [
    [
        'title' => 'Início',
        'icon' => 'house',
        'route' => '/',
        'id' => 'IN',
        'value' => '1',
        'hide' => true,
    ],
    [
        'title' => 'Processos/Atividades',
        'icon' => 'calendar-check',
        'id' => 'PD',
        'value' => '1',
        'children' => [
            [
                'title' => 'Scheduler - Atividades',
                'route' => 'scheduler_de_atividades',
            ],
            [
                'title' => 'Gestão de Processos',
                'route' => 'processos_de_atividades',
            ],
        ],
    ],
    [
        'title' => 'Estrutura Organizacional',
        'icon' => 'industry',
        'id' => 'EO',
        'value' => '24',
        'children' => [

            [
                'title' => 'Departamentos/Áreas/Setores',
                'route' => 'departamentos_areas_setores',
            ],
            [
                'title' => 'Cargos/Funções',
                'route' => 'cargos_funcoes',
            ],
        ],
    ],
    [
        'title' => 'Requisições de Pessoal',
        'icon' => 'archive',
        'id' => 'IN',
        'value' => '1',
        'route' => 'requisicoes_de_pessoal',
    ],
    [
        'title' => 'Processos Seletivos',
        'icon' => 'user-plus',
        'id' => 'PS',
        'value' => '14',
        'children' => [
            [
                'title' => 'Modelos de Testes Online',
                'route' => 'modelos_de_testes_online',
            ],
            [
                'title' => 'E-mails de Apoio',
                'route' => 'emails_de_apoio',
            ],
            [
                'title' => 'Banco de Candidatos',
                'route' => 'banco_de_candidatos',
            ],
            [
                'title' => 'Gerenciar Vagas Publicadas',
                'route' => 'gestao_de_vagas',
            ],
            [
                'title' => 'Visualizar Vagas Publicadas',
                'route' => 'vagas',
            ],
            [
                'title' => 'Gerenciar Fontes/Aprovadores',
                'route' => 'fontes_aprovadores',
            ],
            [
                'title' => 'Relatórios de Gestão',
                'route' => 'relatorios_de_gestao',
            ],
            [
                'title' => 'Texto de E-mail de Apoio',
                'route' => 'textos_de_emails_de_apoio',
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
                'route' => 'colaboradores',
            ],
            [
                'title' => 'Importação de Colaboradores (CLT)',
                'route' => 'importacao_de_colaboradores',
            ],
            /*[
                'title' => 'Gestão de Pessoal',
                'route' => 'gestao_de_pessoal',
            ],*/
            [
                'title' => 'Exames Periódicos',
                'route' => 'exames_periodicos',
            ],
            [
                'title' => 'Afastamentos',
                'route' => 'afastamentos',
            ],
            [
                'title' => 'Admissões',
                'route' => 'admissoes',
            ],
            [
                'title' => 'Demissões',
                'route' => 'demissoes',
            ],
            /*[
                'title' => 'Documentos',
                'route' => 'documentos',
            ],*/
            /*[
                'title' => 'Aniversariantes',
                'route' => 'aniversariantes',
            ],*/
            [
                'title' => 'Alocações de Treinamentos',
                'route' => 'alocacoes_de_treinamentos',
            ],
            [
                'title' => 'Avaliações de Experiência',
                'route' => 'avaliacoes_de_experiencia',
            ],
            [
                'title' => 'Avaliações Periódicas',
                'route' => 'avaliacoes_periodicas',
            ],
            [
                'title' => 'PDI - Plano de Desenvolvimento Individuais',
                'route' => 'pdi',
            ],
        ],
    ],
    [
        'title' => 'Job Descriptor',
        'icon' => 'briefcase',
        'route' => 'job_descriptor',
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
                'route' => 'treinamentos',
            ],
            [
                'title' => 'Treinamentos de Clientes',
                'route' => 'treinamentos_de_clientes',
            ],
            [
                'title' => 'Pílulas de Conhecimento',
                'route' => 'pilulas_de_conhecimento',
            ],
        ],
    ],
    /*[
        'title' => 'Documentos Corporativos',
        'icon' => 'file',
        'id' => 'IN',
        'value' => '1',
        'route' => 'documentos_corporativos',
    ],*/
    [
        'title' => 'Ferramentas de Assessment',
        'icon' => 'bar-chart',
        'id' => 'AS',
        'value' => '17',
        'children' => [
            [
                'title' => 'Modelos de Pesquisa/Assessment',
                'route' => 'modelos_de_assessment',
            ],
            [
                'title' => 'Personalidade - Eneagrama',
                'route' => 'personalidade_eneagrama',
            ],
            [
                'title' => 'Personalidade - Jung',
                'route' => 'personalidade_jung',
            ],
            [
                'title' => 'Personalidade - Estilos LIFO',
                'route' => 'personalidade_estilos_lifo',
            ],
        ],
    ],
    [
        'title' => 'Gestão de Desempenho',
        'icon' => 'line-chart',
        'id' => 'DE',
        'value' => '18',
        'children' => [
            [
                'title' => 'Mapeamento de Competências',
                'route' => 'mapeamento_de_competencias',
            ],
            [
                'title' => 'Avaliações de Competências',
                'route' => 'avaliacoes_de_competencias',
            ],
            [
                'title' => 'Modelos de Avaliações',
                'route' => 'modelos_de_avaliacoes',
            ],
            [
                'title' => 'Avaliações por Período de Experiência',
                'route' => 'avaliacoes_por_periodo_de_experiencia',
            ],
            [
                'title' => 'Avaliações Periódicas de Desempenho',
                'route' => 'avaliacoes_periodicas_de_desempenho',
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
                'route' => 'pesquisas_de_clima',
            ],
            [
                'title' => 'Pesquisa de Perfil Profissional',
                'route' => 'pesquisas_de_perfil',
            ],
            [
                'title' => 'Modelos de Pesquisa/Assessment',
                'route' => 'modelos_de_pesquisas',
            ],
        ],
    ],
    [
        'title' => 'Gestão de Facilities',
        'icon' => 'institution',
        'id' => 'FA',
        'value' => '21',
        'children' => [
            [
                'title' => 'Itens de Vistoria/Manutenção',
                'route' => 'facilities_itens_de_vistoria_manutencao',
            ],
            [
                'title' => 'Cadastro Estrutural',
                'route' => 'facilities_cadastro_estrutural',
            ],
            [
                'title' => 'Modelos de Vistoria/Manutenção',
                'route' => 'facilities_modelos_de_vistoria_manutencao',
            ],
            [
                'title' => 'Gestão de Vistorias',
                'route' => 'facilities_vistorias',
            ],
            [
                'title' => 'Gestão de Manutenções',
                'route' => 'facilities_manutencoes',
            ],
            [
                'title' => 'Contas Mensais de Facilities',
                'route' => 'facilities_contas_mensais',
            ],
            [
                'title' => 'Gestão de Fornecedores',
                'route' => 'facilities_fornecedores',
            ],
        ],
    ],
    [
        'title' => 'Gestão de Ordens de Serviço',
        'icon' => 'sticky-note',
        'id' => 'OS',
        'value' => '20',
        'route' => 'facilities_ordens_de_servico',
    ],
    /*[
        'title' => 'Gestão Comercial',
        'icon' => 'institution',
        'id' => 'IN',
        'value' => '1',
        'children' => [
            [
                'title' => 'Gerenciar Produtos',
                'route' => 'icom_produtos',
            ],
            [
                'title' => 'Gerenciar Clientes',
                'route' => 'icom_clientes',
            ],
            [
                'title' => 'Gerenciar Propostas',
                'route' => 'icom_propostas',
            ],
            [
                'title' => 'Gerenciar Contratos',
                'route' => 'icom_contratos',
            ],
            [
                'title' => 'Modelos de Propostas',
                'route' => 'icom_modelos_de_propostas',
            ],
        ],
    ],*/
    /*[
        'title' => 'Relatórios de Gestão',
        'icon' => 'list',
        'id' => 'IN',
        'value' => '1',
        'route' => 'relatorios_de_gestao',
    ],*/
    /*[
        'title' => 'Gestão de PJs',
        'icon' => 'id-card',
        'id' => 'PJ',
        'value' => '24',
        'route' => 'pj_colaboradores',
    ],*/
    /*[
        'title' => 'Gestão de Processos',
        'icon' => 'truck',
        'id' => 'IN',
        'value' => '1',
        'children' => [
            [
                'title' => 'Estrutura X Processos',
                'route' => 'dimensionamento_estruturas_processos',
            ],
            [
                'title' => 'Gerenciar Equipes',
                'route' => 'dimensionamento_equipes',
            ],
            [
                'title' => 'Crono Análises',
                'route' => 'dimensionamento_crono_analises',
            ],
            [
                'title' => 'Plano de Trabalho',
                'route' => 'dimensionamento_plano_de_trabalho',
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
                'title' => 'Apontamentos',
                'route' => 'servicos_terceirizados_apontamentos',
            ],
            [
                'title' => 'Requisição de Pessoal',
                'route' => 'servicos_terceirizados_requisicoes_de_pessoal',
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
                'route' => 'cuidadores_apontamentos',
            ],
            [
                'title' => 'Requisição de Pessoal',
                'route' => 'cuidadores_requisicoes_de_pessoal',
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
                'title' => 'Apontamentos',
                'route' => 'educacao_inclusiva_apontamentos',
            ],
            [
                'title' => 'Requisição de Pessoal',
                'route' => 'educacao_inclusiva_requisicoes_de_pessoal',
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
                'title' => 'Pacientes',
                'route' => 'papd_pacientes',
            ],
            [
                'title' => 'Atividades/Deficiências',
                'route' => 'papd_atividades_deficiencias',
            ],
            [
                'title' => 'Relatório de Medição Individual',
                'route' => 'papd_relatorio_de_medicao_individual',
            ],
            [
                'title' => 'Relatório de Medição Equipe',
                'route' => 'papd_relatorio_de_medicao_equipe',
            ],
            [
                'title' => 'Relatório de Medição Consolidado',
                'route' => 'papd_relatorio_de_medicao_consolidado',
            ],
            [
                'title' => 'Requisição de Pessoal',
                'route' => 'papd_requisicoes_de_pessoal',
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
                'title' => 'Apontamentos',
                'route' => 'cdh_apontamentos',
            ],
            [
                'title' => 'Requisição de Pessoal',
                'route' => 'cdh_requisicoes_de_pessoal',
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
                'route' => 'icom_sessoes_de_libras',
            ],
            [
                'title' => 'Gerenciar Produtos',
                'route' => 'icom_produtos',
            ],
            [
                'title' => 'Gerenciar Clientes',
                'route' => 'icom_clientes',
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
                'route' => 'icom_apontamentos',
            ],
            [
                'title' => 'Requisição de Pessoal',
                'route' => 'icom_requisicoes_de_pessoal',
            ],
            [
                'title' => 'Portal ICOM SP',
                'route' => 'icom_recursos_de_apoio_sp',
            ],
            [
                'title' => 'Portal ICOM OP',
                'route' => 'icom_recursos_de_apoio_op',
            ],
            [
                'title' => 'Configuração de Pesos',
                'route' => 'icom_pesos',
            ],
            [
                'title' => 'Parâmetros Comportamentais',
                'route' => 'icom_parametros_comportamentais',
            ],
            [
                'title' => 'Parâmetros de Qualidade',
                'route' => 'icom_parametros_de_qualidade',
            ],
            [
                'title' => 'Parâmetros de Infraestrutura',
                'route' => 'icom_parametros_de_infraestrutura',
            ],
            [
                'title' => 'Parâmetros Quantitativos',
                'route' => 'icom_parametros_quantitativos',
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
                'title' => 'Apontamentos',
                'route' => 'adm_fin_apontamentos',
            ],
            [
                'title' => 'Requisição de Pessoal',
                'route' => 'adm_fin_requisicoes_de_pessoal',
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
                'title' => 'Apontamentos',
                'route' => 'gexec_apontamentos',
            ],
            [
                'title' => 'Requisição de Pessoal',
                'route' => 'gexec_requisicoes_de_pessoal',
            ],
        ],
    ],*/
    [
        'title' => 'Gestão Estratégica',
        'icon' => 'star',
        'id' => 'ES',
        'showChildren' => true,
        'children' => [
            [
                'title' => 'Internal Factor Evaluation (IFE)',
                'id' => 'ES',
                'value' => '101',
                'route' => 'analises_ife',
            ],
            [
                'title' => 'External Factor Evaluation (EFE)',
                'id' => 'ES',
                'value' => '102',
                'route' => 'analises_efe',
            ],
            [
                'title' => 'Critical Factor Evaluation (CFE)',
                'id' => 'ES',
                'value' => '103',
                'route' => 'analises_cfe',
            ],
            [
                'title' => 'Análise SWOT',
                'id' => 'ES',
                'value' => '104',
                'route' => 'analises_swot',
            ],
            [
                'title' => 'Análise Concorrência - Multicritérios',
                'id' => 'ES',
                'value' => '105',
                'route' => 'analises_multicriterios',
            ],
            [
                'title' => 'Mapa de Percepção/Grupos',
                'id' => 'ES',
                'value' => '106',
                'route' => 'analises_percepcao',
            ],
            [
                'title' => 'Matriz ADL - Posição Competitiva',
                'id' => 'ES',
                'value' => '107',
                'route' => 'analises_adl',
            ],
            [
                'title' => 'Matriz Lucratividade X Produtos X Clientes',
                'id' => 'ES',
                'value' => '108',
                'route' => 'analises_lucratividade',
            ],
            [
                'title' => 'Matriz GE - Atratividade X Força Neg.',
                'id' => 'ES',
                'value' => '109',
                'route' => 'analises_ge',
            ],
            [
                'title' => 'Análise da Estrutura das Indústrias',
                'id' => 'ES',
                'value' => '110',
                'route' => 'analises_estrutura_das_industrias',
            ],
            [
                'title' => 'Análise das forças competitivas',
                'id' => 'ES',
                'value' => '111',
                'route' => 'analises_forcas_competitivas',
            ],
            [
                'title' => 'Análise elasticidade de demanda',
                'id' => 'ES',
                'value' => '112',
                'route' => 'analises_elasticidade',
            ],
            [
                'title' => 'Análise do ponto de equilíbrio',
                'id' => 'ES',
                'value' => '113',
                'route' => 'analises_equilibrio',
            ],
            [
                'title' => 'Matriz de tomada de decisão',
                'id' => 'ES',
                'value' => '114',
                'route' => 'analises_tomada_de_decisao',
            ],
            [
                'title' => 'Matriz de Maturidade Digital',
                'id' => 'ES',
                'value' => '115',
                'route' => 'analises_maturidade_digital',
            ],
            [
                'title' => 'Matriz BCG',
                'id' => 'ES',
                'value' => '116',
                'route' => 'analises_bcg',
            ],
            [
                'title' => 'Matriz do Ciclo de Vida do Portifólio',
                'id' => 'ES',
                'value' => '117',
                'route' => 'analises_portifolio',
            ],
            [
                'title' => 'Estrutura das Indústrias',
                'id' => 'ES',
                'value' => '118',
                'route' => 'analises_industrias',
            ],
            [
                'title' => 'Mapa de Grupos',
                'id' => 'ES',
                'value' => '119',
                'route' => 'analises_grupos',
            ],
        ],
    ],
    [
        'title' => 'Gestão da Plataforma',
        'icon' => 'server',
        'id' => 'PL',
        'value' => '22',
        'children' => [
            [
                'title' => 'Gestão de Processos',
                'route' => 'gestao_de_processos',
            ],
            [
                'title' => 'Backup/Restore de Database',
                'route' => 'backups',
            ],
            [
                'title' => 'Logs de Acessos',
                'route' => 'logs_de_acessos',
            ],
            [
                'title' => 'Páginas Visitadas',
                'route' => 'paginas_visitadas',
            ],
            [
                'title' => 'Termos de Uso/Consentimento',
                'route' => 'documentos_termos',
            ],
        ],
    ],
];
