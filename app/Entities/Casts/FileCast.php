<?php

namespace App\Entities\Casts;

use CodeIgniter\Entity\Cast\BaseCast;
use CodeIgniter\HTTP\Files\UploadedFile;
use InvalidArgumentException;

class FileCast extends BaseCast
{
    /**
     * @param $value
     * @param array $params Ex.: file[db_table_as_folder.db_column_as_subfolder]
     * @return UploadedFile
     */
    public static function get($value, array $params = []): UploadedFile
    {
        if (is_null($path = $params[0] ?? null)) {
            throw new InvalidArgumentException('Parâmetro de caminho inexistente.');
        }
        $ds = DIRECTORY_SEPARATOR;
        $path = str_replace('.', $ds, $path);
        $clientPath = 'uploads' . $ds . session('nome_empresa') . $ds . $path;
        if (!is_dir($realPath = WRITEPATH . $clientPath)) {
            throw new InvalidArgumentException('Caminho de diretório inválido.');
        }
        return new UploadedFile(path: $realPath . $ds . $value, originalName: $value, clientPath: $clientPath);
    }
}