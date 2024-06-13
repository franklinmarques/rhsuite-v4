<?php

namespace App\Entities\Casts;

use App\Libraries\File;
use CodeIgniter\Entity\Cast\BaseCast;

class FileCast extends BaseCast
{
    /**
     * @param null|string $value
     * @param array $params
     * @return File|null
     */
    public static function get($value, array $params = []): ?File
    {
        if (empty($value)) {
            return null;
        }
        $ds = DIRECTORY_SEPARATOR;
        $path = str_replace('.', $ds, $params[0] ?? '');
        return new File(WRITEPATH . 'uploads' . $ds . 'ame' . $ds . $path . $ds . $value, $value);
    }
}