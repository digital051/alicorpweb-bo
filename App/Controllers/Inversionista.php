<?php

namespace App\Controllers;

use App\Seo;
use \Core\View;

/**
 * Home controller
 *
 * PHP version 7.0
 */
class Inversionista extends \Core\Controller
{
    private $titleSeo;
    private $descSeo;
    private $imageSeo;
    private $inversionistaModel;
    public function __construct($route_params)
    {
        parent::__construct($route_params);

        $this->inversionistaModel = new \App\Models\InversiontDocu();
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
        $idioma='espaniol';
        $total = $this->inversionistaModel->getDatosDocument($cate,$idioma);



        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inversionista/index.php',['data'=>$data,'datacori1'=>$datacori1,'total'=>$total]);
//        View::render('Inversionista/index.php',['total'=>$total]);
        View::render('footer.php');
    }

    public function accionesAction()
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



        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inversionista/acciones.php',['data'=>$data,'datacori1'=>$datacori1]);
        View::render('footer.php');
    }

    public function analistasAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inversionista/analistas.php');
        View::render('footer.php');
    }

    public function comitesAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inversionista/comites.php');
        View::render('footer.php');
    }

    public function directorioAction()
    {
        $cate = 'directorio';
        $idioma='espaniol';
        $total = $this->inversionistaModel->getDatosDocument($cate,$idioma);

        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inversionista/directorio.php',compact('total'));
        View::render('footer.php');
    }

    public function documentacionAction()
    {
        $cate = 'documento';
        $idioma='espaniol';
        $total = $this->inversionistaModel->getDatosDocument($cate,$idioma);
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inversionista/documentacion.php',compact('total'));
        View::render('footer.php');
    }

    public function politicasAction()
    {
        $cate = 'politicas';
        $idioma='espaniol';
        $total = $this->inversionistaModel->getDatosDocument($cate,$idioma);
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inversionista/politicas.php',compact('total'));
        View::render('footer.php');
    }

    public function procedimientosAction()
    {
        $cate = 'procedimientos';
        $idioma='espaniol';
        $total = $this->inversionistaModel->getDatosDocument($cate,$idioma);
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inversionista/procedimientos.php',compact('total'));
        View::render('footer.php');
    }

    public function reglamentosAction()
    {
        $cate = 'reglamentos';
        $idioma='espaniol';
        $total = $this->inversionistaModel->getDatosDocument($cate,$idioma);
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inversionista/reglamentos.php',compact('total'));
        View::render('footer.php');
    }
    public function otrosAction()
    {
        $cate = 'otros';
        $idioma='espaniol';
        $total = $this->inversionistaModel->getDatosDocument($cate,$idioma);
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inversionista/otros.php',compact('total'));
        View::render('footer.php');
    }
    public function ejecutivosAction()
    {
        $cate = 'ejecutivo';
        $idioma='espaniol';
        $total = $this->inversionistaModel->getDatosDocument($cate,$idioma);
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inversionista/ejecutivos.php',compact('total'));
        View::render('footer.php');
    }
    public function gobiernoAction()
    {
        $show_chart_js = true;
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inversionista/gobierno.php');
        View::render('footer.php',['show_chart_js' =>$show_chart_js]);
    }
    public function informacionAction()
    {
        $cate = 'estados';
        $catedos = 'conferencia';
        $idioma='espaniol';
        $estados = $this->inversionistaModel->getDatosDocument($cate,$idioma);
        $conferencias = $this->inversionistaModel->getDatosDocument($catedos,$idioma);

        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inversionista/informacion.php',compact('estados','conferencias'));
        View::render('footer.php');
    }
    public function juntaAction()
    {
        $cate = 'acuerdos';
        $catedos = 'convocatoria';
        $idioma='espaniol';
        $acuerdo = $this->inversionistaModel->getDatosDocument($cate,$idioma);
        $convoca = $this->inversionistaModel->getDatosDocument($catedos,$idioma);

        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inversionista/junta.php',compact('acuerdo','convoca'));
        View::render('footer.php');
    }
    public function memoriasAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inversionista/memorias.php');
        View::render('footer.php');
    }
    public function memorianualAction()
    {
        View::render('Inversionista/memorias/anual2023.php');
    }
    public function preguntasAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inversionista/preguntas.php');
        View::render('footer.php');
    }
    public function presentacionesAction()
    {
        $cate = 'presentaciones';
        $idioma='espaniol';
        $total = $this->inversionistaModel->getDatosDocument($cate,$idioma);
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Inversionista/presentaciones.php',compact('total'));
        View::render('footer.php');
    }
    public function hechosimportantesAction()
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
        View::render('Inversionista/hechosimportantes.php',compact('noticias'));
        View::render('footer.php');
    }
    public function memorianual2022Action()
    {
        View::render('Inversionista/memorias/anual2022.php');
    }

    public function anualmemoryAction()
    {
        View::render('Inversionista/memorys/memory2023.php');
    }

    public function memorianual2024Action()
    {
        View::render('Inversionista/memorias/anual2024.php');
    }

    public function memorianual2025Action()
    {
        View::render('Inversionista/memorias/anual2025.php');
    }

}
