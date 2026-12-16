<?php

namespace App\Controllers;

use App\Models\Paginator;
use App\Seo;
use \Core\View;

/**
 * Home controller
 *
 * PHP version 7.0
 */
class Promotions extends \Core\Controller
{
    private $paginator;
    private $titleSeo;
    private $descSeo;
    private $imageSeo;
    public function __construct($route_params)
    {
        parent::__construct($route_params);

        $this->promocionesModel = new \App\Models\Promociones();
        $this->paginator = new paginator(PAGINACION, 'p');
        $this->titleSeo = Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']]['title'];
        $this->descSeo = Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']]['desc'];
        $this->imageSeo = empty(Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']]['image']) ? SHARE_IMAGEN_DEFAULT : Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']]['image'];
    }

    /**
     * Show the index page
     *
     * @return void
     */
    public function indexAction()
    {
        $tres_promociones = $this->promocionesModel->getLastPromoTres();

        if (!empty($_GET['p'])) {
            $p = $_GET['p'];
        }
        $total = $this->promocionesModel->getAllNewsCount();
        $result_promo = $this->promocionesModel->getAllpromo($this->paginator->get_limit());
        $paginator = $this->paginator;
        $paginator->set_total($total);

        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Promotions/index.php',compact('tres_promociones',
        'result_promo','paginator'));
        View::render('footer.php');
    }

    public function detalleAction()
    {
        $slug = $this->route_params['slug'];
        $promociones = $this->promocionesModel->getBySlug($slug);
        if($promociones) {
            View::render('header.php', ['titleSeo' => "{$promociones['titulo']} | Alicorp", 'descSeo' => $this->descSeo, 'imageSeo' => $this->imageSeo]);
            View::render('Promotions/detalle.php', compact('promociones'));
            View::render('footer.php');
        } else {
            View::renderTemplate('404.html');
        }
    }




}
