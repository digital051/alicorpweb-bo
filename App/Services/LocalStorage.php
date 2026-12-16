<?php

namespace App\Services;

/**
 * Almacenamiento público local para los archivos que antes se enviaban a S3.
 *
 * Los objetos se guardan respetando la estructura histórica:
 * public/s3/media/{JPG|PNG|WEBP|PDF|DOCS}/archivo.ext
 */
class LocalStorage
{
    /**
     * Extensiones permitidas y carpeta histórica correspondiente.
     *
     * @var array<string, string>
     */
    private $directoryByExtension = [
        'jpg' => 'JPG',
        'jpeg' => 'JPG',
        'png' => 'PNG',
        'webp' => 'WEBP',
        'pdf' => 'PDF',
        'xlsx' => 'DOCS',
        'xls' => 'DOCS',
        'csv' => 'DOCS',
    ];

    /**
     * Guarda un archivo cargado desde el administrador.
     *
     * @param string $originalName
     * @param string $temporaryPath
     * @return array<string, string>
     */
    public function upload($originalName, $temporaryPath)
    {
        $originalName = trim((string)$originalName);
        $temporaryPath = trim((string)$temporaryPath);

        if ($originalName === '' || $temporaryPath === '') {
            return $this->error('No se recibió un archivo válido.');
        }

        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (!isset($this->directoryByExtension[$extension])) {
            return $this->error('Archivo no permitido. Extensiones válidas: JPG, JPEG, PNG, WEBP, PDF, XLS, XLSX y CSV.');
        }

        if (!is_uploaded_file($temporaryPath)) {
            return $this->error('El archivo temporal no corresponde a una carga HTTP válida.');
        }

        $directoryName = $this->directoryByExtension[$extension];
        $targetDirectory = rtrim(STORAGE_PATH, DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR . 'media'
            . DIRECTORY_SEPARATOR . $directoryName;

        if (!$this->ensureDirectory($targetDirectory)) {
            return $this->error('No se pudo crear o escribir en el directorio de almacenamiento local.');
        }

        $safeFileName = $this->sanitizeFileName($originalName, $extension);
        $destination = $targetDirectory . DIRECTORY_SEPARATOR . $safeFileName;

        // Mantiene el comportamiento previo de S3: un nombre idéntico reemplaza el objeto anterior.
        if (!move_uploaded_file($temporaryPath, $destination)) {
            return $this->error('No se pudo mover el archivo al almacenamiento local.');
        }

        @chmod($destination, 0644);

        $relativePath = $directoryName . '/' . $safeFileName;
        $publicUrl = rtrim(URL_MEDIA, '/') . '/' . $relativePath;

        return [
            'status' => 'ok',
            'msj' => $publicUrl,
            'path_relative' => $relativePath,
            'path_absolute' => $destination,
        ];
    }

    /**
     * Lista recursivamente los archivos guardados bajo public/s3/media.
     * Devuelve claves compatibles con el listado anterior de S3: media/...
     *
     * @return array<int, string>
     */
    public function listMediaFiles()
    {
        $mediaDirectory = rtrim(STORAGE_PATH, DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR . 'media';

        if (!is_dir($mediaDirectory)) {
            return [];
        }

        $files = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($mediaDirectory, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $item) {
            if (!$item->isFile() || substr($item->getFilename(), 0, 1) === '.') {
                continue;
            }

            $absolutePath = $item->getPathname();
            $relativePath = substr($absolutePath, strlen(rtrim(STORAGE_PATH, DIRECTORY_SEPARATOR)) + 1);
            $files[] = str_replace(DIRECTORY_SEPARATOR, '/', $relativePath);
        }

        natcasesort($files);

        return array_values($files);
    }

    /**
     * @param string $directory
     * @return bool
     */
    private function ensureDirectory($directory)
    {
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            return false;
        }

        return is_writable($directory);
    }

    /**
     * @param string $originalName
     * @param string $extension
     * @return string
     */
    private function sanitizeFileName($originalName, $extension)
    {
        $baseName = pathinfo(basename($originalName), PATHINFO_FILENAME);
        $baseName = preg_replace('/[^A-Za-z0-9._-]+/', '-', $baseName);
        $baseName = trim((string)$baseName, '.-_');

        if ($baseName === '') {
            $baseName = 'archivo-' . date('Ymd-His');
        }

        return $baseName . '.' . $extension;
    }

    /**
     * @param string $message
     * @return array<string, string>
     */
    private function error($message)
    {
        return [
            'status' => 'error',
            'msj' => $message,
        ];
    }
}
