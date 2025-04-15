<?php

namespace App\Controllers;

use App\Cells\ButtonCell;
use App\Libraries\DataTables;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class Vagas extends BaseController
{
    public function index(): string
    {
        return view('vagas');
    }

    public function list(): ResponseInterface
    {
        $sql = db_connect()
            ->table('gestao_vagas a')
            ->select(['a.id_requisicao_pessoal, a.data_abertura, c.nome AS cargo_funcao'], false)
            ->select(['a.quantidade, a.cidade_vaga, a.codigo, d.vagas_deficiente'], false)
            ->select(["DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura_de"], false)
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->join('empresa_funcoes c', 'c.id = a.id_funcao AND c.id_cargo = b.id')
            ->join('requisicoes_pessoal d', 'd.id = a.id_requisicao_pessoal')
            ->where('a.status', 1)
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);
        $data = [];
        foreach ($output->data as $row) {
            $iconeAcessibilidade = $row->vagas_deficiente ? '<i class="fa fa-wheelchair text-primary" style="font-size:18px; font-weight:bold;"></i> ' : '';
            $data[] = [
                $row->id_requisicao_pessoal,
                $row->data_abertura_de,
                $iconeAcessibilidade . $row->cargo_funcao,
                $row->quantidade,
                $row->cidade_vaga,
                ButtonCell::show(
                    onclick: "visualizarVaga('" . url_to('vagas.show', $row->codigo) . "')",
                    title: 'Detalhes da vaga',
                    text: 'Detalhes'
                ) .
                ButtonCell::run(
                    onclick: "candidatar('" . url_to('vagas.candidatar', $row->codigo) . "', " . session()->has('logado') . ")",
                    title: 'Candidatar-se!',
                    text: 'Candidatar-se!'
                ),
            ];
        }
        $output->data = $data;
        return $this->response->setJSON($output);
    }

    public function show($codigo): ResponseInterface
    {
        $row = db_connect()
            ->table('gestao_vagas a')
            ->select(['a.codigo, a.id_requisicao_pessoal, c.nome AS cargo_funcao'], false)
            ->select(["DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura"], false)
            ->select('a.perfil_profissional_desejado, a.quantidade, a.cidade_vaga, a.bairro_vaga, a.tipo_vinculo')
            ->select(["FORMAT(a.remuneracao, 2, 'de_DE') AS remuneracao"], false)
            ->select('a.beneficios, a.horario_trabalho, d.nome AS formacao_minima, a.contato_selecionador, a2.observacoes_selecionador')
            ->join('requisicoes_pessoal a2', 'a2.id = a.id_requisicao_pessoal')
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->join('empresa_funcoes c', 'c.id = a.id_funcao AND c.id_cargo = b.id')
            ->join('escolaridades d', 'd.id = a.formacao_minima', 'left')
            ->where('a.codigo', $codigo)
            ->get()
            ->getRow();
        $data = [
            'draw' => $this->request->getPost('draw'),
            'recordsTotal' => 0,
            'recordsFiltered' => 0,
            'codigo' => null,
            'data' => [],
        ];
        if ($row) {
            $data['recordsTotal'] = 1;
            $data['recordsFiltered'] = 1;
            $data['codigo'] = $row->codigo;
            $data['data'] = [
                ['Cargo/função', $row->cargo_funcao],
                ['Perfil profissional desejado', $row->perfil_profissional_desejado],
                ['Data de abertura', $row->data_abertura],
                ['Quantidade de vagas', $row->quantidade],
                ['Cidade', $row->cidade_vaga],
                ['Remuneração', is_null($row->remuneracao) ? null : "R$ $row->remuneracao"],
                ['Benefícios', $row->beneficios],
                ['Horários', $row->horario_trabalho],
            ];
        }
        return $this->response->setJSON($data);
    }

    public function verificarCpf(): ResponseInterface
    {
        $candidato = db_connect()
            ->table('recrutamento_usuarios')
            ->select('email')
            ->where('cpf', $this->request->getPost('cpf'))
            ->get()
            ->getRow();
        if (!$candidato) {
            return $this->response->setStatusCode(422)->setJSON(['error' => 'Nenhum cadastro de e-mail encontrado com o CPF acima.']);
        }
        return $this->response->setStatusCode(200)->setJSON(['email' => $candidato->email]);
    }

    public function solicitarAjuda(): ResponseInterface
    {
        $cpf = $this->request->getPost('cpf');
        $emailAntigo = $this->request->getPost('email');
        $rules = [
            'cpf' => 'max_length[14]',
            'email' => 'required|valid_email|max_length[255]',
        ];
        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON($this->validator->getErrors());
        }
        $candidato = db_connect()
            ->table('recrutamento_usuarios')
            ->select('nome, email')
            ->where('cpf', $cpf)
            ->orWhere('email', $emailAntigo)
            ->get()
            ->getRow();
        $selecionadores = db_connect()
            ->table('usuarios')
            ->select('email')
            ->where('tipo', 'funcionario')
            ->where('nivel_acesso', 6)
            ->where('status', 1)
            ->orderBy('nome', 'asc')
            ->get()
            ->getRow();
        if ($selecionadores) {
            (Services::email())
                ->setFrom($candidato->email, $candidato->nome)
                ->setTo(array_column($selecionadores, 'email'))
                ->setSubject('Recuperação de senha de candidato')
                ->setMessage('Necessito de ajuda para recuperar meu acesso ao portal de vagas<br>Meu CPF: ' . $cpf . '<br>Meu e-mail antigo: ' . $emailAntigo)
                ->send();
        }
        return $this->response->setStatusCode(200)->setJSON([200 => 'Ok']);
    }

    public function recuperarSenhaCandidato()
    {
        $email = $this->request->getPost('email');
        if (!$this->validate(['email' => 'trim|required|valid_email|max_length[255]'])) {
            return $this->response->setStatusCode(422)->setJSON($this->validator->getErrors());
        }
        $candidato = db_connect()
            ->table('recrutamento_usuarios')
            ->where('email', $email)
            ->get()
            ->getRow();
        if (empty($candidato)) {
            return $this->response->setStatusCode(422)->setJSON(['error' => 'Não existe nenhum candidato cadastrado com esse endereço de e-mail']);
        }
        $token = uniqid();
        ($db = db_connect())->transBegin();
        $db->table('recrutamento_usuarios')
            ->update(['token' => $token], ['id' => $candidato->id]);
        if (!$db->transStatus()) {
            $db->transRollback();
            exit(json_encode(['error' => 'Erro ao editar token, tente novamente, se o erro persistir entre em contato com o administrador']));
        }
        $urlAlterarSenha = url_to('vagas.editar_senha_candidato', $token);
        $mensagem = "<p style='text-align: center;'>
                        <h1>LMS</h1>
                    </p>
                    <hr/>
                    <p>Prezado(a) $candidato->nome,</p>
                    <p>Para alterar sua senha, acesso o endereço abaixo</p>
                    <p><a href='$urlAlterarSenha'>$urlAlterarSenha</a></p>
                    <p>Caso não tenha solicitado a alteração de senha, ignore este e-mail.</p>";
        $email = (Services::email())
            ->setMailtype('html')
            ->setFrom('sistema@rhsuite.com.br', 'RhSuite')
            ->setTo($candidato->email)
            ->setSubject('LMS - Redefinição de senha')
            ->setMessage($mensagem);
        if (!$email->send()) {
            $db->transRollback();
            exit(json_encode(['erro' => 'Erro ao enviar e-mail, tente novamente, se o erro persistir entre em contato com o administrador']));
        }
        $db->transCommit();
        return $this->response->setStatusCode(200)->setJSON([200 => 'Ok']);
    }

    public function editarSenhaCandidato($token): string
    {
        $data = $this->getCabecalho($token);
        if (empty($token)) {
            redirect()->route('vagas');
        }
        $candidato = db_connect()
            ->table('recrutamento_usuarios')
            ->select('nome, token')
            ->where('token', $token)
            ->get()
            ->getRow();
        if (empty($candidato)) {
            redirect()->route('vagas');
        }
        $data['token'] = $candidato->token;
        $data['nome'] = $candidato->nome;
        return view('vagas_alterar_senha', $data);
    }

    private function getCabecalho(?int $codigo = null): array
    {
        if ($codigo) {
            $data = db_connect()
                ->table('gestao_vagas a')
                ->select('b.nome, b.email, b.email AS email_solicitacao')
                ->select("url, CONCAT(b.url, '/') AS url_empresa", false)
                ->select('b.foto AS logo, b.cabecalho, b.imagem_fundo')
                ->join('usuarios b', 'b.id = a.id_empresa')
                ->where('a.codigo', $codigo)
                ->get()
                ->getRowArray();
            if (empty($data)) {
                throw PageNotFoundException::forPageNotFound();
            }
        } else {
            $uri = $this->request->getUri()->getSegment(1);
            if ($uri === 'vagas') {
                $uri = 'ame';
            }
            $data = [
                'nome' => 'RhSuite',
                'email' => 'contato@rhsuite.com.br',
                'url' => '',
                'logo' => '',
                'url_empresa' => '',
                'cabecalho' => '',
                'imagem_fundo' => '',
                'email_solicitacao' => 'rh@ame-sp.org.br',
            ];
            $row = db_connect()
                ->table('usuarios')
                ->select('email, nome, url, foto, cabecalho, imagem_fundo')
                ->select(["CONCAT(url, '/') AS url_empresa"], false)
                ->where('url', $uri)
                ->get()
                ->getRow();
            if (!$row) {
                throw PageNotFoundException::forPageNotFound();
            }
            $data['nome'] = $row->nome;
            $data['email'] = $row->email;
            $data['url'] = $row->url;
            $data['url_empresa'] = $row->url_empresa;
            $data['logo'] = $row->foto;
            $data['cabecalho'] = $row->cabecalho;
            $data['imagem_fundo'] = $row->imagem_fundo;
            $data['email_solicitacao'] = $row->email;
        }
        return $data;
    }
}
