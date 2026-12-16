<?php

namespace App\Controllers;

use App\Seo;
use \Core\View;


/**
 * Home controller
 *
 * PHP version 7.0
 */
class Investors extends \Core\Controller
{
    private $titleSeo;
    private $descSeo;
    private $imageSeo;
    private $noticiasModel;
    private $bannerModel;
    private $inversionistaModel;

    public function __construct($route_params)
    {
        parent::__construct($route_params);

        $this->noticiasModel = new \App\Models\Noticias();
        $this->bannerModel = new \App\Models\Banner();
        $this->inversionistaModel = new \App\Models\InversiontDocu();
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
        //AlicorC1
        $datawebrc1 = file_get_contents("https://contenidos.valorfuturo.com/contenidos_vf/proyectos/clientes/alicorp/dato.asp?nemo=ALICORC1");
        $xml = simplexml_load_string($datawebrc1);
        //AlicoRI1
        $datawebri1 = file_get_contents("https://contenidos.valorfuturo.com/contenidos_vf/proyectos/clientes/alicorp/dato.asp?nemo=ALICORI1");
        $xml2 = simplexml_load_string($datawebri1);

        $data = [
            'nemotecnico' => $xml->nemotecnico,
            'fecha' => $xml->fecha,
            'ultima' => $xml->ultima,
            'anterior' => $xml->anterior,
            'var_porcentaje' => $xml->var_porcentaje,
            'compra' => $xml->compra,
            'venta' => $xml->venta,
            'maximo' => $xml->maximo,
            'minimo' => $xml->minimo,
            'monto' => $xml->monto,
            'cantidad' => $xml->cantidad,
        ];

        $datacori1 = [
            'nemotecnico' => $xml2->nemotecnico,
            'fecha' => $xml2->fecha,
            'ultima' => $xml2->ultima,
            'anterior' => $xml2->anterior,
            'var_porcentaje' => $xml2->var_porcentaje,
            'compra' => $xml2->compra,
            'venta' => $xml2->venta,
            'maximo' => $xml2->maximo,
            'minimo' => $xml2->minimo,
            'monto' => $xml2->monto,
            'cantidad' => $xml2->cantidad,
        ];

        $cate = 'kits';
        $idioma='ingles';
        $total = $this->inversionistaModel->getDatosDocument($cate,$idioma);

        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Investors/index.php',['data'=>$data,'datacori1'=>$datacori1,'total'=>$total]);
//        View::render('Investors/index.php',['total'=>$total]);
        View::render('footer.php');
    }

    public function analystsAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Investors/analysts-coverage.php');
        View::render('footer.php');
    }
    public function committeesAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Investors/committees.php');
        View::render('footer.php');
    }
    public function boardofdirectorsAction()
    {
        $cate = 'directorio';
        $idioma='ingles';
        $total = $this->inversionistaModel->getDatosDocument($cate,$idioma);
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Investors/board-of-directors.php',compact('total'));
        View::render('footer.php');
    }
    public function documentsAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Investors/documents.php');
        View::render('footer.php');
    }
    public function documentsotherAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Investors/documents-other.php');
        View::render('footer.php');
    }
    public function documentspoliciesAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Investors/documents-policies.php');
        View::render('footer.php');
    }
    public function documentsproceduresAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Investors/documents-procedures.php');
        View::render('footer.php');
    }
    public function documentsregulationsAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Investors/documents-regulations.php');
        View::render('footer.php');
    }
    public function executivesAction()
    {
        $cate = 'ejecutivo';
        $idioma='ingles';
        $total = $this->inversionistaModel->getDatosDocument($cate,$idioma);
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Investors/executives.php',compact('total'));
        View::render('footer.php');
    }
    public function corporategovernanceAction()
    {
        $show_chart_js = true;
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Investors/corporate-governance.php');
        View::render('footer.php',['show_chart_js' =>$show_chart_js]);
    }
    public function stockinformationAction()
    {
        $cate = 'estados';
        $catedos = 'conferencia';
        $idioma='ingles';
        $estados = $this->inversionistaModel->getDatosDocument($cate,$idioma);
        $conferencias = $this->inversionistaModel->getDatosDocument($catedos,$idioma);

        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Investors/stock-information.php',compact('estados','conferencias'));
        View::render('footer.php');
    }
    public function shareholdersmeetingsAction()
    {
        $cate = 'acuerdos';
        $catedos = 'convocatoria';
        $idioma='ingles';
        $acuerdo = $this->inversionistaModel->getDatosDocument($cate,$idioma);
        $convoca = $this->inversionistaModel->getDatosDocument($catedos,$idioma);
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Investors/shareholders-meetings.php',compact('acuerdo','convoca'));
        View::render('footer.php');
    }
    public function annualreportAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Investors/annual-report.php');
        View::render('footer.php');
    }
    public function frequentquestionsAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Investors/frequent-questions.php');
        View::render('footer.php');
    }
    public function presentationsAction()
    {
        $cate = 'presentaciones';
        $idioma='ingles';
        $total = $this->inversionistaModel->getDatosDocument($cate,$idioma);
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Investors/presentations.php',compact('total'));
        View::render('footer.php');
    }
    public function integratedreport2023Action()
    {
        View::render('Investors/integrated-report-2023.php');
    }

    public function integratedreport2024Action()
    {
        View::render('Investors/integrated-report-2024.php');
    }

    public function integratedreport2025Action()
    {
        View::render('Investors/integrated-report-2025.php');
    }


    public function significanteventsAction()
    {
        //AlicorC1
        $datawebrc1 = file_get_contents("https://contenidos.valorfuturo.com/contenidos_vf/proyectos/clientes/alicorp/himportancia.asp?nemo=ALICORC1");

        // Convertir a UTF-8
        $datawebrc1 = mb_convert_encoding($datawebrc1, 'UTF-8', mb_detect_encoding($datawebrc1, 'UTF-8, ISO-8859-1, WINDOWS-1252', true));

        $xml = simplexml_load_string($datawebrc1);

        if ($xml === false) {
            die("Error al cargar XML");
        }

        // Inicializar array para organizar los datos por año y mes
        $noticias = [];

        foreach ($xml->dato as $dato) {
            $fecha = (string) $dato->fecha; // Formato: 25-01-2025
            $titulo = (string) $dato->titulo;
            $archivo = (string) $dato->archivo;

            // Extraer año y mes
            $fecha_parts = explode('-', $fecha);
            if (count($fecha_parts) < 3) {
                continue; // Saltar si la fecha no es válida
            }

            $anio = $fecha_parts[2]; // Año
            $mes = (int) $fecha_parts[1]; // Mes como número

            // Crear la estructura de datos agrupada
            if (!isset($noticias[$anio])) {
                $noticias[$anio] = [];
            }
            if (!isset($noticias[$anio][$mes])) {
                $noticias[$anio][$mes] = [];
            }

            $noticias[$anio][$mes][] = [
                'fecha' => $fecha,
                'titulo' => $titulo,
                'archivo' => $archivo
            ];
        }


        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Investors/significantevents.php',compact('noticias'));
        View::render('footer.php');
    }


}
