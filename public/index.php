<?php
/**
 * Front controller
 *
 * PHP version 7.0
 */

/**
 * Composer
 */
require dirname(__DIR__) . '/vendor/autoload.php';
define('APP_BOOTSTRAP', true);
require_once 'config.php';


/**
 * Error and Exception handling
 */
error_reporting(E_ALL);
set_error_handler('Core\Error::errorHandler');
set_exception_handler('Core\Error::exceptionHandler');

define("URL_PATH", rtrim(CONFIG[ENVIRONMENT]['url'], '/'));

$storageConfig = CONFIG[ENVIRONMENT]['storage'];
$storagePublicUrl = rtrim($storageConfig['public_url'], '/');
if (!preg_match('/^https?:\/\//i', $storagePublicUrl)) {
    $storagePublicUrl = URL_PATH . '/' . ltrim($storagePublicUrl, '/');
}

define("URL_STORAGE", $storagePublicUrl);
define("URL_MEDIA", URL_STORAGE . '/media');
define("STORAGE_PATH", __DIR__ . '/' . trim($storageConfig['public_path'], '/'));
define("PUBLIC_PATH", __DIR__);

/**
 * Convierte referencias antiguas del CDN/S3 de Alicorp a la nueva URL local.
 * Las URLs externas que no pertenecen a esos buckets se mantienen sin cambios.
 */
function resolve_public_file_url($reference)
{
    $reference = trim((string)$reference);
    if ($reference === '') {
        return '';
    }

    $parsed = parse_url($reference);
    $host = isset($parsed['host']) ? strtolower($parsed['host']) : '';
    $s3Hosts = [
        'cdn-alicorp-2024.s3.amazonaws.com',
        'cdn-alicorp.s3.amazonaws.com',
        'cdn-alicorp.s3.us-east-1.amazonaws.com',
    ];

    if ($host !== '' && in_array($host, $s3Hosts, true)) {
        $path = isset($parsed['path']) ? ltrim($parsed['path'], '/') : '';
        return rtrim(URL_STORAGE, '/') . '/' . $path;
    }

    if (preg_match('/^https?:\/\//i', $reference)) {
        return $reference;
    }

    return rtrim(URL_PATH, '/') . '/' . ltrim($reference, '/');
}

/**
 * Devuelve la ruta física local de una referencia pública cuando corresponde.
 * Para URLs externas devuelve null.
 */
/**
 * Resuelve imágenes y archivos cuyos campos históricos guardan rutas relativas
 * respecto de la carpeta media del antiguo bucket.
 */
function resolve_media_file_url($reference)
{
    $reference = trim((string)$reference);
    if ($reference === '') {
        return '';
    }

    if (preg_match('/^https?:\/\//i', $reference)) {
        return resolve_public_file_url($reference);
    }

    $relative = ltrim($reference, '/');
    if (strpos($relative, 'media/') === 0 || strpos($relative, 'cdn-alicorp/') === 0) {
        return rtrim(URL_STORAGE, '/') . '/' . $relative;
    }

    if (strpos($relative, 's3/') === 0) {
        return rtrim(URL_PATH, '/') . '/' . $relative;
    }

    return rtrim(URL_MEDIA, '/') . '/' . $relative;
}

function resolve_public_file_path($reference)
{
    $reference = trim((string)$reference);
    if ($reference === '') {
        return null;
    }

    $parsed = parse_url($reference);
    $host = isset($parsed['host']) ? strtolower($parsed['host']) : '';
    $s3Hosts = [
        'cdn-alicorp-2024.s3.amazonaws.com',
        'cdn-alicorp.s3.amazonaws.com',
        'cdn-alicorp.s3.us-east-1.amazonaws.com',
    ];

    if ($host !== '' && in_array($host, $s3Hosts, true)) {
        $path = isset($parsed['path']) ? rawurldecode(ltrim($parsed['path'], '/')) : '';
        return rtrim(STORAGE_PATH, '/\\') . DIRECTORY_SEPARATOR
            . str_replace('/', DIRECTORY_SEPARATOR, $path);
    }

    if (preg_match('/^https?:\/\//i', $reference)) {
        return null;
    }

    $relative = ltrim(rawurldecode($reference), '/');
    return rtrim(PUBLIC_PATH, '/\\') . DIRECTORY_SEPARATOR
        . str_replace('/', DIRECTORY_SEPARATOR, $relative);
}

