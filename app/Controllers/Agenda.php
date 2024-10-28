<?php

namespace App\Controllers;

use App\Entities\EventoEntity;
use App\Enums\Evento\StatusEnum as EventoStatusEnum;
use App\Enums\Usuario\StatusEnum as UsuarioStatusEnum;
use App\Enums\Usuario\TipoEnum;
use App\Models\EventoModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use Exception;
use ReflectionException;

class Agenda extends BaseController
{
    public function index(): ResponseInterface
    {
        $rows = db_connect()
            ->table('eventos')
            ->select("id, DAY(date_to) AS day, DATE_FORMAT(date_to, '%d/%m/%Y %H:%i') AS date", false)
            ->select("'meeting' AS tipo, title, description, link AS url, status, color", false)
            ->where('YEAR(date_to)', $this->request->getGet('ano'))
            ->where('MONTH(date_to)', $this->request->getGet('mes'))
            ->groupStart()
            ->where('id_usuario', session('id'))
            ->orWhere('id_usuario_referenciado', session('id'))
            ->groupEnd()
            ->orderBy('date_to', 'ASC')
            ->get(250)
            ->getResult();
        $data = [];
        $dia = $this->request->getGet('dia');
        foreach ($rows as $row) {
            if ($dia && $dia !== $row->day) {
                $data[$row->day] = [];
            } else {
                $data[$row->day][] = $row;
            }
        }
        return $this->response->setJSON($data);
    }

    public function new(): ResponseInterface
    {
        $departamentos = db_connect()
            ->table('usuarios')
            ->select('DISTINCT(depto) AS nome, id_depto', false)
            ->where('id_empresa', session('id_empresa'))
            ->where('CHAR_LENGTH(depto) >', 0)
            ->orderBy('depto', 'asc')
            ->get()
            ->getResultArray();
        $data = ['' => 'selecione...'] + array_column($departamentos, 'nome', 'id_depto');
        return $this->response->setJSON(['departamentos' => form_dropdown('', $data)]);
    }

    public function filtrarUsuario(): ResponseInterface
    {
        $idEmpresa = session('id_empresa');
        $idDepto = $this->request->getGet('depto');
        $idArea = $this->request->getGet('area');
        $idUsuarioReferenciado = $this->request->getGet('id_usuario_referenciado');

        $qb = db_connect()
            ->table('empresa_areas a')
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_departamento');
        if ($idEmpresa) {
            $qb->where('b.id_empresa', $idEmpresa);
        }
        $areas = $qb
            ->where('b.id', $idDepto)
            ->orderBy('a.nome')
            ->get()
            ->getResultArray();
        $areas = ['' => 'selecione...'] + array_column($areas, 'nome', 'id');

        $qb = db_connect()
            ->table('usuarios')
            ->select('id, nome');
        if (session('tipo') != TipoEnum::ADMINISTRADOR->value) {
            $qb->where('id_empresa', $idEmpresa);
        }
        $usuarios = $qb
            ->whereIn('tipo', [TipoEnum::FUNCIONARIO->value, TipoEnum::SELECIONADOR->value])
            ->whereIn('status', [UsuarioStatusEnum::ATIVO->value, UsuarioStatusEnum::EM_EXPERIENCIA->value])
            ->where('id_depto', $idDepto)
            ->where('id_area', $idArea)
            ->orderBy('nome')
            ->get()
            ->getResultArray();

        $usuarios = ['' => 'selecione...'] + array_column($usuarios, 'nome', 'id');

        $data = [
            'areas' => form_dropdown('', $areas, $idArea),
            'usuarios' => form_dropdown('', $usuarios, $idUsuarioReferenciado),
        ];
        return $this->response->setJSON($data);
    }

    /**
     * @throws ReflectionException
     * @throws Exception
     */
    public function create(): ResponseInterface
    {
        $data = new EventoEntity($this->request->getPost());
        $data->date_from = date('Y-m-d H:i:s');
        $data->type = 1;
        $data->status = EventoStatusEnum::INATIVO->value;
        $data->id_usuario = session('id');
        $model = new EventoModel;
        if ($this->request->getPost('id_usuario_plataforma')) {
            $data->id_usuario_referenciado = $data->id_usuario;
        } else {
            $model->setValidationRules([
                'departamento' => 'required|is_natural_no_zero|max_length[11]',
                'area' => 'required|is_natural_no_zero|max_length[11]',
                'id_usuario_referenciado' => 'required|is_natural_no_zero|max_length[11]',
            ]);
        }
        return $this->baseCreate($model, $data, 'Evento criado com sucesso!');
    }

    /**
     * @throws ReflectionException
     */
    public function update($id): ResponseInterface
    {
        $model = $this->getEventoModel();
        if (empty($data = $model->find($id))) {
            throw new PageNotFoundException('Evento não encontrado.');
        }
        if ($data->status == EventoStatusEnum::ATIVO->value) {
            return $this->response->setStatusCode(204);
        }
        $data->status = EventoStatusEnum::ATIVO->value;
        if ($model->update($id, $data)) {
            return $this->response->setStatusCode(200)->setJSON(['message' => 'Evento finalizado com sucesso!']);
        }
        return $this->response->setStatusCode(422)->setJSON($model->errors());
    }

    public function delete($id): ResponseInterface
    {
        return $this->baseDelete($this->getEventoModel(), $id, 'Evento excluído com sucesso!');
    }

    private function getEventoModel(): EventoModel
    {
        $model = new EventoModel;
        if (session('tipo') != TipoEnum::ADMINISTRADOR->value) {
            $idUsuarioLogado = session('id');
            $model->where('id_usuario', $idUsuarioLogado)
                ->orWhere('id_usuario_referenciado', $idUsuarioLogado);
        }
        return $model;
    }
}
