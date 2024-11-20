<?php

namespace App\Controllers\Atividades;

use App\Cells\ActionCell;
use App\Controllers\BaseController;
use App\Entities\AtividadeSchedulerEntity;
use App\Libraries\DataTables;
use App\Models\AtividadeSchedulerModel;
use CodeIgniter\HTTP\ResponseInterface;
use Mpdf\Mpdf;
use Mpdf\MpdfException;

class Scheduler extends BaseController
{
    public function index(): string
    {
        $data = $this->getQueryParams();
        return view('atividades/scheduler/home', [
            'dias' => explode(',', $data['dias'] ?? ''),
            'meses' => explode(',', $data['meses'] ?? ''),
        ]);
    }

    private function getData(?array $dias, ?array $meses): string
    {
        return db_connect()
            ->table('atividades_scheduler')
            ->select(['dia, LPAD(semana, 2, 0) AS semana'])
            ->select('mes, atividade, objetivos, data_limite')
            ->select('envolvidos, observacoes, processo_roteiro')
            ->select('documento_1, documento_2, documento_3, id')
            ->where('id_empresa', session('id_empresa'))
            ->groupStart()
            ->whereIn('dia', $dias ?? [0])
            ->orWhereIn('mes', $meses ?? [0])
            ->groupEnd()
            ->when(session('tipo') === 'empresa', static function ($query) {
                $query->where('id_usuario', session('id'));
            })
            ->getCompiledSelect();
    }

    public function list(): ResponseInterface
    {
        $sql = $this->getData($this->request->getPost('dias'), $this->request->getPost('meses'));
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->id,
                $row->dia,
                $row->mes,
                $row->atividade,
                $row->objetivos,
                $row->data_limite,
                $row->envolvidos,
                $row->observacoes,
                ActionCell::edit(
                    onclick: "editAtividade('" . url_to('scheduler_de_atividades.edit', $row->id) . "')",
                    title: 'Editar atividade'
                ) .
                ActionCell::delete(
                    onclick: "deleteAtividade('" . url_to('scheduler_de_atividades.delete', $row->id) . "', '$row->id')",
                    title: 'Excluir atividade'
                ) .
                ActionCell::call(
                    onclick: "visualizarDocumentos('" . url_to('scheduler_de_atividades.show_documents', $row->id) . "')",
                    title: 'Ver documentos',
                    text: 'Documentos',
                    disabled: !($row->documento_1 or $row->documento_2 or $row->documento_3)
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function edit(int $id): ResponseInterface
    {
        return $this->baseEdit(new AtividadeSchedulerModel, $id, 'Atividade não encontrada.');
    }

    public function create(): ResponseInterface
    {
        return $this->baseCreate(new AtividadeSchedulerModel, new AtividadeSchedulerEntity, 'Atividade criada com sucesso!');
    }

    public function update(int $id): ResponseInterface
    {
        return $this->baseUpdate(new AtividadeSchedulerModel, $id, 'Atividade atualizada com sucesso!', 'Atividade não encontrada.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->baseDelete(new AtividadeSchedulerModel, $id, 'Atividade excluída com sucesso!');
    }

    public function showDocuments(int $id)
    {
        if (!$row = (new AtividadeSchedulerModel)->find($id)) {
            return $this->response->setStatusCode(400)->setJSON(['message' => 'Atividade não encontrada.']);
        }
        $gView = 'https://docs.google.com/gview?embedded=true&url=';
        $data = [
            'iframe_documento_1' => $gView . convert_accented_characters(
                    $row->documento_1 ? base_url($row->documento_1->getClientPath()) : 'undefined'),
            'iframe_documento_2' => $gView . convert_accented_characters(
                    $row->documento_2 ? base_url($row->documento_2->getClientPath()) : 'undefined'),
            'iframe_documento_3' => $gView . convert_accented_characters(
                    $row->documento_3 ? base_url($row->documento_3->getClientPath()) : 'undefined'),
        ];
        return $this->response->setJSON($data);
    }

    /**
     * @throws MpdfException
     */
    public function print(): ?string
    {
        $sql = $this->getData($this->request->getGet('dias'), $this->request->getGet('meses'));
        $data = db_connect()->query($sql)->getResult();
        $stylesheet = '#scheduler thead th { font-size: 12px; padding: 4px 0px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#scheduler thead tr, #frequencia tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#scheduler tbody tr td { font-size: 12px; padding: 4px; 0px; } ';
        $stylesheet .= '#scheduler tbody tr.dados_paciente td { padding: 0px; 0px; } ';
        $stylesheet .= '#table thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5;} ';
        $stylesheet .= '#table tbody td { font-size: 12px; padding: 4px; vertical-align: top; } ';
        $stylesheet .= '#table tbody td:eq(0), #table tbody tr.active td { background-color: #f5f5f5; } ';
        $mpdf = new Mpdf;
        $mpdf->AddPage('L');
        $mpdf->WriteHTML($stylesheet, 1);
        $mpdf->WriteHTML(view('scheduler_de_atividades_pdf', $data));
        return $mpdf->Output('Scheduler de Atividades - ' . session('nome') . '.pdf', 'D');
    }
}
