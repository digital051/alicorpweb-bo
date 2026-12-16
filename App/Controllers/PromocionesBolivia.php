<?php
namespace App\Controllers;

use App\Models\Promociones;
use App\Models\Paginator;
use Core\View;

/** Rutas publicas para promociones compartidas mostradas en el sitio de Bolivia. */
class PromocionesBolivia extends \Core\Controller
{
    public function indexAction()
    {
        $model = new Promociones();
        $paginator = new Paginator(PAGINACION, 'p');
        $paginator->set_total($model->getAllNewsCount());
        $result_promo = $model->getAllpromo($paginator->get_limit());
        View::render('header.php', [
            'titleSeo' => 'Promociones | Alicorp Bolivia',
            'descSeo' => 'Promociones y novedades de Alicorp.',
            'imageSeo' => SHARE_IMAGEN_DEFAULT
        ]);
        View::render('Promociones/index.php', compact('result_promo', 'paginator'));
        View::render('footerbol.php');
    }

    public function detalleAction()
    {
        $slug = (string) ($this->route_params['slug'] ?? '');
        $model = new Promociones();
        $promociones = $model->getBySlug($slug);
        if (!$promociones) {
            http_response_code(404);
            View::renderTemplate('404.html');
            return;
        }
        View::render('header.php', [
            'titleSeo' => (string) $promociones['titulo'] . ' | Alicorp Bolivia',
            'descSeo' => (string) ($promociones['desc_corta'] ?? ''),
            'imageSeo' => SHARE_IMAGEN_DEFAULT
        ]);
        View::render('Promociones/detalle.php', compact('promociones'));
        View::render('footerbol.php');
    }
}
