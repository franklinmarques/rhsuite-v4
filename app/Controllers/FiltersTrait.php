<?php

namespace App\Controllers;

use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\HTTP\ResponseInterface;

trait FiltersTrait
{
    protected function addRequiredParams(&$data, $filters): void
    {
        $data = array_merge(array_combine($filters, array_pad([], count($filters), '')), $data);
    }

    public function getFilters(): ResponseInterface
    {
        return response()->setJSON($this->setFilters($this->getAllQueryBuilderData()));
    }

    protected function setFilters(BaseBuilder $qb): array
    {
        return [];
    }

    protected function getAllQueryBuilderData(): BaseBuilder
    {
        return db_connect()->newQuery();
    }
}