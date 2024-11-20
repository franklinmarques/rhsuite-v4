<?php

namespace App\Controllers\RequisicoesDePessoal;

use App\Controllers\BaseController;
use Mpdf\Mpdf;
use Mpdf\MpdfException;

class Relatorio extends BaseController
{
    public function index(int $id): string
    {
        return view('requisicoes_de_pessoal/relatorio', []);
    }

    /**
     * @throws MpdfException
     */
    public function print(int $id): string
    {
        $stylesheet = 'table.requisicao thead th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; }';
        $stylesheet .= 'table.requisicao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= 'table.requisicao tbody tr th { font-size: 12px; padding: 2px; } ';
        $stylesheet .= 'table.requisicao tbody td { font-size: 12px; padding: 1px; border-top: 1px solid #ddd; }';
        $stylesheet .= 'table.requisicao tbody td strong { font-weight: bold; } ';

        $stylesheet .= 'table.dados thead th { font-size: 12px; padding: 5px; border-bottom: 2px solid #ddd; }';
        $stylesheet .= 'table.dados thead tr.active td { background-color: #e5e5e5; }';
        $stylesheet .= 'table.dados tbody td { font-size: 12px; padding: 5px; border-top: 1px solid #ddd; }';

        $mpdf = new Mpdf([]);
        $mpdf->WriteHTML($stylesheet, 1);
        $mpdf->WriteHTML($this->gerarRelatorio($id, true));

        if ($id) {
            return $mpdf->Output('arquivos/temp/Requisição - ' . $id . '.pdf', 'F');
        }
        return $mpdf->Output('Requisição - ' . $this->uri->rsegment(3) . '.pdf', 'D');
    }

