<?php

/**
 * Migra objetos de un bucket S3 a public/s3 conservando exactamente la clave.
 *
 * Ejemplos:
 *   AWS_ACCESS_KEY_ID=... AWS_SECRET_ACCESS_KEY=... \
 *   php scripts/migrate_s3_to_local.php --bucket=cdn-alicorp-2024 --region=us-east-1
 *
 *   php scripts/migrate_s3_to_local.php \
 *     --bucket=cdn-alicorp \
 *     --region=us-east-1 \
 *     --anonymous=1 \
 *     --manifest=scripts/manifests/cdn-alicorp-legacy.txt
 */

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "Este script solo se puede ejecutar por consola.\n");
    exit(1);
}

$projectRoot = dirname(__DIR__);
$autoload = $projectRoot . '/vendor/autoload.php';

if (!is_file($autoload)) {
    fwrite(STDERR, "No existe vendor/autoload.php. Ejecuta composer install antes de migrar.\n");
    exit(1);
}

require $autoload;

use Aws\S3\S3Client;
use Aws\Exception\AwsException;

$options = getopt('', [
    'bucket:',
    'region::',
    'prefix::',
    'destination::',
    'manifest::',
    'anonymous::',
    'overwrite::',
    'dry-run::',
]);

$bucket = isset($options['bucket']) ? trim((string)$options['bucket']) : '';
$region = isset($options['region']) && trim((string)$options['region']) !== ''
    ? trim((string)$options['region'])
    : (getenv('AWS_DEFAULT_REGION') ?: 'us-east-1');
$prefix = isset($options['prefix']) ? ltrim((string)$options['prefix'], '/') : '';
$destinationRoot = isset($options['destination']) && trim((string)$options['destination']) !== ''
    ? trim((string)$options['destination'])
    : $projectRoot . '/public/s3';
$manifest = isset($options['manifest']) ? trim((string)$options['manifest']) : '';
$anonymous = isset($options['anonymous']) && (string)$options['anonymous'] !== '0';
$overwrite = isset($options['overwrite']) && (string)$options['overwrite'] !== '0';
$dryRun = isset($options['dry-run']) && (string)$options['dry-run'] !== '0';

if ($bucket === '') {
    fwrite(STDERR, "Falta --bucket=nombre-del-bucket\n");
    exit(1);
}

if ($manifest !== '' && !is_file($manifest)) {
    $manifestFromRoot = $projectRoot . '/' . ltrim($manifest, '/');
    if (is_file($manifestFromRoot)) {
        $manifest = $manifestFromRoot;
    } else {
        fwrite(STDERR, "No existe el manifiesto indicado: {$manifest}\n");
        exit(1);
    }
}

$clientOptions = [
    'version' => 'latest',
    'region' => $region,
];

if ($anonymous) {
    $clientOptions['credentials'] = false;
}

$s3 = new S3Client($clientOptions);

if (!is_dir($destinationRoot) && !$dryRun) {
    if (!mkdir($destinationRoot, 0755, true) && !is_dir($destinationRoot)) {
        fwrite(STDERR, "No se pudo crear el destino: {$destinationRoot}\n");
        exit(1);
    }
}

/**
 * @return array<int, string>
 */
function loadManifestKeys($manifestPath)
{
    $lines = file($manifestPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        throw new RuntimeException('No se pudo leer el manifiesto.');
    }

    $keys = [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || substr($line, 0, 1) === '#') {
            continue;
        }
        $keys[] = ltrim($line, '/');
    }

    return array_values(array_unique($keys));
}

/**
 * Evita que una clave maliciosa escriba fuera de public/s3.
 */
function safeDestinationPath($root, $key)
{
    $key = str_replace('\\', '/', ltrim($key, '/'));
    $segments = explode('/', $key);
    $safeSegments = [];

    foreach ($segments as $segment) {
        if ($segment === '' || $segment === '.') {
            continue;
        }
        if ($segment === '..') {
            throw new RuntimeException('Clave insegura detectada: ' . $key);
        }
        $safeSegments[] = $segment;
    }

    if (!$safeSegments) {
        throw new RuntimeException('Clave vacía o inválida.');
    }

    return rtrim($root, '/\\') . DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, $safeSegments);
}

$downloaded = 0;
$skipped = 0;
$failed = 0;
$totalBytes = 0;

$downloadObject = function ($key, $expectedSize = null) use (
    $s3,
    $bucket,
    $destinationRoot,
    $overwrite,
    $dryRun,
    &$downloaded,
    &$skipped,
    &$failed,
    &$totalBytes
) {
    try {
        $destination = safeDestinationPath($destinationRoot, $key);

        if (is_file($destination) && !$overwrite) {
            if ($expectedSize === null || filesize($destination) === (int)$expectedSize) {
                echo "SKIP  {$key}\n";
                $skipped++;
                return;
            }
        }

        if ($dryRun) {
            echo "DRY   {$key}\n";
            $downloaded++;
            return;
        }

        $directory = dirname($destination);
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new RuntimeException('No se pudo crear el directorio: ' . $directory);
        }

        $temporary = $destination . '.part-' . getmypid();
        $result = $s3->getObject([
            'Bucket' => $bucket,
            'Key' => $key,
            'SaveAs' => $temporary,
        ]);

        if (!is_file($temporary)) {
            throw new RuntimeException('La descarga no generó el archivo temporal.');
        }

        if (!rename($temporary, $destination)) {
            @unlink($temporary);
            throw new RuntimeException('No se pudo mover el archivo temporal al destino final.');
        }

        @chmod($destination, 0644);
        $size = filesize($destination);
        $totalBytes += $size !== false ? $size : 0;
        $downloaded++;
        echo "OK    {$key}\n";
    } catch (Throwable $e) {
        $failed++;
        fwrite(STDERR, "ERROR {$key}: {$e->getMessage()}\n");
    }
};

try {
    if ($manifest !== '') {
        $keys = loadManifestKeys($manifest);
        foreach ($keys as $key) {
            $downloadObject($key);
        }
    } else {
        $params = [
            'Bucket' => $bucket,
        ];
        if ($prefix !== '') {
            $params['Prefix'] = $prefix;
        }

        $objects = $s3->getPaginator('ListObjectsV2', $params);
        foreach ($objects as $page) {
            foreach ($page['Contents'] ?? [] as $object) {
                $key = (string)$object['Key'];
                if ($key === '' || substr($key, -1) === '/') {
                    continue;
                }
                $downloadObject($key, isset($object['Size']) ? (int)$object['Size'] : null);
            }
        }
    }
} catch (AwsException $e) {
    fwrite(STDERR, "AWS: {$e->getAwsErrorMessage()}\n");
    exit(1);
} catch (Throwable $e) {
    fwrite(STDERR, "ERROR: {$e->getMessage()}\n");
    exit(1);
}

printf(
    "\nResumen: descargados=%d, omitidos=%d, fallidos=%d, bytes=%d%s\n",
    $downloaded,
    $skipped,
    $failed,
    $totalBytes,
    $dryRun ? ' (simulación)' : ''
);

exit($failed > 0 ? 2 : 0);
