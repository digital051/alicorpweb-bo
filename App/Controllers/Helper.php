<?php

namespace App\Controllers;

use \Core\View;

/**
 * Home controller
 *
 * PHP version 7.0
 */
class Helper extends \Core\Controller
{

    /**
     * Show the index page
     *
     * @return void
     */
    public function redirectAction()
    {

        $path = $this->route_params['path'];
        $url = URL_PATH . '/'. $path;

        header('Location: '. $url, TRUE, 301);
        exit();
    }

    public static function obtenerRutaAlternativa(string $uri, string $lang): string
    {
        // Alternancia segura y aislada de Bolivia; se dirige al inicio del otro idioma.
        return URL_PATH . (($lang === 'es') ? '/en' : '/es');
    }
    public function sitemapAction()
    {
        header('Content-Type: application/xml; charset=utf-8');
        $paths = ['es','es/nosotros','es/productos/consumo-masivo','es/productos/alicorp-b2b','es/sostenibilidad','es/noticias','es/clientes-y-proveedores','es/contacto','en','en/about-us','en/products/consumer-goods','en/products/alicorp-b2b','en/sustainability','en/news','en/clients-and-suppliers','en/contactus'];
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">";
        foreach ($paths as $path) { echo '<url><loc>' . htmlspecialchars(URL_PATH . '/' . $path, ENT_XML1, 'UTF-8') . '</loc></url>'; }
        echo '</urlset>'; exit;
    }
}
