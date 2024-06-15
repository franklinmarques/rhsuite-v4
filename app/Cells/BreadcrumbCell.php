<?php

namespace App\Cells;

use CodeIgniter\View\Cells\Cell;

class BreadcrumbCell extends Cell
{
    protected array $items = [];
    protected string $active = '';

    public function getItemsProperty(): array
    {
        return $this->items;
    }

    public function getActiveProperty(): string
    {
        return $this->active;
    }
}
