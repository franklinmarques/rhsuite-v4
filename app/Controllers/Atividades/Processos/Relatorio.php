<?php

namespace App\Controllers\Atividades\Processos;

use App\Controllers\BaseController;
use App\Enums\Atividade\StatusEnum;
use App\Libraries\DataTables;
use CodeIgniter\Database\RawSql;
use CodeIgniter\HTTP\ResponseInterface;
use Mpdf\Mpdf;
use Mpdf\MpdfException;

class Relatorio extends BaseController
{
    public function index(): string
    {
        $id = session('id');
        $get = $this->request->getGet();
        $observacoes = $get['observacoes'] ?? '';

        $data['rows'] = db_connect()
            ->table('atividades a')
            ->select("CASE WHEN a.id_atividade_mae IS NULL 
                                THEN a.id END AS id")
            ->select("CASE WHEN a.id_atividade_mae IS NOT NULL 
                                 THEN CONCAT(a.id, ' - ', b.nome)
                                 ELSE b.nome END AS nome")
            ->select(["CONCAT_WS('/', b.depto, b.area, b.setor) AS estrutura"])
            ->select("CASE a.prioridade 
                                WHEN 2 THEN 'AL'
                                WHEN 1 THEN 'MD'
                                ELSE 'BX' END AS prioridade")
            ->select("CASE WHEN a.status = 1 THEN 'F' 
                                WHEN CURDATE() BETWEEN a.data_lembrete AND a.data_limite THEN 'DL' 
                                WHEN CURDATE() > a.data_limite THEN 'L' 
                                ELSE 'NF' END AS status")
            ->select('a.tipo, a.atividade, a.id_atividade_mae')
            ->when(strlen($observacoes) > 0, static function ($query) {
                $query->select('a.observacoes');
            }, static function ($query) {
                $query->select(new RawSql('NULL AS observacoes'));
            })
            ->select(["DATE_FORMAT(a.data_cadastro, '%d/%m/%Y') AS data_cadastro"])
            ->select(["DATE_FORMAT(a.data_limite, '%d/%m/%Y') AS data_limite"])
            ->select(["DATE_FORMAT(a.data_fechamento, '%d/%m/%Y') AS data_fechamento"])
            ->select(["IFNULL(c.id_usuario, a.id, a.id_atividade_mae) AS ordem_mae"])
            ->select(["IFNULL(c.id, 0, a.id) AS ordem_filha"])
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('atividades c', 'c.id = a.id_atividade_mae', 'left')
            ->when($get['prioridade'], static function ($query, $prioridade) {
                $query->groupStart()
                    ->where('a.prioridade', $prioridade)
                    ->orWhere('c.prioridade', $prioridade)
                    ->groupEnd();
            })
            ->when($get['status'] ?? null, static function ($query, $status) {
                if ($status == StatusEnum::FINALIZADO->value) {
                    $query->groupStart()
                        ->where('a.status', $status)
                        ->orWhere('c.status', $status)
                        ->groupEnd();
                } elseif ($status == StatusEnum::PROXIMO_A_DATA_LIMITE->value) {
                    $query->groupStart()
                        ->where('CURDATE() BETWEEN a.data_lembrete AND a.data_limite')
                        ->orWhere('CURDATE() BETWEEN c.data_lembrete AND c.data_limite')
                        ->groupEnd();
                } elseif ($status == StatusEnum::LIMITE_EXPIRADO->value) {
                    $query->groupStart()
                        ->where('CURDATE() > a.data_limite')
                        ->orWhere('CURDATE() > c.data_limite')
                        ->groupEnd();
                }
            })
            ->when($get['data_inicio'], static function ($query, $dataInicio) {
                $dataInicio = date('Y-m-d', strtotime('-1 days', strtotime(str_replace('/', '-', $dataInicio))));
                $query->groupStart()
                    ->where('a.data_cadastro >', $dataInicio)
                    ->orWhere('c.data_cadastro >', $dataInicio)
                    ->groupEnd();
            })
            ->when($get['data_termino'], static function ($query, $dataTermino) {
                $dataTermino = date('Y-m-d', strtotime('+1 days', strtotime(str_replace('/', '-', $dataTermino))));
                $query->groupStart()
                    ->where('a.data_limite <', $dataTermino)
                    ->orWhere('c.data_limite <', $dataTermino)
                    ->groupEnd();
            })
            ->when($get['usuario'], static function ($query, $usuario) use ($id) {
                if ($usuario == $id) {
                    $query->where('a.id_usuario', $id);
                } else {
                    $query->where('c.id_usuario', $usuario);
                }
            }, static function ($query) use ($id) {
                $query->groupStart()
                    ->where('a.id_usuario', $id)
                    ->orWhere('c.id_usuario', $id)
                    ->groupEnd();
            })
            ->get()->getResult();

        $data['empresa'] = db_connect()
            ->table('usuarios')
            ->select('foto, foto_descricao')
            ->where('id', session('id_empresa'))
            ->get()->getRow();

        $data['usuario'] = db_connect()
            ->table('usuarios')
            ->select("nome, CONCAT_WS('/', depto, area, setor) AS estrutura", false)
            ->where('id', session('id'))
            ->get()->getRow();

        if (empty($data['usuario']->estrutura)) {
            $data['usuario']->estrutura = 'Todos';
        }

//        $data['is_pdf'] = $isPdf === true;

        if ($data['is_pdf']) {
            return view('atividades_pdf', $data);
        }

        $subquery = db_connect()
            ->table('atividades a')
            ->select('a.prioridade, 
                       a.status, 
                       a.id_usuario, 
                       a.data_cadastro, 
                       a.data_lembrete, 
                       a.data_limite, 
                       1 AS nivel')
            ->where('a.id_usuario', session('id_empresa'))
            ->union(
                db_connect()
                    ->table('atividades b')
                    ->select('b.prioridade, 
                       b.status, 
                       b.id_usuario, 
                       b.data_cadastro, 
                       b.data_lembrete,
                       b.data_limite,
                       2 AS nivel')
                    ->join('atividades c', 'c.id = b.id_atividade_mae')
                    ->where('c.id_usuario', session('id_empresa'))
            );

        $prioridades = db_connect()->newQuery()
            ->select('DISTINCT(s.prioridade) AS id')
            ->select("CASE s.prioridade 
                               WHEN 0 THEN 'Baixa'
                               WHEN 1 THEN 'Média'
                               WHEN 2 THEN 'Alta' END AS nome")
            ->fromSubquery($subquery, 's')
            ->orderBy('s.prioridade', 'desc')
            ->get()->getResultArray();

        $data['prioridades'] = ['' => 'Todas'] + array_column($prioridades, 'nome', 'id');

        $status = db_connect()->newQuery()
            ->select("DISTINCT(CASE WHEN s.status = 1 THEN '1' 
                                WHEN CURDATE() BETWEEN s.data_lembrete AND s.data_limite THEN '2' 
                                WHEN CURDATE() > s.data_limite THEN '3' 
                                ELSE s.status END) AS id")
            ->select("CASE WHEN s.status = 1 THEN 'Finalizados' 
                               WHEN CURDATE() BETWEEN s.data_lembrete AND s.data_limite THEN 'Próximos à data limite' 
                               WHEN CURDATE() > s.data_limite THEN 'Limite expirado' 
                               ELSE 'Não-finalizados' END AS nome")
            ->fromSubquery($subquery, 's')
            ->orderBy('s.status', 'asc')
            ->get()->getResultArray();

        $data['status'] = ['' => 'Todos'] + array_column($status, 'nome', 'id');

        $usuarios = db_connect()->newQuery()
            ->select('DISTINCT(s.id_usuario) AS id')
            ->select("CONCAT(IF(s.nivel = 1, '', '&squarf; '), u.nome) AS nome")
            ->fromSubquery($subquery, 's')
            ->join('usuarios u', 'u.id = s.id_usuario')
            ->get()->getResultArray();

        $data['usuarios'] = ['' => 'Todos'] + array_column($usuarios, 'nome', 'id');

        return view('processos/relatorio', $data);
    }

    public function gerarRelatorio(): ResponseInterface
    {
        $id = session('id');
        $get = $this->request->getPost();

        $sql = db_connect()
            ->table('atividades a')
            ->select('a.id, b.nome, a.atividade, a.id_atividade_mae')
            ->select("(CASE a.prioridade WHEN 2 THEN 'AL'WHEN 1 THEN 'MD' ELSE 'BX' END) AS prioridade", false)
            ->select("(CASE WHEN a.status = 1 THEN 'F' 
                                WHEN CURDATE() BETWEEN a.data_lembrete AND a.data_limite THEN 'DL' 
                                WHEN CURDATE() > a.data_limite THEN 'L' 
                                ELSE 'NF' END) AS status", false)
            ->select(["DATE_FORMAT(a.data_cadastro, '%d/%m/%Y') AS data_cadastro"], false)
            ->select(["DATE_FORMAT(a.data_limite, '%d/%m/%Y') AS data_limite"], false)
            ->select(["DATE_FORMAT(a.data_fechamento, '%d/%m/%Y') AS data_fechamento"], false)
            ->when($get['observacoes'], static function ($qb) {
                $qb->select('a.observacoes');
            }, static function ($qb) {
                $qb->select(new RawSql('NULL AS observacoes'));
            })
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->join('atividades c', 'c.id = a.id_atividade_mae', 'left')
            ->when($get['prioridade'], static function ($qb, $prioridade) {
                $qb->groupStart()
                    ->where('a.prioridade', $prioridade)
                    ->orWhere('c.prioridade', $prioridade)
                    ->groupEnd();
            })
            ->when($get['status'], static function ($qb, $status) {
                if ($status == StatusEnum::FINALIZADO->value) {
                    $qb->groupStart()
                        ->where('a.status', $status)
                        ->orWhere('c.status', $status)
                        ->groupEnd();
                } elseif ($status == StatusEnum::PROXIMO_A_DATA_LIMITE->value) {
                    $qb->groupStart()
                        ->where('CURDATE() BETWEEN a.data_lembrete AND a.data_limite')
                        ->orWhere('CURDATE() BETWEEN c.data_lembrete AND c.data_limite')
                        ->groupEnd();
                } elseif ($status == StatusEnum::LIMITE_EXPIRADO->value) {
                    $qb->groupStart()
                        ->where('CURDATE() > a.data_limite')
                        ->orWhere('CURDATE() > c.data_limite')
                        ->groupEnd();
                }
            })
            ->when($get['data_inicio'], static function ($qb, $dataInicio) {
                $dataInicio = date('Y-m-d', strtotime('-1 days', strtotime(str_replace('/', '-', $dataInicio))));
                $qb->groupStart()
                    ->where('a.data_cadastro >', $dataInicio)
                    ->orWhere('c.data_cadastro >', $dataInicio)
                    ->groupEnd();
            })
            ->when($get['data_termino'], static function ($qb, $dataTermino) {
                $dataTermino = date('Y-m-d', strtotime('+1 days', strtotime(str_replace('/', '-', $dataTermino))));
                $qb->groupStart()
                    ->where('a.data_limite <', $dataTermino)
                    ->orWhere('c.data_limite <', $dataTermino)
                    ->groupEnd();
            })
            ->when($get['usuario'], static function ($qb, $usuario) use ($id) {
                if ($usuario == $id) {
                    $qb->where('a.id_usuario', $id);
                } else {
                    $qb->where('c.id_usuario', $usuario);
                }
            }, static function ($qb) use ($id) {
                $qb->groupStart()
                    ->where('a.id_usuario', $id)
                    ->orWhere('c.id_usuario', $id)
                    ->groupEnd();
            })
            ->getCompiledSelect();

        $output = (new DataTables)->query($sql);
        $data = [];

        foreach ($output->data as $row) {
            $idMae = $row->id_atividade_mae ? '' : $row->id;
            $idFilha = $row->id_atividade_mae ? '<strong>(' . $row->id_atividade_mae . ')</strong> ' . $row->id . ' - ' : '';
            $data[] = [
                $idMae,
                $idFilha . $row->nome,
                $row->prioridade,
                $row->status,
                $row->atividade . (strlen($row->observacoes) ? '<p style="margin: 8px 0 0 15px;">Obs.: ' . $row->observacoes . '</p>' : ''),
                $row->data_cadastro,
                $row->data_limite,
                $row->data_fechamento,
                $row->id_atividade_mae,
            ];
        }

        $output->data = $data;
        return $this->response->setJSON($output);
    }

    /**
     * @throws MpdfException
     */
    public function print(): ?string
    {
        $stylesheet = '#atividades thead th { font-size: 12px; padding: 4px 0px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#atividades thead tr, #frequencia tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#atividades tbody tr td { font-size: 12px; padding: 4px; 0px; } ';
        $stylesheet .= '#atividades tbody tr.dados_paciente td { padding: 0px; 0px; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 12px; padding: 4px; vertical-align: top; } ';
        $stylesheet .= '#table tbody td:eq(0), #table tbody tr.active td { background-color: #f5f5f5; } ';

        $mpdf = new Mpdf;
        $mpdf->AddPage('L');
        $mpdf->WriteHTML($stylesheet, 1);
        $mpdf->WriteHTML($this->index());

        return $mpdf->Output('Relatório de Pendências.pdf', 'D');
    }
}