function resolve_media_file_path($reference)
{
    $reference = trim((string)$reference);
    if ($reference === '') {
        return null;
    }

    $parsed = parse_url($reference);
    $host = isset($parsed['host']) ? strtolower($parsed['host']) : '';
    $localHost = parse_url(URL_PATH, PHP_URL_HOST);
    $localHost = $localHost ? strtolower($localHost) : '';

    if ($host !== '' && $host === $localHost) {
        $path = isset($parsed['path']) ? rawurldecode(ltrim($parsed['path'], '/')) : '';
        if (strpos($path, 's3/') === 0) {
            return rtrim(PUBLIC_PATH, '/\\') . DIRECTORY_SEPARATOR
                . str_replace('/', DIRECTORY_SEPARATOR, $path);
        }
    }

    if (preg_match('/^https?:\/\//i', $reference)) {
        return resolve_public_file_path($reference);
    }

    $relative = ltrim(rawurldecode($reference), '/');
    if (strpos($relative, 's3/') === 0) {
        return rtrim(PUBLIC_PATH, '/\\') . DIRECTORY_SEPARATOR
            . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    }

    if (strpos($relative, 'media/') === 0 || strpos($relative, 'cdn-alicorp/') === 0) {
        return rtrim(STORAGE_PATH, '/\\') . DIRECTORY_SEPARATOR
            . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    }

    return rtrim(STORAGE_PATH, '/\\') . DIRECTORY_SEPARATOR . 'media' . DIRECTORY_SEPARATOR
        . str_replace('/', DIRECTORY_SEPARATOR, $relative);
}

function image_dimensions_attributes($reference, $fallbackWidth = null, $fallbackHeight = null)
{
    static $dimensionsCache = [];

    $cacheKey = (string)$reference;
    if (!array_key_exists($cacheKey, $dimensionsCache)) {
        $dimensionsCache[$cacheKey] = null;
        $path = resolve_media_file_path($reference);

        if (($path === null || !is_file($path))) {
            $path = resolve_public_file_path($reference);
        }

        if ($path !== null && is_file($path)) {
            $size = @getimagesize($path);
            if (is_array($size) && !empty($size[0]) && !empty($size[1])) {
                $dimensionsCache[$cacheKey] = [(int)$size[0], (int)$size[1]];
            }
        }
    }

    $dimensions = $dimensionsCache[$cacheKey];
    if ($dimensions === null && $fallbackWidth !== null && $fallbackHeight !== null) {
        $dimensions = [(int)$fallbackWidth, (int)$fallbackHeight];
    }

    if ($dimensions === null) {
        return '';
    }

    return ' width="' . $dimensions[0] . '" height="' . $dimensions[1] . '"';
}

function image_performance_attributes($reference, $isPriority = false, $fallbackWidth = null, $fallbackHeight = null)
{
    $attributes = image_dimensions_attributes($reference, $fallbackWidth, $fallbackHeight);
    $attributes .= $isPriority ? ' loading="eager" fetchpriority="high"' : ' loading="lazy"';

    return $attributes . ' decoding="async"';
}

$uri = (php_sapi_name() !== 'cli') ? ($_SERVER['REQUEST_URI'] ?? '') : '';
if (strlen($uri) > 1 && substr(parse_url($uri, PHP_URL_PATH) ?? '', -1) === '/') {
    $path = rtrim(parse_url($uri, PHP_URL_PATH) ?? '/', '/');
    $query = parse_url($uri, PHP_URL_QUERY);
    $location = rtrim(URL_PATH, '/') . $path;

    if ($query !== null && $query !== '') {
        $location .= '?' . $query;
    }
    // Solo para depuración en entornos de desarrollo
    if (defined('DEBUG') && DEBUG) {
        debug_to_console("Inicio");
        debug_to_console($uri);
        debug_to_console($path);
        debug_to_console($location);
        debug_to_console("Fin");
    }
    header('HTTP/1.1 301 Moved Permanently');
    header('Location: ' . $location);
    exit;
}

function debug_to_console($data) {
    if (is_array($data)) {
        $data = json_encode($data);
    } else {
        $data = json_encode((string)$data);
    }
    $escapedData = json_encode($data);
    echo "<script>console.log('Debug Alicorp: ' + $escapedData);</script>";
}


