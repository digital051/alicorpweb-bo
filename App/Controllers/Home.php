<?php

namespace App\Controllers;

use App\Seo;
use \Core\View;


/**
 * Home controller
 *
 * PHP version 7.0
 */
class Home extends \Core\Controller
{
    private $titleSeo;
    private $descSeo;
    private $imageSeo;
    private $noticiasModel;
    private $bannerModel;

    public function __construct($route_params)
    {
        parent::__construct($route_params);

        $this->noticiasModel = new \App\Models\Noticias();
        $this->bannerModel = new \App\Models\Banner();
        $this->titleSeo = empty(Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']]['title']) ? SHARE_IMAGEN_DEFAULT : Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']]['title'];
        $this->titleSeo = str_replace('pais', $_SESSION['alicorp']['country'], $this->titleSeo);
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
        return $this->indexbolenAction();
    }
    public function clauseAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/clause.php');
        View::render('footer.php');
    }
    public function suppliersAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/suppliers.php');
        View::render('footer.php');
    }
    public function suppliersbolAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/suppliers-bol.php');
        View::render('footer.php');
    }
    public function suppliersecuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/suppliers-ecu.php');
        View::render('footer.php');
    }
    public function consentAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/consent.php');
        View::render('footer.php');
    }
    public function useconsentAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/useconsent.php');
        View::render('footer.php');
    }
    public function statementAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/statement.php');
        View::render('footer.php');
    }
    public function aboutAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/about.php');
        View::render('footer.php');
    }
    public function aboutbolAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/about-bol.php');
        View::render('footer.php');
    }
    public function aboutecuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/about-ecu.php');
        View::render('footer.php');
    }
    public function sustainabilityAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/sustainability.php');
        View::render('footer.php');
    }
    public function conditionsAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/conditions.php');
        View::render('footer.php');
    }
    public function policiesAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/policies.php');
        View::render('footer.php');
    }
    public function aquacultureAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/aquaculture.php');
        View::render('footer.php');
    }
    public function aquacultureecuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/aquaculture-ecu.php');
        View::render('footer.php');
    }
    public function alicorpb2bAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/alicorpb2b.php');
        View::render('footer.php');
    }
    public function consumergoodsAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/consumergoods.php');
        View::render('footer.php');
    }
    public function consumergoodsbolAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/consumergoods-bol.php');
        View::render('footer.php');
    }
    public function consumergoodsecuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/consumergoods-ecu.php');
        View::render('footer.php');
    }
    public function alicorpb2bbolAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/alicorpb2b-bol.php');
        View::render('footer.php');
    }
    public function espinob2bAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/espinob2b.php');
        View::render('footer.php');
    }
    public function espinogoodsAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/espinogoods.php');
        View::render('footer.php');
    }


    public function indexecuenAction()
    {
        $result_noticias = $this->noticiasModel->getAllultimosnewsEnEcu();
        $result_banner = $this->bannerModel->getAllUltimoBannerEcuEn();

        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/indexecu.php',compact('result_noticias','result_banner'));
        View::render('footer.php');
    }
    public function indexbolenAction()
    {
        $result_noticias = $this->noticiasModel->getAllultimosnewsEnBol();
        $result_banner = $this->bannerModel->getAllUltimoBannerBolEn();

        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/indexbol.php',compact('result_noticias','result_banner'));
        View::render('footer.php');
    }

    public function sustainabilitybolAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/sustainabilitybol.php');
        View::render('footer.php');
    }

    public function sustainabilityecuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Home/sustainabilityecu.php');
        View::render('footer.php');
    }



}