    private function gerarRelatorio(int $id, ?bool $pdf = false): string
    {
        $data['foto'] = session('foto');
        $data['foto_descricao'] = session('foto_descricao');
        $row = db_connect()
            ->table('requisicoes_pessoal AS a')
            ->select('a.id, a.numero, a.numero_contato')
            ->select(["DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura"])
            ->select(["DATE_FORMAT(a.data_fechamento, '%d/%m/%Y') AS data_fechamento"])
            ->select(["DATE_FORMAT(a.data_suspensao, '%d/%m/%Y') AS data_suspensao"])
            ->select(["DATE_FORMAT(a.data_cancelamento, '%d/%m/%Y') AS data_cancelamento"])
            ->select(["DATE_FORMAT(a.data_processo_seletivo, '%d/%m/%Y') AS data_processo_seletivo"])
            ->select(["IF(a.tipo_vaga = 'I', b.nome, b2.nome) AS requisitante"])
            ->select("CASE a.requisicao_confidencial
                                WHEN 0 THEN 'Não confidencial'
                                WHEN 1 THEN 'Confidencial'
                                ELSE 'Indefinida' END AS requisicao_confidencial")
            ->select("CASE a.tipo_vaga
                                WHEN 'I' THEN 'Interno'
                                WHEN 'E' THEN 'Externo'
                                ELSE 'Indefinida' END AS tipo_vaga")
            ->select(["CONCAT_WS('/', c.nome, d.nome, e.nome) AS estrutura"])
            ->select("CASE a.regime_contratacao 
                                WHEN 1 THEN 'CLT'
                                WHEN 2 THEN 'MEI'
                                WHEN 3 THEN 'PJ'
                                WHEN 4 THEN 'Autônomo'
                                WHEN 5 THEN 'ME'
                                WHEN 6 THEN 'LTDA'
                                WHEN 7 THEN 'MEI - Esporádico'
                                WHEN 8 THEN 'Temporário'
                                WHEN 9 THEN 'Cliente'
                                WHEN 10 THEN 'Estágio'
                                END AS regime_contratacao")
            ->select('a.centro_custo, f.nome AS cargo, g.nome AS funcao')
            ->select('a.cargo_funcao_alternativo, a.numero_vagas, a.vagas_deficiente')
            ->select("CASE a.justificativa_contratacao 
                                WHEN 'A' THEN 'Aumento de quadro'
                                WHEN 'S' THEN 'Substituição'
                                WHEN 'T' THEN 'Transferência'
                                END AS justificativa_contratacao")
            ->select('a.colaborador_substituto, a.possui_indicacao')
            ->select('a.colaboradores_indicados, a.indicador_responsavel')
            ->select(["CASE WHEN a.vale_alimentacao > 0 THEN 'Vale alimentacao' END AS vale_alimentacao"])
            ->select(["CASE WHEN a.vale_transporte > 0 THEN 'Vale transporte' END AS vale_transporte"])
            ->select(["CASE WHEN a.vale_refeicao > 0 THEN 'Vale refeição' END AS vale_refeicao"])
            ->select(["CASE WHEN a.assistencia_medica > 0 THEN 'Assistência médica' END AS assistencia_medica"])
            ->select(["CASE WHEN a.plano_odontologico > 0 THEN 'Plano odontológico' END AS plano_odontologico"])
            ->select(["CASE WHEN a.cesta_basica > 0 THEN 'Cesta básica' END AS cesta_basica"])
            ->select(["CASE WHEN a.participacao_resultados > 0 THEN 'Ajuda de custo' END AS participacao_resultados"])
            ->select('NULL AS beneficios', false)
            ->select(["CONCAT('R$ ', FORMAT(a.remuneracao_mensal, 2, 'de_DE')) AS remuneracao_mensal"])
            ->select(["DATE_FORMAT(a.previsao_inicio, '%d/%m/%Y') AS previsao_inicio"])
            ->select('a.horario_trabalho, a.local_trabalho, a.municipio')
            ->select(["CASE WHEN a.exame_clinico > 0 THEN 'Exame clínico' END AS exame_clinico"])
            ->select(["CASE WHEN a.audiometria > 0 THEN 'Audiometria' END AS audiometria"])
            ->select(["CASE WHEN a.laudo_cotas > 0 THEN 'Laudo_cotas' END AS laudo_cotas"])
            ->select('NULL AS exames_necessarios', false)
            ->select('a.perfil_geral, a.competencias_tecnicas, a.competencias_comportamentais')
            ->select('a.atividades_associadas, a.observacoes, a.id_depto, a.nome_pai, a.nome_mae')
            ->select(["DATE_FORMAT(a.data_nascimento, '%d/%m/%Y') AS data_nascimento"])
            ->select(["DATE_FORMAT(a.rg_data_emissao, '%d/%m/%Y') AS rg_data_emissao"])
            ->select('a.rg_orgao_emissor, a.cpf, a.pis, a.departamento_informacoes')
            ->select('NULL AS candidatos_aprovados', false)
            ->join('empresa_cargos f', 'f.id = a.id_cargo', 'left')
            ->join('empresa_funcoes g', 'g.id = a.id_funcao', 'left')
            ->join('empresa_departamentos c', 'c.id = a.id_depto', 'left')
            ->join('empresa_areas d', 'd.id = a.id_area', 'left')
            ->join('empresa_setores e', 'e.id = a.id_setor', 'left')
            ->join('usuarios b', 'b.id = a.requisitante_interno', 'left')
            ->join('usuarios b2', 'b2.id = a.requisitante_externo', 'left')
            ->where('a.id_empresa', session('id_empresa'))
            ->where('a.id', $id)
            ->get()
            ->getRow();

        $beneficios = [
            $row->vale_alimentacao,
            $row->vale_transporte,
            $row->vale_refeicao,
            $row->assistencia_medica,
            $row->plano_odontologico,
            $row->cesta_basica,
            $row->participacao_resultados,
        ];

        $examesNecessarios = [
            $row->exame_clinico,
            $row->audiometria,
            $row->laudo_cotas,
            $row->exame_outros,
        ];

        $row->beneficios = implode(';<br>', array_filter($beneficios));
        $row->exames_necessarios = implode(';<br>', array_filter($examesNecessarios));

        $candidatosAprovados = db_connect()
            ->table('requisicoes_pessoal_candidatos a')
            ->select('b.nome')
            ->select(["DATE_FORMAT(a.data_admissao, '%d/%m/%Y') AS data_admissao"])
            ->join('recrutamento_usuarios b', 'b.id = a.id_usuario')
            ->where('a.id_requisicao', $row->id)
            ->where('a.aprovado', 1)
            ->get()
            ->getResult();

        $row->candidatos_aprovados = $candidatosAprovados;

        $data['row'] = $row;
        $data['is_pdf'] = $pdf;

        if ($pdf) {
            $data['mostrar_aprovados'] = $this->input->get_post('aprovados');
            return view('requisicao_pessoal_pdf', $data);
        }
        return view('requisicao_pessoal_relatorio', $data);
    }
}