const EMAIL_FROM_USER = 'Alicorp <noreply@alicorp.com.pe>';
define('EMAIL_TO_USER', array_values(array_filter(array_map('trim', explode(',', getenv('BO_CONTACT_EMAILS') ?: '')))));
const EMAIL_ASUNTO_CC = 'FORMULARIO CONTACTO ALICORP BOLIVIA';
const EMAIL_ASUNTO_CC_BOL = 'FORMULARIO CONTACTO ALICORP BOLIVIA';
const EMAIL_ASUNTO_CC_ECU = 'FORMULARIO CONTACTO ALICORP ECUADOR';

const SHARE_IMAGEN_DEFAULT = URL_PATH . '/images/share.png';
const FB_APP_ID = '1507633757300354';
const DOMINIO_MARCA = 'alicorp.com.pe';
define('KEY_MAILGUN', getenv('BO_MAILGUN') ?: '');

const KEY_WEB_RECAPCHA ='6LdoxKEqAAAAAMFN-hlS_UE3gG0xUgJM2Ei8l3Jt';
const KEY_SECRET_RECAPCHA ='6LdoxKEqAAAAAElELh-t-2Plfo1y1cdMpfOoXx9r';
const PAGINACION = 15;
const PAGINACION_ADMIN = 20;


/**
 * Routing
 */
$router = new Core\Router();

// Alicorp Bolivia: rutas publicas ES y EN, sin prefijo de pais.
$router->add('sitemap.xml', ['controller' => 'Helper', 'action' => 'sitemap']);
$router->add('', ['controller' => 'Helper', 'action' => 'redirect', 'path' => 'es']);
// Las URLs antiguas se redirigen permanentemente a la ruta canonica.
// Mantener antes de la ruta dinamica del administrador.
$router->add('es', ['controller' => 'Inicio', 'action' => 'indexbol']);
$router->add('es/nosotros', ['controller' => 'Inicio', 'action' => 'nosotrosbol']);
$router->add('es/productos/consumo-masivo', ['controller' => 'Inicio', 'action' => 'consumoMasivoBo']);
$router->add('es/noticias', ['controller' => 'Noticias', 'action' => 'index','idPais' => '2']);
$router->add('es/noticias/{slug:[\w.-]+}', ['controller' => 'Noticias', 'action' => 'detalle','idPais' => '2']);
$router->add('es/clientes-y-proveedores', ['controller' => 'Inicio', 'action' => 'clientesProveedoresBo']);
$router->add('es/productos/alicorp-b2b', ['controller' => 'Inicio', 'action' => 'alicorpBo']);
$router->add('ajax-contacto', ['controller' => 'Contacto', 'action' => 'ajaxcontacto']);
$router->add('es/contacto', ['controller' => 'Contacto', 'action' => 'contactoBo']);
$router->add('es/contacto/contacto-formulario', ['controller' => 'Contacto', 'action' => 'formularioBo']);
$router->add('es/contacto/contacto-preguntasfrecuentes', ['controller' => 'Contacto', 'action' => 'preguntasfrecuentesBo']);
$router->add('es/contacto/contacto-preguntasfrecuentes-oportunidades', ['controller' => 'Contacto', 'action' => 'oportunidadesbol']);
$router->add('es/contacto/contacto-preguntasfrecuentes-clientes', ['controller' => 'Contacto', 'action' => 'clientesbol']);
$router->add('es/contacto/contacto-preguntasfrecuentes-proveedores', ['controller' => 'Contacto', 'action' => 'proveedoresbol']);
$router->add('es/contacto/contacto-preguntasfrecuentes-inversionistas', ['controller' => 'Contacto', 'action' => 'inversionistasbol']);
$router->add('es/contacto/contacto-ubicaciones', ['controller' => 'Contacto', 'action' => 'ubicacionesBo']);
$router->add('es/sostenibilidad', ['controller' => 'Inicio', 'action' => 'sostenibilidadBol']);

