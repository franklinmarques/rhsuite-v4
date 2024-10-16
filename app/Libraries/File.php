<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

class File extends UploadedFile
{
    public function getUrl(): ?string
    {
        if (!$this->isFile()) {
            return null;
        }
        $filePath = str_replace(WRITEPATH, '', $this->getRealPath());
        return base_url($filePath);
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'url' => $this->getUrl(),
        ];
    }

    public function __toString(): string
    {
        return $this->getFilename();
    }
}
