<?php

namespace App\Controllers;

use App\Models\Paginator;
use App\Seo;
use Core\View;

class Promociones extends \Core\Controller
{
    private $promocionesModel;
    private $paginator;
    private $titleSeo;
    private $descSeo;
    private $imageSeo;

    public function __construct($route_params)
    {
        parent::__construct($route_params);

        $this->promocionesModel = new \App\Models\Promociones();
        $this->paginator = new Paginator(PAGINACION, 'p');

        $seo = Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']];

        $this->titleSeo = $seo['title'];
        $this->descSeo = $seo['desc'];
        $this->imageSeo = empty($seo['image'])
            ? SHARE_IMAGEN_DEFAULT
            : $seo['image'];
    }

    public function indexAction()
    {
        $tres_promociones = $this->promocionesModel->getLastPromoTres();

        $page = filter_input(
            INPUT_GET,
            'p',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        $total = $this->promocionesModel->getAllNewsCount();

        $result_promo = $this->promocionesModel->getAllpromo(
            $this->paginator->get_limit()
        );

        $paginator = $this->paginator;
        $paginator->set_total($total);

        if ($page !== false && $page !== null) {
            $this->titleSeo .= ' - Página ' . $page;
        }

        View::render('header.php', [
            'titleSeo' => $this->titleSeo,
            'descSeo' => $this->descSeo,
            'imageSeo' => $this->imageSeo,
        ]);

        View::render(
            'Promociones/index.php',
            compact('tres_promociones', 'result_promo', 'paginator')
        );

        View::render('footer.php');
    }

    public function detalleAction()
    {
        $slug = $this->route_params['slug'];
        $promociones = $this->promocionesModel->getBySlug($slug);

        if ($promociones) {
            $promodesc = empty($promociones['desc_corta'])
                ? 'Últimas noticias'
                : $promociones['desc_corta'];

            View::render('header.php', [
                'titleSeo' => "{$promociones['titulo']} | Alicorp",
                'descSeo' => "{$promodesc} | Alicorp",
                'imageSeo' => $this->imageSeo,
            ]);

            View::render(
                'Promociones/detalle.php',
                compact('promociones')
            );

            View::render('footer.php');

            return;
        }

        View::renderTemplate('404.html');
    }
}