<?php

namespace App\Controllers\Atividades\Processos;

use App\Controllers\BaseController;
use App\Entities\Abcbr304ProcessoEntity;
use App\Enums\Atividade\PrioridadeEnum;
use App\Libraries\DataTables;
use App\Models\Abcbr304ProcessoModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index(): string
    {
        return view('atividades/processos/home', [
            'totalFilters' => count($this->getQueryParams()),
            'prioridades' => PrioridadeEnum::dropdown(),
            'isMobile' => $this->request->getUserAgent()->isMobile(),
        ]);
    }

    public function list(): ResponseInterface
    {
        $id = session('id');

        parse_str($this->request->getPost('filtro'), $post);

        $qb = db_connect()->table('atividades AS a')
            ->select('a.id, a.atividade, a.cliente_solicitante, a.observacoes')
            ->select('a.proximos_passos, a.pendencias, a.prioridade')
            ->select(["CASE WHEN a.status = 1 THEN '1'
                                WHEN CURDATE() BETWEEN a.data_lembrete AND a.data_limite THEN '2' 
                                WHEN CURDATE() > a.data_limite THEN '3' 
                                WHEN a.status = 0 THEN '0'                        
                                ELSE a.status END AS status"])
            ->select('b.nome, a.data_cadastro, a.data_limite, a.data_fechamento, a.tipo')
            ->select(["DATE_FORMAT(a.data_cadastro, '%d/%m/%Y') AS data_cadastro_de"])
            ->select(["DATE_FORMAT(a.data_limite, '%d/%m/%Y') AS data_limite_de"])
            ->select(["DATE_FORMAT(a.data_fechamento, '%d/%m/%Y') AS data_fechamento_de"])
            ->select('a.id_atividade_mae, a.id_usuario, d.nome AS nome_mae')
            ->select(['IF(c.id_usuario IS NULL, a.id, a.id_atividade_mae) AS ordem_mae'])
            ->select(['IF(c.id IS NULL, 0, a.id) AS ordem_filha'])
            ->select(["(SELECT CASE WHEN COUNT(f.id_atividade_mae) > 0 
                                    THEN 1 
                                    ELSE 0 END
                        FROM atividades m 
                        LEFT JOIN atividades f ON 
                                  f.id_atividade_mae = m.id 
                        WHERE m.id = a.id AND 
                              f.id_atividade_mae IS NOT NULL) AS possui_filha"])
            ->select(["(SELECT CASE WHEN COUNT(f.id) > 0 
                                    THEN 0 
                                    ELSE 1 END
                        FROM atividades m 
                        LEFT JOIN atividades f ON 
                                  f.id_atividade_mae = m.id 
                        WHERE m.id = a.id AND 
                              f.status = 0) AS filhas_finalizadas"])
            ->select('e.nome AS departamento, f.nome AS area, g.nome AS setor')
            ->select('b.nome AS usuario, d.nome AS usuario_mae')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('atividades c', 'c.id = a.id_atividade_mae', 'left')
            ->join('usuarios d', 'd.id = c.id_usuario', 'left')
            ->join('empresa_departamentos e', 'e.id = b.id_depto', 'left')
            ->join('empresa_areas f', 'f.id = b.id_area AND f.id_departamento = e.id', 'left')
            ->join('empresa_setores g', 'g.id = b.id_setor AND g.id_area = f.id', 'left');

        $departamentos = db_connect()->newQuery()
            ->select('s.departamento')
            ->fromSubquery($qb, 's')
            ->groupBy('s.departamento')
            ->orderBy('s.departamento')
            ->get()->getResultArray();
        $departamentos = array_column($departamentos, 'departamento', 'departamento');

        $areas = [];
        if ($post['departamento'] ?? null) {
            $areas = db_connect()->newQuery()
                ->select('s.area')
                ->fromSubquery($qb, 's')
                ->where('s.departamento', $post['departamento'])
                ->groupBy('s.area')
                ->orderBy('s.area')
                ->get()->getResultArray();
        }
        $areas = array_column($areas, 'area', 'area');

        $setores = [];
        if (($post['departamento'] ?? null) && ($post['area'] ?? null)) {
            $setores = db_connect()->newQuery()
                ->select('s.setor')
                ->fromSubquery($qb, 's')
                ->where('s.departamento', $post['departamento'])
                ->where('s.area', $post['area'])
                ->groupBy('s.setor')
                ->orderBy('s.setor')
                ->get()->getResultArray();
        }
        $setores = array_column($setores, 'setor', 'setor');

        $colaboradores = db_connect()->newQuery()
            ->select('s.usuario')
            ->fromSubquery($qb, 's')
            ->when($post['departamento'] ?? null, function ($q, $departamento) {
                return $q->where('s.departamento', $departamento);
            })
            ->when($post['area'] ?? null, function ($q, $area) {
                return $q->where('s.area', $area);
            })
            ->when($post['setor'] ?? null, function ($q, $setor) {
                return $q->where('s.setor', $setor);
            })
            ->groupBy('s.usuario')
            ->orderBy('s.usuario')
            ->get()->getResultArray();
        $colaboradores = array_column($colaboradores, 'usuario', 'usuario');

        $clientesSolicitantes = db_connect()->newQuery()
            ->select('s.cliente_solicitante')
            ->fromSubquery($qb, 's')
            ->when($post['departamento'] ?? null, function ($q, $departamento) {
                return $q->where('s.departamento', $departamento);
            })
            ->when($post['area'] ?? null, function ($q, $area) {
                return $q->where('s.area', $area);
            })
            ->when($post['setor'] ?? null, function ($q, $setor) {
                return $q->where('s.setor', $setor);
            })
            ->groupBy('s.cliente_solicitante')
            ->orderBy('s.cliente_solicitante')
            ->get()->getResultArray();
        $clientesSolicitantes = array_column($clientesSolicitantes, 'cliente_solicitante', 'cliente_solicitante');

        $prioridades = db_connect()->newQuery()
            ->select('s.prioridade')
            ->fromSubquery($qb, 's')
            ->groupBy('s.prioridade')
            ->orderBy('s.prioridade')
            ->get()->getResultArray();

        $prioridades = array_column($prioridades, 'prioridades', 'prioridades');

        $status = db_connect()->newQuery()
            ->select('s.status')
            ->fromSubquery($qb, 's')
            ->groupBy('s.status')
            ->orderBy('s.status')
            ->get()->getResultArray();
        $status = array_column($status, 'status', 'status');

        $sql = $qb
            ->when($post['departamento'] ?? null, static function ($qb, $departamento) {
                $qb->where('e.nome', $departamento);
            })
            ->when($post['area'] ?? null, static function ($qb, $area) {
                $qb->where('f.nome', $area);
            })
            ->when($post['setor'] ?? null, static function ($qb, $setor) {
                $qb->where('g.nome', $setor);
            })
            ->when($post['prioridade'] ?? null, static function ($qb, $prioridade) {
                $qb->groupStart()
                    ->where('a.prioridade', $prioridade)
                    ->orWhere('c.prioridade', $prioridade)
                    ->groupEnd();
            })
            ->when($post['cliente_solicitante'] ?? null, static function ($qb, $clienteSolicitante) {
                $qb->where('a.cliente_solicitante', $clienteSolicitante);
            })
            ->when($post['status'] ?? null, static function ($qb, $status) {
                switch ($status) {
                    case 0:
                    case 1:
                        $qb->groupStart()
                            ->where('a.status', $status)
                            ->orWhere('c.status', $status)
                            ->groupEnd();
                        break;
                    case 2:
                        $qb->groupStart()
                            ->whereBetween('CURDATE()', 'a.data_lembrete', 'a.data_limite')
                            ->orWhereBetween('CURDATE()', 'c.data_lembrete', 'c.data_limite')
                            ->groupEnd();
                        break;
                    case 3:
                        $qb->groupStart()
                            ->where('CURDATE() >', 'a.data_limite')
                            ->orWhere('CURDATE() >', 'c.data_limite')
                            ->groupEnd();
                        break;
                }
            })
            ->when($post['colaborador'] ?? null, static function ($qb, $colaborador) {
                if ($colaborador == session('nome')) {
                    $qb->where('b.nome', session('nome'));
                } else {
                    $qb->where('d.nome', $colaborador);
                }
            }, static function ($q) {
                $q->groupStart()
                    ->where('b.nome', session('nome'))
                    ->orWhere('d.nome', session('nome'))
                    ->groupEnd();
            })
            ->getCompiledSelect();

        $output = (new DataTables)->query($sql);
        $data = [];
        $niveisAcesso = [
            NIVEL_ACESSO_PRESIDENTE,
            NIVEL_ACESSO_DIRETOR,
            NIVEL_ACESSO_GERENTE,
        ];

        $nivelAcessoPermitido = (in_array(session('nivel'), $niveisAcesso) or session('tipo') == 'empresa');
        $isMobile = $this->request->getUserAgent()->isMobile();

        foreach ($output->data as $row) {
            $acao = '';
            $desabilitarBotoes = !$nivelAcessoPermitido && $row->status === '1';

            if (!$isMobile) {
                if ($row->id_atividade_mae) {
                    $acao .= '<button class="btn btn-sm btn-primary" title="Editar" onclick="editAtividadeFilha(\'' . $row->id . '\')"><i class="fa fa-pencil"></i></button> ';
                } elseif ($desabilitarBotoes) {
                    $acao .= '<button class="btn btn-sm btn-primary disabled"><i class="fa fa-pencil"></i></button> ';
                } else {
                    $acao .= '<button class="btn btn-sm btn-primary" title="Editar" onclick="editAtividadeMae(\'' . $row->id . '\')"><i class="fa fa-pencil"></i></button> ';
                }
                if ($row->id_atividade_mae or $desabilitarBotoes) {
                    $acao .= ' <button class="btn btn-sm btn-primary disabled"><i class="fa fa-plus"></i></button>';
                } else {
                    $acao .= ' <button class="btn btn-sm btn-primary" title="Cadastrar atividade(s) filha(s)" onclick="addAtividadeFilha(\'' . $row->id . '\')"><i class="fa fa-plus"></i></button>';
                }
                if ($desabilitarBotoes) {
                    $acao .= ' <button class="btn btn-sm btn-danger disabled" title="Excluir"><i class="fa fa-trash"></i></button>';
                } else {
                    $acao .= ' <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteAtividade(\'' . $row->id . '\')"><i class="fa fa-trash"></i></button>';
                }
            }
            if ($desabilitarBotoes) {
                $acao .= ' <button class="btn btn-sm btn-success disabled"><i class="fa fa-check"></i></button>';
            } else {
                $acao .= ' <button class="btn btn-sm btn-success" title="Finalizar" onclick="finalizaAtividade(\'' . $row->id . '\')"><i class="fa fa-check"></i></button>';
            }

            $idMae = $row->id_atividade_mae ? '' : $row->id;
            $idFilha = $row->id_atividade_mae ? '<strong>(' . $row->id_atividade_mae . ' - ' . $row->nome_mae . ')</strong><br>' . $row->id . ' - ' : '';

            $data[] = [
                $idMae,
                $idFilha . $row->atividade, // . (strlen($row->observacoes) ? '<p style="margin: 8px 0 0 15px;">Obs.: ' . $row->observacoes . '</p>' : ''),
                $row->cliente_solicitante,
                $row->observacoes,
                $row->proximos_passos,
                $row->pendencias,
                $row->prioridade,
                $row->status,
                $row->nome,
                $row->data_cadastro_de,
                $row->data_limite_de,
                $row->data_fechamento_de,
                $acao,
                $row->id_atividade_mae,
                $row->id_usuario,
                $row->possui_filha,
            ];
        }

        $output->data = $data;

        $output->dropdown = [
            'departamento' => form_dropdown('', ['' => 'Todos'] + $departamentos, $post['departamento'] ?? ''),
            'area' => form_dropdown('', ['' => 'Todas'] + $areas, $post['area'] ?? ''),
            'setor' => form_dropdown('', ['' => 'Todos'] + $setores, $post['setor'] ?? ''),
            'colaborador' => form_dropdown('', ['' => 'Todos'] + $colaboradores, $post['colaborador'] ?? ''),
            'cliente_solicitante' => form_dropdown('', ['' => 'Todos'] + $clientesSolicitantes, $post['cliente_solicitante'] ?? ''),
            'prioridade' => form_dropdown('', ['' => 'Todas'] + $prioridades, $post['prioridade'] ?? ''),
            'status' => form_dropdown('', ['' => 'Todos'] + $status, $post['status'] ?? ''),
        ];

        return $this->response->setJSON($output);
    }

    public function edit($id): ResponseInterface
    {
        if ($data = (new Abcbr304ProcessoModel)->find($id)) {
            return $this->response->setJSON($data);
        }
        throw new PageNotFoundException('Processo não encontrado.');
    }

    public function create(): ResponseInterface
    {
        return $this->baseCreate(new Abcbr304ProcessoModel, new Abcbr304ProcessoEntity);
    }

    public function update($id): ResponseInterface
    {
        return $this->baseUpdate(new Abcbr304ProcessoModel, $id, 'Processo não encontrado.');
    }

    public function delete($id): ResponseInterface
    {
        return $this->baseDelete(new Abcbr304ProcessoModel, $id);
    }
}
