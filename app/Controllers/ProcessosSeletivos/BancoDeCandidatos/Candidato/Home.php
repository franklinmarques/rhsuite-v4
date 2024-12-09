<?php

namespace App\Controllers\ProcessosSeletivos\BancoDeCandidatos\Candidato;

use App\Controllers\BaseController;
use App\Entities\RecrutamentoUsuarioEntity;
use App\Libraries\Auth;
use App\Models\DeficienciaModel;
use App\Models\EscolaridadeModel;
use App\Models\EstadoModel;
use App\Models\RecrutamentoUsuarioModel;
use App\Models\RequisicaoDePessoalFonteModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionException;

class Home extends BaseController
{
    public function index(): string
    {
        $candidato = new RecrutamentoUsuarioEntity;
        $candidato->estado = ESTADO_DEFAULT;
        $candidato->cidade = CIDADE_DEFAULT;
        $candidato->escolaridade = 4;
        $candidato->deficiencia = 0;
        return view('processos_seletivos/banco_de_candidatos/candidato', $this->getData($candidato));
    }

    public function edit(int $id): string
    {
        if (!$candidato = (new RecrutamentoUsuarioModel)->find($id)) {
            $this->response->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST);
            return view('errors/html/error_400', ['message' => 'Candidato(a) não encontrado(a)']);
        }
        $data = $this->getData($candidato) + FormacaoAcademica::index($id);
        $data['historicosProfissionais'] = HistoricoProfissional::index($id);
        $data['objetivosProfissionais'] = ObjetivosProfissionais::index($id);

        return view('processos_seletivos/banco_de_candidatos/candidato', $data);
    }

    private function getData(RecrutamentoUsuarioEntity $candidato): array
    {
        $estados = (new EstadoModel)->orderBy('uf')->findAll();
        $escolaridades = (new EscolaridadeModel)->orderBy('id')->findAll();
        $deficiencias = (new DeficienciaModel)->orderBy('id')->findAll();
        $fontesDeContratacao = (new RequisicaoDePessoalFonteModel)
            ->select('nome')
            ->where('id_empresa', session('id_empresa'))
            ->orderBy('nome')->findAll();
        return [
            'candidato' => $candidato,
            'estados' => ['' => '--'] + array_column($estados, 'uf', 'cod_uf'),
            'cidades' => $this->getCidades($candidato->estado),
            'escolaridades' => ['' => 'selecione...'] + array_column($escolaridades, 'nome', 'id'),
            'deficiencias' => ['' => 'selecione...'] + array_column($deficiencias, 'tipo', 'id'),
            'fontesDeContratacao' => ['' => 'selecione...'] + array_column($fontesDeContratacao, 'nome', 'nome')
        ];
    }

    public function consultarCep()
    {
        $cep = $this->request->getGet('cep');
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://viacep.com.br/ws/$cep/json/");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $resultado = json_decode(curl_exec($ch));
        $chInfo = curl_getinfo($ch);
        curl_close($ch);
        if (is_null($resultado)) {
            return $this->response->setStatusCode($chInfo['http_code'])->setJSON(['error' => 'Formato de CEP inválido.']);
        }
        if (!empty($resultado->erro)) {
            return $this->response->setStatusCode(422)->setJSON(['cep' => 'CEP incorreto ou inexistente.']);
        }
        $estado = (new EstadoModel)->where('uf', $resultado->uf)->first();
        $cidades = $this->getCidades($estado->cod_uf);
        return $this->response->setJSON([
            'cep' => $resultado->cep,
            'logradouro' => $resultado->logradouro,
            'numero' => $resultado->unidade ?? null,
            'complemento' => $resultado->complemento,
            'bairro' => $resultado->bairro,
            'estado' => $estado->cod_uf,
            'cidades' => form_dropdown('', $cidades, $resultado->ibge),
        ]);
    }

    public function atualizarCidades(): ResponseInterface
    {
        return $this->response->setJSON([
            'cidades' => form_dropdown('', $this->getCidades($this->request->getGet('estado')))
        ]);
    }

    private function getCidades(string $codUf): array
    {
        $rows = db_connect()->table('municipios AS a')
            ->select('a.cod_mun, a.municipio')
            ->join('estados b', 'b.cod_uf = a.cod_uf')
            ->join('estados c', 'c.cod_uf = b.cod_uf AND b.cod_capital = a.cod_mun', 'left')
            ->where('a.cod_uf', $codUf)
            ->orderBy('c.cod_uf', 'desc')
            ->orderBy('a.municipio')
            ->get()->getResultArray();
        return ['' => 'selecione...'] + array_column($rows, 'municipio', 'cod_mun');
    }

    /**
     * @throws ReflectionException
     */
    public function saveSenha(?int $idCandidato = null): ResponseInterface
    {
        $rules = [
            'nova_senha' => ['required'],
            'confirmacao_nova_senha' => ['required', 'matches[nova_senha]'],
        ];
        if (!$this->validateData($this->request->getPost(), $rules)) {
            return $this->response->setStatusCode(422)->setJSON($this->validator->getErrors());
        }
        $modelCandidato = new RecrutamentoUsuarioModel;
        if (is_null($candidato = $modelCandidato->find($idCandidato))) {
            return $this->response->setStatusCode(200)->setJSON(['message' => 'A senha será salva ao cadastrar o(a) candidato(a).']);
        }
        $candidato->senha = Auth::encryptPassword($this->request->getPost('nova_senha'));
        if (!$modelCandidato->update($candidato, $idCandidato)) {
            return $this->response->setStatusCode(500)->setJSON($candidato->getErrors());
        }
        return $this->response->setStatusCode(200)->setJSON(['message' => 'Senha atualizada com sucesso!']);
    }
}