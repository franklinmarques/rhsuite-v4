<?php

namespace App\Cells;

use CodeIgniter\View\Cells\Cell;

class FileinputCell extends Cell
{
    protected string $name = '';
    protected array $file = [];
    protected ?string $type = '';
    protected ?string $url = '';
    protected ?string $value = '';
    protected ?string $accept = '';

    public function getNameProperty(): string
    {
        return $this->name;
    }

    public function getTypeProperty(): string
    {
        return match ($this->type) {
            'audio' => 'áudio',
            'image' => 'imagem',
            'video' => 'vídeo',
            default => 'arquivo',
        };
    }

    public function getUrlProperty(): ?string
    {
        return $this->file['url'] ?? null;
    }

    public function getValueProperty(): ?string
    {
        return $this->file['value'] ?? null;
    }

    public function getAcceptProperty(): ?string
    {
        if ($this->accept) {
            return $this->accept;
        }
        return match ($this->type) {
            'audio' => 'audio/*',
            'image' => 'image/*',
            'video' => 'video/*',
            default => '',
        };
    }
}
