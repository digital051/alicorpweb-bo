<?php

namespace App\Controllers;

use App\Seo;
use \Core\View;


/**
 * Home controller
 *
 * PHP version 7.0
 */
class Inicio extends \Core\Controller
{
    private $noticiasModel;
    private $bannerModel;
    private $titleSeo;
    private $descSeo;
    private $imageSeo;

    public function __construct($route_params)
    {
        parent::__construct($route_params);

        $this->noticiasModel = new \App\Models\Noticias();
        $this->bannerModel = new \App\Models\Banner();
        $this->titleSeo = empty(Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']]['title']) ? SHARE_IMAGEN_DEFAULT : Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']]['title'];
        $this->descSeo = empty(Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']]['desc']) ? SHARE_IMAGEN_DEFAULT : Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']]['desc'];
        $this->imageSeo = empty(Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']]['image']) ? SHARE_IMAGEN_DEFAULT : Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']]['image'];
    }

    /**
     * Show the index page
     *
     * @return void
     */
    public function indexAction()
    {
        // Este repositorio solo publica Bolivia.
        // Conservamos el alias por compatibilidad, sin consultas a Peru.
        return $this->indexbolAction();
    }

    public function clausulaAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/clausula.php');
        View::render('footer.php');
    }

    public function clientesProveedoresAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/clientes-proveedores.php');
        View::render('footer.php');
    }

    public function consentimientoCookiesAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/consentimiento-cookies.php');
        View::render('footer.php');
    }

    public function consentimientoUsoAdicionalAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/consentimiento-adicional.php');
        View::render('footer.php');
    }

    public function politicasPrivacidadAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/politicas-privacidad.php');
        View::render('footer.php');
    }

    public function nosotrosAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/nosotros.php');
        View::render('footer.php');
    }

    public function consumoMasivoAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/consumo-masivo.php');
        View::render('footer.php');
    }

    public function alicorpAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/alicorp.php');
        View::render('footer.php');
    }

    public function acuiculturaAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/acuicultura.php');
        View::render('footer.php');
    }

    public function sostenibilidadAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/sostenibilidad.php');
        View::render('footer.php');
    }

    public function sostenibilidadReportesAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/sostenibilidad-reportes.php');
        View::render('footer.php');
    }

    public function terminosCondicionesAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/terminos-condiciones.php');
        View::render('footer.php');
    }

    public function declaracionBeneficiarioAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/declaracion-beneficiario.php');
        View::render('footer.php');
    }

    public function consumoMasivoBoAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/consumo-masivo-bo.php');
        View::render('footerbol.php');
    }

    public function consumoMasivoEcuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/consumo-masivo-ecu.php');
        View::render('footerecu.php');
    }

    public function clientesProveedoresBoAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/clientes-proveedores-bo.php');
        View::render('footerbol.php');
    }

    public function clientesProveedoresEcuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/clientes-proveedores-ecu.php');
        View::render('footerecu.php');
    }

    public function alicorpBoAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/alicorp-bo.php');
        View::render('footerbol.php');
    }

    public function alicorpEcuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/alicorp-ecu.php');
        View::render('footerecu.php');
    }

    public function acuiculturaEcuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/acuicultura-ecu.php');
        View::render('footerecu.php');
    }

    public function indexecuAction()
    {
        $result_noticias = $this->noticiasModel->getAllultimosnewsecu();
        $result_banner = $this->bannerModel->getAllultimobannerecu();

        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/indexecu.php',compact('result_noticias','result_banner'));
        View::render('footerecu.php');
    }
    public function indexbolAction()
    {
        $result_noticias = $this->noticiasModel->getAllultimosnewsbol();
        $result_banner = $this->bannerModel->getAllultimobannerbol();

        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/indexbol.php',compact('result_noticias','result_banner'));
        View::render('footerbol.php');
    }

    public function nosotrosecuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/nosotrosecu.php');
        View::render('footerecu.php');
    }

    public function nosotrosbolAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/nosotrosbol.php');
        View::render('footerbol.php');
    }

    public function espinoconsumoMasivoAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/espino-consumo-masivo.php');
        View::render('footer.php');
    }

    public function alicorpb2bAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/alicorpb2b.php');
        View::render('footer.php');
    }

    public function sostenibilidadBolAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/sostenibilidadbol.php');
        View::render('footer.php');
    }

    public function sostenibilidadEcuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/sostenibilidadecu.php');
        View::render('footer.php');
    }

    public function datosPersonalesAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inicio/datos-personales.php');
        View::render('footer.php');
    }

}
