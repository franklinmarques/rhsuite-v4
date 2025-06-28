<?php

return [
    [
        'title' => 'Início',
        'icon' => 'house',
        'route' => '/',
    ],
    [
        'title' => 'Processos de Atividades',
        'icon' => 'calendar',
        'route' => 'processos_de_atividades',
    ],
    [
        'title' => 'Biblioteca',
        'icon' => 'book',
        'route' => 'biblioteca',
    ],
    [
        'title' => 'Empresas',
        'icon' => 'building',
        'route' => 'empresas',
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
        ],
    ],
    [
        'title' => 'Tipos de Documentos',
        'icon' => 'object-group',
        'route' => 'tipos_de_documentos',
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