$router->add('en', ['controller' => 'Home', 'action' => 'indexbolen']);
$router->add('en/clients-and-suppliers', ['controller' => 'Home', 'action' => 'suppliersbol']);
$router->add('en/contactus', ['controller' => 'Contact', 'action' => 'index']);
$router->add('en/contactus/contactus-formulario', ['controller' => 'Contact', 'action' => 'Contactform']);
$router->add('en/contactus/contactus-frequentquestions', ['controller' => 'Contact', 'action' => 'frequentquestions']);
$router->add('en/contactus/contactus-frequentquestions-clients', ['controller' => 'Contact', 'action' => 'clients']);
$router->add('en/contactus/contactus-frequentquestions-investors', ['controller' => 'Contact', 'action' => 'investors']);
$router->add('en/contactus/contactus-frequentquestions-opportunities', ['controller' => 'Contact', 'action' => 'opportunities']);
$router->add('en/contactus/contactus-frequentquestions-suppliers', ['controller' => 'Contact', 'action' => 'suppliers']);
$router->add('en/contactus/contactus-locations', ['controller' => 'Contact', 'action' => 'locationsbol']);
$router->add('en/about-us', ['controller' => 'Home', 'action' => 'aboutbol']);
$router->add('en/products/alicorp-b2b', ['controller' => 'Home', 'action' => 'alicorpb2bbol']);
$router->add('en/products/consumer-goods', ['controller' => 'Home', 'action' => 'consumergoodsbol']);
$router->add('en/sustainability', ['controller' => 'Home', 'action' => 'sustainabilitybol']);
$router->add('en/news', ['controller' => 'News', 'action' => 'index','idPais' => '2']);
$router->add('en/news/{slug:[\w.-]+}', ['controller' => 'News', 'action' => 'detalle','idPais' => '2']);

//Router Control
$router->add('al-control', ['controller' => 'Login', 'action' => 'login']);
$router->add('al-control/dashboard', ['controller' => 'Control', 'action' => 'dashboard']);
$router->add('al-control/salir', ['controller' => 'Control', 'action' => 'salir']);
$router->add('al-control/noticias', ['controller' => 'Control', 'action' => 'noticias']);
$router->add('al-control/noticias-agregar', ['controller' => 'Control', 'action' => 'noticiasNew']);
$router->add('al-control/ajax-noticia-slug', ['controller' => 'Control', 'action' => 'ajaxslugnoticias']);
$router->add('al-control/ajax-noticia-traductor', ['controller' => 'Control', 'action' => 'ajaxslugnoticiastraductor']);
$router->add('al-control/noticias-eliminar/{id:[\w.-]+}', ['controller' => 'Control', 'action' => 'noticiasDelete']);
$router->add('al-control/noticias/{id:[\w.-]+}', ['controller' => 'Control', 'action' => 'noticiasUpdate']);
$router->add('al-control/noticias-duplicar/{id:[\w.-]+}', ['controller' => 'Control', 'action' => 'noticiasDuplicate']);
// Ruta publica de promociones Bolivia (detalle y listado).
$router->add('es/promociones', ['controller' => 'PromocionesBolivia', 'action' => 'index']);
$router->add('es/promociones/{slug:[\w.-]+}', ['controller' => 'PromocionesBolivia', 'action' => 'detalle']);
$router->add('al-control/promociones', ['controller' => 'Control', 'action' => 'promociones']);
$router->add('al-control/promociones-agregar', ['controller' => 'Control', 'action' => 'promocionesAgregar']);
$router->add('al-control/promociones-eliminar/{id:[\w.-]+}', ['controller' => 'Control', 'action' => 'promocionesDelete']);
$router->add('al-control/promociones/{id:[\w.-]+}', ['controller' => 'Control', 'action' => 'promocionesUpdate']);
$router->add('al-control/banner', ['controller' => 'Control', 'action' => 'banner']);
$router->add('al-control/banner-agregar', ['controller' => 'Control', 'action' => 'bannerAgregar']);
$router->add('al-control/banner-eliminar/{id:[\w.-]+}', ['controller' => 'Control', 'action' => 'bannerDelete']);
$router->add('al-control/banner-duplicar/{id:[\w.-]+}', ['controller' => 'Control', 'action' => 'bannerDuplicate']);
$router->add('al-control/banner/{id:[\w.-]+}', ['controller' => 'Control', 'action' => 'bannerUpdate']);
$router->add('al-control/usuarios-listado', ['controller' => 'Control', 'action' => 'usuariolistado']);
$router->add('al-control/usuarios-agregar', ['controller' => 'Control', 'action' => 'usuarioagregar']);
$router->add('al-control/usuarios-editar/{id:[\w.-]+}', ['controller' => 'Control', 'action' => 'usuarioseditar']);
$router->add('al-control/usuarios-eliminar/{id:[\w.-]+}', ['controller' => 'Control', 'action' => 'usuarioDelete']);
$router->add('al-control/archivos-subir', ['controller' => 'Control', 'action' => 'subir']);
$router->add('al-control/archivos-listado', ['controller' => 'Control', 'action' => 'listFiles']);
$router->add('al-control/archivos-locales-subir', ['controller' => 'Control', 'action' => 'subirlocales']);
$router->add('al-control/archivos-locales-listado', ['controller' => 'Control', 'action' => 'listalocales']);

