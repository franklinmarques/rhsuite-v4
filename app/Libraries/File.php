<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

class File extends UploadedFile
{
    public function getUrl(): ?string
    {
        return $this->isFile() ? base_url(str_replace(WRITEPATH, '', $this->getRealPath())) : null;
    }

    public function __toString(): string
    {
        return $this->getFilename();
    }
}
