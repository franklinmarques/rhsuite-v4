<?php

namespace App\Controllers\JobDescriptor;

use App\Controllers\BaseController;

class Relatorio extends BaseController
{
    public function index(int $id): string
    {
        return view('job_descriptor/relatorio');
    }

    public function gerarRelatorio(int $id, bool $pdf = false): string
    {
        $data = ['is_pdf' => $pdf];

        $data['empresa'] = db_connect()
            ->table('usuarios')
            ->select('foto, foto_descricao')
            ->getWhere(['id' => session('id_empresa')])
            ->getRow();

        $data['jobDescriptor'] = db_connect()
            ->table('job_descriptor a')
            ->select('a.*, c.nome AS cargo, d.nome AS funcao', false)
            ->select(["IFNULL(CONCAT(c.familia_cbo, '-', d.ocupacao_cbo), '--') AS cbo"], false)
            ->join('empresa_cargos c', 'c.id = a.id_cargo')
            ->join('empresa_funcoes d', 'd.id = a.id_funcao')
            ->getWhere(['a.id' => $id])
            ->getRow();

        $respondentes = db_connect()
            ->table('job_descriptor_respondentes a')
            ->select('a.*, b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->where('a.id_descritor', $id)
            ->orderBy('b.nome', 'asc')
            ->get()->getResult();

        $data['usuarios'] = ['Agrupados' => ['' => 'Consolidado (sem edição)', 'consolidado' => 'Consolidado (com edição)']];

        foreach ($respondentes as $respondente) {
            $data['usuarios']['Individuais'][$respondente->id] = $respondente->nome;
        }

        $data['estruturas'] = [
            'sumario' => 'Descrição sumária',
            'formacao_experiencia' => 'Formação e experiência',
            'condicoes_gerais_exercicio' => 'Condições gerais de exercício',
            'codigo_internacional_ciuo88' => 'Código Internacional CIUO88',
            'notas' => 'Notas',
            'recursos_trabalho' => 'Recursos de trabalho',
            'atividades' => 'Atribuições e atividades',
            'responsabilidades' => 'Responsabilidades',
            'conhecimentos_habilidades' => 'Conhecimentos e habilidades',
            'habilidades_basicas' => 'Conhecimentos e habilidades - Básicas',
            'habilidades_intermediarias' => 'Conhecimentos e habilidades - Intermediárias',
            'habilidades_avancadas' => 'Conhecimentos e habilidades - Avançadas',
            'ambiente_trabalho' => 'Especificações gerais - Ambiente de trabalho',
            'condicoes_trabalho' => 'Especificações gerais - Condições de trabalho',
            'esforcos_fisicos' => 'Especificações gerais - Esforços físicos',
            'grau_autonomia' => 'Especificações gerais - Grau de autonomia',
            'grau_complexidade' => 'Especificações gerais - Grau de complexidade',
            'grau_iniciativa' => 'Especificações gerais - Grau de iniciativa',
            'competencias_tecnicas' => 'Competências Técnicas',
            'competencias_comportamentais' => 'Competências Comportamentais',
            'tempo_experiencia' => 'Tempo de experiência no cargo/função',
            'formacao_minima' => 'Formação/escolaridade mínima',
            'formacao_plena' => 'Formação/escolaridade para exercício pleno',
            'esforcos_mentais' => 'Esforços mentais',
            'grau_pressao' => 'Grau de pressão/estresse',
            'campo_livre1' => $data['jobDescriptor']->campo_livre1,
            'campo_livre2' => $data['jobDescriptor']->campo_livre2,
            'campo_livre3' => $data['jobDescriptor']->campo_livre3,
            'campo_livre4' => $data['jobDescriptor']->campo_livre4,
            'campo_livre5' => $data['jobDescriptor']->campo_livre5,
        ];

        $estruturas = array_intersect_key(array_filter((array)$data['jobDescriptor'], function ($v, $k) {
            $matches = str_contains($k, 'campo_livre');
            return ($matches and strlen($v) > 0 or !$matches and $v === '1');
        }, ARRAY_FILTER_USE_BOTH), $data['estruturas']);

        $data['estruturas'] = array_intersect_key($data['estruturas'], $estruturas);
        $data['consolidado'] = [];

        $consolidados = db_connect()
            ->table('job_descriptor_consolidados')
            ->getWhere(['id_descritor' => $id])
            ->getRowArray();

        $data['id_consolidado'] = $consolidados['id_descritor'] ?? null;

        foreach (array_keys($estruturas) as $estrutura) {
            $data['consolidado'][$estrutura] = $consolidados[$estrutura] ?? null;
            foreach ($respondentes as $respondente) {
                $data['respondentes'][$estrutura][$respondente->id] = $respondente->$estrutura;
            }
        }

        if ($pdf) {
            return view('job_descriptor/pdf', $data);
        }
        return view('job_descriptor/relatorio', $data);
    }
}