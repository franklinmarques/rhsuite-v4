<?php

namespace App\Libraries;

use App\Entities\AuthEntityInterface;
use App\Entities\UsuarioEntity;
use App\Enums\UsuarioStatusEnum;
use App\Models\AcessoSistemaModel;
use App\Models\ArquivoTempModel;
use App\Models\AuthModel;
use App\Models\AuthModelInterface;
use App\Models\UsuarioModel;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Services;
use ReflectionException;
use SensitiveParameter;

class Auth
{
    private static string $salt = '@#d13g0tr1nd4d3!';
    public readonly AuthEntityInterface|null $user;
    public readonly AuthModelInterface|null $model;
    public readonly UsuarioEntity|null $company;
    public readonly UsuarioEntity|null $system;
    private bool $rememberMe = false;
    private string $error;

    public function __construct(array $credentials = [])
    {
        if ($credentials) {
            $email = $credentials['email'] ?? null;
            $password = self::encryptPassword($credentials['senha'] ?? null);
            $this->user = AuthModel::factory($email, $password);
            $this->rememberMe = $credentials['lembrar_me'] ?? $this->rememberMe;
        } elseif (session()->has('logado')) {
            $this->user = AuthModel::getLoggedUser();
        } else {
            $this->user = null;
        }
        $this->model = $this->user?->model();
        if ($this->user) {
            $this->company = AuthModel::company($this->user);
            $this->system = (new UsuarioModel)->where('email', env('app.mail.admin'))->first();
        }
    }

