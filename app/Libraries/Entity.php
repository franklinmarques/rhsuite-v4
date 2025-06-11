<?php

namespace App\Libraries;

use App\Entities\Casts\FileCast;
use App\Entities\Casts\FileOldCast;
use CodeIgniter\Entity\Entity as BaseEntity;
use Exception;

class Entity extends BaseEntity
{
    protected $castHandlers = [
        'file' => FileCast::class,
        'file-old' => FileOldCast::class,
    ];

    /**
     * @throws Exception
     */
    public function fill(?array $data = null): static
    {
        parent::fill($data);
        if (is_array($data)) {
            foreach (request()->getFiles() as $key => $file) {
                if ($file->getError() === UPLOAD_ERR_OK) {
                    $this->__set($key, $file->getRandomName());
                }
            }
        }
        return $this;
    }

    public function __set(string $key, $value = null)
    {
        if ($key === csrf_token() || $key === '_method') {
            return;
        }
        if ($value === '') {
            $value = null;
        }
        parent::__set($key, $value);
    }

    /**
     * @param string $key
     * @return string|null
     */
    public function getUploadPath(string $key): ?string
    {
        preg_match('/^(\?file\[|\?file-old\[)(.+)]$/', $this->casts[$key] ?? null, $matches);
        if (empty($matches[2])) {
            return null;
        }
        $ds = DIRECTORY_SEPARATOR;
        if (str_contains($matches[1], 'file-old')) {
            $paths = explode('.', $matches[2]);
            if (is_link(FCPATH . $paths[0])) {
                $paths[0] = readlink(FCPATH . $paths[0]);
            } else {
                $paths = [];
            }
            $realPath = implode($ds, $paths);
        } else {
            $path = str_replace('.', $ds, $matches[2]);
            $realPath = WRITEPATH . 'uploads' . $ds . session('nome_empresa') . $ds . $path;
        }
        return is_dir($realPath) ? $realPath . $ds : null;
    }
}
