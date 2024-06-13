<?php

namespace App\Libraries;

use App\Entities\Casts\FileCast;
use CodeIgniter\Entity\Entity as BaseEntity;
use Exception;

class Entity extends BaseEntity
{
    protected $castHandlers = [
        'file' => FileCast::class,
    ];

    /**
     * @throws Exception
     */
    public function fill(?array $data = null): static
    {
        parent::fill($data);
        foreach (request()->getFiles() as $key => $file) {
            if ($file->getError() === UPLOAD_ERR_OK) {
                $this->__set($key, $file->getRandomName());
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
        if (array_key_exists($key, $this->casts) and str_contains($this->casts[$key], 'file')) {
            if (preg_match('/^(.+)\[(.+)]$/', $this->casts[$key], $matches)) {
                $ds = DIRECTORY_SEPARATOR;
                $params = array_map('trim', explode(',', $matches[2]));
                $path = str_replace('.', $ds, $params[0] ?? '');
                return WRITEPATH . 'uploads' . $ds . 'ame' . $ds . $path . $ds;
            }
        }
        return null;
    }
}
