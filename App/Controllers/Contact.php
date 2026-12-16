<?php

namespace App\Controllers;

use App\Seo;
use \Core\View;


/**
 * Home controller
 *
 * PHP version 7.0
 */
class Contact extends \Core\Controller
{
    private $titleSeo;
    private $descSeo;
    private $imageSeo;

    public function __construct($route_params)
    {
        parent::__construct($route_params);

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

        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contact/index.php');
        View::render('footer.php');
    }
    public function ContactformAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contact/contactus-form.php');
        View::render('footer.php');
    }
    public function frequentquestionsAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contact/frequentquestions.php');
        View::render('footer.php');
    }
    public function clientsAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contact/clients.php');
        View::render('footer.php');
    }
    public function investorsAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contact/investors.php');
        View::render('footer.php');
    }
    public function opportunitiesAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contact/opportunities.php');
        View::render('footer.php');
    }
    public function suppliersAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contact/suppliers.php');
        View::render('footer.php');
    }
    public function locationsAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contact/locations.php');
        View::render('footer.php');
    }
    public function locationsbolAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contact/locations-bol.php');
        View::render('footer.php');
    }
    public function locationsecuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contact/locations-ecu.php');
        View::render('footer.php');
    }



}