    public static function encryptPassword(#[SensitiveParameter] string $humanPassword = ''): ?string
    {
        return strlen($humanPassword) > 0 ? md5(self::$salt . $humanPassword) : null;
    }

    public function check(): bool
    {
        return session()->has('logged');
    }

    public function guest(): bool
    {
        return !$this->check();
    }

    public function model(): AuthModelInterface|array|null
    {
        return $this->model;
    }

    public function user(): AuthEntityInterface|array|null
    {
        return $this->user;
    }

    public function id()
    {
        return $this->user?->id;
    }

    public function validate(?string $email = null, #[SensitiveParameter] ?string $password = null): bool
    {
        return true;
    }

    public function hasUser(): bool
    {
        return !is_null($this->user);
    }

    public function attempt(array $credentials = [], $remember = false): bool
    {
        return true;
    }

    public function once(array $credentials = [])
    {

    }

    /**
     * @throws ReflectionException
     */
    public function login(): bool
    {
        if (!$this->user) {
            $this->error = 'E-mail ou senha inválidos';
            return false;
        }
        if (!$this->company) {
            $this->error = 'Empresa não encontrada';
            return false;
        }
        if ($this->user->status == UsuarioStatusEnum::DESLIGADO->value || $this->company->status == UsuarioStatusEnum::DESLIGADO->value) {
            if ($this->user->id_empresa) {
                $this->error = 'Acesso inativo temporariamente.<br/>Favor contatar o gestor da plataforma.<br/>E-mail: <a href="' . $this->company->email . '">' . $this->company->email . '</a>';
            } else {
                $emailContact = env('app.mail.contact');
                $this->error = 'Acesso inativo temporariamente.<br/>Favor contatar o administrador da plataforma.<br/>E-mail: <a href="' . $emailContact . '">' . $emailContact . '</a>';
            }
            return false;
        }
        $this->createSession();
        $ultimoLog = $this->getLastLog($this->user);
        $this->createLog($ultimoLog);
        $this->clearTempFiles();
        return true;
    }

    private function setSessionData(): void
    {
        if ($this->user->id_empresa) {
            $this->user->nome_empresa = $this->company->nome;
            $this->user->cabecalho = $this->company->cabecalho;
            $this->user->logomarca = $this->company->foto;
            $this->user->url = $this->company->url;

            if (strlen($this->user->foto) == 0) {
                $this->user->cabecalho = $this->system->cabecalho;
                $this->user->logomarca = $this->system->foto;
            }
        } else {
            if ($this->user->tipo === 'administrador') {
                $this->user->id_empresa = $this->system->id;
                $this->user->nome_empresa = $this->system->nome;
            } else {
                $this->user->id_empresa = $this->company->id;
                $this->user->nome_empresa = $this->company->nome;
            }
            $this->user->logomarca = $this->user->foto;
        }
    }

    public function loginUsingId($id, $remember = false)
    {

    }

    public function onceUsingId($id)
    {

    }

    public function viaRemember()
    {

    }

    /**
     * @throws ReflectionException
     */
    public function logout(bool $returnToCurrentUri = false): RedirectResponse
    {
        $return_to = '';
        $url = implode('?', array_filter([uri_string(), current_url(true)->getQuery()]));
        if ($returnToCurrentUri and strlen($url) > 0) {
            $return_to = '?returnTo=' . urlencode('/' . $url);
        }
        $this->finalizeLog();
        $this->clearTempFiles();
        $this->destroySession();
        return redirect()->to(url_to('login') . $return_to);
    }

    public function errors(): string
    {
        return $this->error;
    }

    private function createSession(): void
    {
        $this->setSessionData();
        session()->set([
            'id' => $this->user->id,
            'id_empresa' => $this->user->id_empresa,
            'nome' => $this->user->nome,
            'nome_empresa' => $this->user->nome_empresa,
            'tipo' => $this->user->tipo,
            'url' => $this->user->url,
            'nivel' => $this->user->nivel_acesso,
            'email' => $this->user->email,
            'cabecalho' => $this->user->cabecalho,
            'logomarca' => $this->user->logomarca?->getClientPath(),
            'foto' => $this->user->foto?->getClientPath(),
            'foto_descricao' => $this->user?->foto_descricao?->getClientPath(),
            'depto' => $this->user?->id_depto,
            'area' => $this->user?->id_area,
            'setor' => $this->user?->id_setor,
            'cargo' => $this->user?->id_cargo,
            'funcao' => $this->user?->id_funcao,
            'logado' => true,
            'id_log' => null,
            'hash_acesso' => $this->user->hash_acesso ?: [],
            'KCFINDER' => [
                'disabled' => false,
                'uploadURL' => "upload/{$this->user->id}",
                'uploadDir' => '',
            ],
        ]);
        helper('cookie');
        cookie('rhsuite_session')->withExpires(7200 * ($this->rememberMe ? 12 * 400 : 1));
        session()->setFlashdata('scheduler', true);
        session()->setFlashdata('recolher_menu', $this->user?->recolher_menu);
        session()->setFlashdata('pagina_inicial', $this->user?->pagina_inicial);
    }

    public function updateSession(): void
    {
        if (session()->has('logado')) {
            $this->setSessionData();
            session()->set([
                'nome' => $this->user->nome,
                'nome_empresa' => $this->user->nome_empresa,
                'tipo' => $this->user->tipo,
                'nivel' => $this->user->nivel_acesso,
                'email' => $this->user->email,
                'cabecalho' => $this->user->cabecalho,
                'logomarca' => $this->user->logomarca?->getClientPath(),
                'foto' => $this->user->foto?->getClientPath(),
                'foto_descricao' => $this->user?->foto_descricao?->getClientPath(),
                'depto' => $this->user?->id_depto,
                'area' => $this->user?->id_area,
                'setor' => $this->user?->id_setor,
                'cargo' => $this->user?->id_cargo,
                'funcao' => $this->user?->id_funcao,
                'hash_acesso' => $this->user->hash_acesso ?: [],
            ]);
        }
    }

    public function destroySession(): void
    {
        if (session()->has('logado')) {
            session()->destroy();
        }
    }

    public function getLastLog($oldData): array
    {
        $request = Services::request();
        $idUsuario = $oldData?->id;
        if (session()->has('logado')) {
            $acessoSistemaModel = (new AcessoSistemaModel)
                ->select('id, id_usuario, endereco_ip, agente_usuario')
                ->where('id_usuario', $idUsuario)
                ->where('endereco_ip', $request->getIPAddress())
                ->where('agente_usuario', $request->getUserAgent())
                ->orderBy('id', 'desc')
                ->first();
            return is_null($acessoSistemaModel) ? [] : $acessoSistemaModel->toArray();
        }
        return [
            'id' => null,
            'id_usuario' => $idUsuario,
            'endereco_ip' => null,
            'agente_usuario' => null,
        ];
    }

    /**
     * @throws ReflectionException
     */
    public function createLog(array $oldData = []): void
    {
        $request = Services::request();
        $data = [
            'id_usuario' => session('id'),
            'tipo' => session('tipo'),
            'data_acesso' => date('Y-m-d H:i:s'),
            'endereco_ip' => $request->getIPAddress(),
            'agente_usuario' => $request->getUserAgent(),
            'id_sessao' => session_id(),
        ];
        $acessoSistemaModel = new AcessoSistemaModel;
        if ($oldData and $data['id_usuario'] == $oldData['id_usuario'] and
            $data['endereco_ip'] == $oldData['endereco_ip'] and
            $data['agente_usuario'] == $oldData['agente_usuario']) {

            $oldData['data_acesso'] = $data['data_acesso'];
            $oldData['data_atualizacao'] = null;
            $oldData['data_saida'] = null;
            $oldData['id_sessao'] = $data['id_sessao'];
            $acessoSistemaModel->update($data['id_usuario'], $oldData);
            session()->set('id_log', $oldData['id']);
        } else {
            $lastInsertId = $acessoSistemaModel->insert($data);
            session()->set('id_log', $lastInsertId);
        }
    }

    /**
     * @throws ReflectionException
     */
    public function finalizeLog(): void
    {
        $acessoSistemaModel = new AcessoSistemaModel;
        $acessoSistema = $acessoSistemaModel
            ->select('id')
            ->where('id_usuario', session('id'))
            ->orderBy('id', 'desc')
            ->first();
        if ($acessoSistema) {
            $acessoSistemaModel->update($acessoSistema->id, ['data_saida' => date('Y-m-d H:i:s')]);
        }
    }

    public function clearTempFiles(): void
    {
        if (session()->has('logado') and session('tipo') !== 'candidato') {
            $arquivoTempModel = new ArquivoTempModel;
            $arquivoTemp = $arquivoTempModel->where('id_usuario', session('id'))->first();
            if ($arquivoTemp) {
                $arquivoTempModel->delete($arquivoTemp->id);
            }
        }
    }
}