$router->add('al-control/document-inversionista', ['controller' => 'Control', 'action' => 'documentinversionista']);
$router->add('al-control/document-inversionista-agregar', ['controller' => 'Control', 'action' => 'documentInversionistaAgregar']);
$router->add('al-control/document-inversionista-eliminar/{id:[\w.-]+}', ['controller' => 'Control', 'action' => 'documentInversionistaDelete']);
$router->add('al-control/document-inversionista/{id:[\w.-]+}', ['controller' => 'Control', 'action' => 'documentInversionistaUpdate']);
$router->add('al-control/document-inversionista-ubicaciones/{id:[\w.-]+}', ['controller' => 'Control', 'action' => 'ubicacioninversionista']);
$router->add('al-control/document-inversionista-guardar-orden-ejecutivo', ['controller' => 'Control', 'action' => 'guardarOrdenEjecutivo']);
$router->add('al-control/document-inversionista-guardar-orden', ['controller' => 'Control', 'action' => 'guardarOrdenInversionista']);
$router->add('al-control/documentacion', ['controller' => 'Control', 'action' => 'documentacion']);
$router->add('al-control/documentacion-ubicaciones/{id:[\w.-]+}', ['controller' => 'Control', 'action' => 'ubicaciondocumentacion']);
$router->add('al-control/deploys', ['controller' => 'Control', 'action' => 'deploys']);
$router->add('al-control/deploys/ajax-staging', ['controller' => 'Control', 'action' => 'ajaxStaging']);
$router->add('al-control/deploys/ajax-production', ['controller' => 'Control', 'action' => 'ajaxProduction']);



// Deshabilitado: impedir acceso publico dinamico a acciones heredadas de otros paises.
// $router->add('{controller}/{action}');

$sapi_type = php_sapi_name();

if(substr($sapi_type, 0, 3) == 'cli' || empty($_SERVER['REMOTE_ADDR'])) {

    $router->add('programacion-cron', ['controller' => 'Cron', 'action' => 'activarProgramadas']);

    $_SERVER['QUERY_STRING'] = $_SERVER['argv'][1] ?? '';
    $uri = '/' . ltrim($_SERVER['QUERY_STRING'], '/');
} else {
    $uri = $_SERVER['REQUEST_URI'];
}

// Compatibilidad SEO: rutas historicas del sitio Bolivia.
if (php_sapi_name() !== 'cli' && isset($_SERVER['REQUEST_URI'])) {
    $legacyPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    if (preg_match('~^/bol/(es|en)(/.*)?$~i', $legacyPath, $match)) {
        $destination = '/' . strtolower($match[1]) . ($match[2] ?? '');
        $query = parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
        header('Location: ' . rtrim(URL_PATH, '/') . $destination . ($query ? '?' . $query : ''), true, 301);
        exit;
    }
}
// Este repositorio es exclusivamente de Bolivia.
$lang = preg_match('~^/en(?:/|$)~i', parse_url($uri, PHP_URL_PATH) ?: '') ? 'en' : 'es';
$pais = 'bol';
$country = 'Bolivia';
$idIdioma = ($lang === 'es') ? '1' : '2';
$_SESSION['alicorp']['lang'] = $lang;
$_SESSION['alicorp']['pais'] = $pais;
$_SESSION['alicorp']['country'] = $country;
$_SESSION['alicorp']['idIdioma'] = $idIdioma;


// Resolver la ruta desde REQUEST_URI para funcionar tanto con nginx como Apache.
// QUERY_STRING contiene parámetros (?page=, ?buscar=) y no es una fuente
// confiable de la ruta cuando el proxy no aplica el rewrite de Apache.
if (PHP_SAPI === 'cli') {
    $route = $_SERVER['argv'][1] ?? '';
} else {
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $route = trim(is_string($requestPath) ? $requestPath : '/', '/');
}

$router->dispatch($route);
