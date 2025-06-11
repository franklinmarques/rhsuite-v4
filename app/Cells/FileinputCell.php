<?php

namespace App\Cells;

use CodeIgniter\View\Cells\Cell;

class FileinputCell extends Cell
{
    protected string $name = '';
    protected ?string $id = null;
    protected ?string $type = '';
    protected ?string $path = '';
    protected ?string $url = '';
    protected ?string $value = '';
    protected ?string $accept = '';
    protected ?bool $required = false;

    public function getNameProperty(): string
    {
        return $this->name;
    }

    public function getIdProperty(): string
    {
        return $this->id ?? $this->name;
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

    public function getPathProperty(): ?string
    {
        return $this->path ?? null;
    }

    public function getValueProperty(): ?string
    {
        return pathinfo($this->path)['basename'] ?? null;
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

    public function getRequiredProperty(): bool
    {
        return $this->required ?? false;
    }
}
