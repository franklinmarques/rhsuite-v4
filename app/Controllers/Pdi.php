<?php

namespace App\Controllers;

use App\Entities\PdiEntity;
use App\Models\PdiModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use Exception;
use ReflectionException;

class Pdi extends BaseController
{
    public function index(): string
    {
        return view('pdi');
    }

    public function edit($id): ResponseInterface
    {
        if ($data = (new PdiModel)->find($id)) {
            return $this->response->setJSON($data);
        }
        throw new PageNotFoundException('PDI não encontrado.');
    }

    /**
     * @throws ReflectionException|Exception
     */
    public function insert(): ResponseInterface
    {
        $data = (new PdiEntity)->fill(array_filter($this->request->getPost()));
        if (($model = new PdiModel)->insert($data)) {
            return $this->response->setStatusCode(201);
        }
        return $this->response->setStatusCode(422)->setBody($model->errors());
    }

    /**
     * @throws ReflectionException|Exception
     */
    public function update($id): ResponseInterface
    {
        if (empty($data = ($model = new PdiModel)->find($id))) {
            throw new PageNotFoundException('PDI não encontrado.');
        }
        if ($model->update($id, $data->fill(array_filter($this->request->getRawInput())))) {
            return $this->response->setStatusCode(200);
        }
        return $this->response->setStatusCode(422)->setJSON($model->errors());
    }

    public function delete($id): ResponseInterface
    {
        $deleteOk = (new PdiModel)->delete($id);
        return $this->response->setStatusCode($deleteOk ? 204 : 400);
    }
}
