<?php
namespace App\Models;

use PDO;

/** Lecturas acotadas para el panel de Alicorp Bolivia. */
final class DashboardBolivia extends \Core\Model
{
    public static function resumen(): array
    {
        $result = [
            'totales' => ['noticias' => null, 'promociones' => null, 'banners' => null, 'usuarios' => null],
            'pendientes' => ['borradores' => null, 'programadas' => null],
            'noticias' => [], 'promociones' => [], 'banners' => [], 'archivos' => [], 'avisos' => [],
        ];

        // Cada grupo se consulta por separado: un error no debe derribar el administrador.
        try {
            $db = static::getDB();
        } catch (\Throwable $e) {
            error_log('Dashboard Bolivia: conexión de base de datos fallida: ' . $e->getMessage());
            $result['avisos'][] = 'No se pudo consultar la base de datos. Comprueba la conexión.';
            $result['archivos'] = self::archivosRecientes();
            return $result;
        }

        $queries = [
            'noticias' => "SELECT COUNT(*) FROM ld_ali_noticias WHERE idPais = 2 AND status IN ('1','2','3')",
            'promociones' => "SELECT COUNT(*) FROM ld_ali_promociones WHERE status IN ('1','2','3')",
            'banners' => "SELECT COUNT(*) FROM ld_ali_banner WHERE pais = 2 AND status IN ('1','2')",
            'usuarios' => "SELECT COUNT(*) FROM ld_ali_usuarios WHERE rol <> 10 AND status IN ('0','1')",
        ];
        foreach ($queries as $name => $sql) {
            try {
                $result['totales'][$name] = (int)$db->query($sql)->fetchColumn();
            } catch (\Throwable $e) {
                error_log('Dashboard Bolivia conteo ' . $name . ': ' . $e->getMessage());
                $result['avisos'][] = 'No se pudo cargar el contador de ' . $name . '.';
            }
        }
        $pending = [
            'borradores' => "SELECT COUNT(*) FROM ld_ali_noticias WHERE idPais = 2 AND status = '2'",
            'programadas' => "SELECT COUNT(*) FROM ld_ali_noticias WHERE idPais = 2 AND status = '3'",
        ];
        foreach ($pending as $name => $sql) {
            try { $result['pendientes'][$name] = (int)$db->query($sql)->fetchColumn(); }
            catch (\Throwable $e) { error_log('Dashboard Bolivia pendientes ' . $name . ': ' . $e->getMessage()); }
        }

        $latest = [
            'noticias' => "SELECT id, titulo, slug, idIdioma, fch_publicacion, status FROM ld_ali_noticias WHERE idPais = 2 AND status IN ('1','2','3') ORDER BY fch_publicacion DESC, id DESC LIMIT 5",
            'promociones' => "SELECT id, titulo, slug, fch_publicacion, status FROM ld_ali_promociones WHERE status IN ('1','2','3') ORDER BY fch_publicacion DESC, id DESC LIMIT 5",
            'banners' => "SELECT id, titulo, idioma, imagen_web, imagen_mobile, status FROM ld_ali_banner WHERE pais = 2 AND status IN ('1','2') ORDER BY id DESC LIMIT 5",
        ];
        foreach ($latest as $name => $sql) {
            try { $result[$name] = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC); }
            catch (\Throwable $e) {
                error_log('Dashboard Bolivia últimos ' . $name . ': ' . $e->getMessage());
                $result['avisos'][] = 'No se pudo cargar la lista de ' . $name . '.';
            }
        }
        $result['archivos'] = self::archivosRecientes();
        return $result;
    }

    /** Muestra solo archivos recientes sin acceder a S3 ni recorrer el sistema completo. */
    private static function archivosRecientes(): array
    {
        $root = dirname(__DIR__, 2) . '/public';
        $directories = [$root . '/media', $root . '/s3/media'];
        $items = [];
        foreach ($directories as $directory) {
            if (!is_dir($directory) || !is_readable($directory)) continue;
            try {
                $iterator = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS)
                );
                $count = 0;
                foreach ($iterator as $file) {
                    if (++$count > 2000) break;
                    if (!$file->isFile() || $file->isLink()) continue;
                    $path = $file->getPathname();
                    $relative = ltrim(substr($path, strlen($root)), '/');
                    $items[] = [
                        'nombre' => $file->getFilename(),
                        'fecha' => (int)$file->getMTime(),
                        'url' => rtrim(URL_PATH, '/') . '/' . implode('/', array_map('rawurlencode', explode('/', str_replace(DIRECTORY_SEPARATOR, '/', $relative))))
                    ];
                    if (count($items) > 200) {
                        usort($items, static fn ($a, $b) => $b['fecha'] <=> $a['fecha']);
                        $items = array_slice($items, 0, 30);
                    }
                }
            } catch (\Throwable $e) {
                error_log('Dashboard Bolivia archivos: ' . $e->getMessage());
            }
        }
        usort($items, static fn ($a, $b) => $b['fecha'] <=> $a['fecha']);
        return array_slice($items, 0, 5);
    }
}
