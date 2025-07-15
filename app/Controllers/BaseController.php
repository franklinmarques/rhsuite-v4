<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Database\Exceptions\DataException;
use CodeIgniter\Entity\Entity;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Model;
use Psr\Log\LoggerInterface;
use ReflectionException;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = ['form', 'text'];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;

    /**
     * @param RequestInterface $request
     * @param ResponseInterface $response
     * @param LoggerInterface $logger
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.

        // E.g.: $this->session = \Config\Services::session();
    }

    protected function getQueryParams(array $params = []): array
    {
        parse_str(urldecode(request()->getUri()->getQuery(['only' => $params])), $data);
        return $data;
    }

    protected function baseEdit(Model $model, int|string $id, string $error = 'Recurso não encontrado.'): ResponseInterface
    {
        if ($data = $model->find($id)) {
            return $this->response->setJSON($data, 'json-unencoded');
        }
        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode(404)->setJSON(['error' => $error]);
        }
        throw new PageNotFoundException($error);
    }

    protected function baseCreate(Model $model, Entity $entity, string $message = 'Recurso criado com sucesso!'): ResponseInterface
    {
        $data = $entity->hasChanged() ? $entity : $entity->fill($this->request->getPost());
        try {
            if ($id = $model->insert($data)) {
                return $this->response->setStatusCode(201)->setJSON(['message' => $message]);
            }
            if ($id === 0 && empty($model->errors())) {
                return $this->response->setStatusCode(500)->setJSON(['message' => 'Chave primária sem auto-incremento.']);
            }
            return $this->response->setStatusCode(422)->setJSON($model->errors());
        } catch (ReflectionException $e) {
            return $this->response->setStatusCode(500)->setJSON(['message' => $e->getMessage()]);
        }
    }

    protected function baseUpdate(Model $model, int|string $id, string $message = 'Recurso atualizado com sucesso!', string $error = 'Recurso não encontrado.'): ResponseInterface
    {
        if (empty($data = $model->find($id))) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(400)->setJSON(['error' => $error]);
            }
            throw new PageNotFoundException($error);
        }
        $data->syncOriginal()->fill($this->request->getFiles() ? $this->request->getPost() : $this->request->getRawInput());
        try {
            if ($model->update($id, $data)) {
                return $this->response->setStatusCode(200)->setJSON(['message' => $message]);
            }
            return $this->response->setStatusCode(422)->setJSON($model->errors());
        } catch (DataException) {
            return $this->response->setStatusCode(204);
        } catch (ReflectionException $e) {
            return $this->response->setStatusCode(500)->setJSON(['message' => $e->getMessage()]);
        }
    }

    protected function baseDelete(Model $model, int|string $id, string $message = 'Recurso excluído com sucesso!', string $error = 'Recurso não encontrado.'): ResponseInterface
    {
        if (!$model->delete($id)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => $error]);
        }
        if ($model->builder()->db()->affectedRows()) {
            return $this->response->setStatusCode(200)->setJSON(['message' => $message]);
        }
        return $this->response->setStatusCode(204);
    }
}
