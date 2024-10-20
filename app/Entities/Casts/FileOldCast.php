<?php

namespace App\Entities\Casts;

use CodeIgniter\Entity\Cast\BaseCast;
use CodeIgniter\HTTP\Files\UploadedFile;
use InvalidArgumentException;

class FileOldCast extends BaseCast
{
    /**
     * @param $value
     * @param array $params Ex.: file-old[link_folder.subfolder_1.subfolder_2]
     * @return UploadedFile
     */
    public static function get($value, array $params = []): UploadedFile
    {
        if (is_null($legacyPath = $params[0] ?? null)) {
            throw new InvalidArgumentException('Parâmetro de caminho legado inexistente.');
        }
        $ds = DIRECTORY_SEPARATOR;
        $legacyPaths = explode('.', $legacyPath);
        if (!is_link(FCPATH . $legacyPaths[0])) {
            throw new InvalidArgumentException('Link de diretório legado inválido.');
        }
        $clientPath = implode($ds, $legacyPaths) . $ds . $value;
        $legacyPaths[0] = readlink(FCPATH . $legacyPaths[0]);
        if (!is_dir($realPath = implode($ds, $legacyPaths))) {
            throw new InvalidArgumentException('Caminho de diretório legado inválido.');
        }
        return new UploadedFile(path: $realPath . $ds . $value, originalName: $value, clientPath: $clientPath);
    }
}