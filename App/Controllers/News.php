<?php

namespace App\Controllers;


use App\Seo;
use \Core\View;
use \App\Models\Paginator;

/**
 * Home controller
 *
 * PHP version 7.0
 */
class News extends \Core\Controller
{
    private $paginator;
    private $titleSeo;
    private $descSeo;
    private $imageSeo;
    private $noticiasModel;

    public function __construct($route_params)
    {
        parent::__construct($route_params);

        $this->noticiasModel = new \App\Models\Noticias();
        $this->paginator = new paginator(PAGINACION, 'p');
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
        // --- País / idioma / títulos básicos ---
        $idPais = 2;

        $idIdioma = 2;

        $titulosPais = [
            1 => 'Alicorp | Peru | News',
            2 => 'Alicorp | Bolivia | News',
            3 => 'Alicorp | Ecuador | News',
        ];
        $titulo = $titulosPais[$idPais] ?? 'Alicorp | News';

        // Whitelists
        $anios = [2026, 2025, 2024, 2023, 2022];
        $meses = [
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December',
        ];
        $categorias = [
            1 => 'Acknowledgements',
            2 => 'Initiatives',
            3 => 'Culture',
            4 => 'Milestones',
            5 => 'Brands and Products',
            6 => 'Annual Results',
            7 => 'News',
            8 => 'Financial Reports',
            9 => 'Stories',
        ];

        // --- Guardia de seguridad sobre parámetros ---
        $anioRaw = $_GET['anio']      ?? null;
        $mesRaw  = $_GET['mes']       ?? null;
        $catRaw  = $_GET['categoria'] ?? null;
        $pRaw    = $_GET['p']          ?? null;

        $paramInvalido = false;

        // AÑO: 4 dígitos y debe estar en la lista
        if ($anioRaw !== null && $anioRaw !== '') {
            if (!preg_match('/^\d{4}$/', $anioRaw) || !in_array((int)$anioRaw, $anios, true)) {
                $paramInvalido = true;
            }
        }

        // MES: número válido o nombre válido
        if ($mesRaw !== null && $mesRaw !== '') {
            $mesRawTrim = trim((string)$mesRaw);

            if (ctype_digit($mesRawTrim)) {
                $mInt = (int)$mesRawTrim;
                if (!isset($meses[$mInt])) {
                    $paramInvalido = true;
                }
            } else {
                $mesLower = mb_strtolower($mesRawTrim);
                $lowerMap = array_map('mb_strtolower', $meses);
                if (!in_array($mesLower, $lowerMap, true)) {
                    $paramInvalido = true;
                }
            }
        }

        // CATEGORÍA: número válido o nombre válido
        if ($catRaw !== null && $catRaw !== '') {
            $catRawTrim = trim((string)$catRaw);

            if (ctype_digit($catRawTrim)) {
                $cInt = (int)$catRawTrim;
                if (!isset($categorias[$cInt])) {
                    $paramInvalido = true;
                }
            } else {
                $catLower = mb_strtolower($catRawTrim);
                $lowerCat = array_map('mb_strtolower', $categorias);
                if (!in_array($catLower, $lowerCat, true)) {
                    $paramInvalido = true;
                }
            }
        }

        // PÁGINA: entero positivo
        if ($pRaw !== null && $pRaw !== '') {
            $pRawTrim = trim((string)$pRaw);
            if (!ctype_digit($pRawTrim) || (int)$pRawTrim < 1) {
                $paramInvalido = true;
            }
        }

        if ($paramInvalido) {
            http_response_code(400);
            header('Content-Type: text/html; charset=utf-8');
            View::renderTemplate('400_en.html');
            exit;
        }

        // --- A PARTIR DE AQUÍ, PARÁMETROS YA SON SEGUROS ---

        $anio = filter_input(INPUT_GET, 'anio', FILTER_VALIDATE_INT);
        $p    = filter_input(INPUT_GET, 'p', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($p === false || $p === null) $p = 1;

        // Reutilizamos los raw, solo normalizamos
        $mesRaw = isset($mesRawTrim) ? $mesRawTrim : (isset($_GET['mes']) ? trim((string)$_GET['mes']) : '');
        $catRaw = isset($catRawTrim) ? $catRawTrim : (isset($_GET['categoria']) ? trim((string)$_GET['categoria']) : '');

        $anio = in_array($anio, $anios, true) ? $anio : null;

        $mes = null;
        if ($mesRaw !== '') {
            if (ctype_digit($mesRaw)) {
                $mInt = (int)$mesRaw;
                if (isset($meses[$mInt])) $mes = $mInt;
            } else {
                $mesLower  = mb_strtolower($mesRaw);
                $lowerMap  = array_map('mb_strtolower', $meses);
                $idx = array_search($mesLower, $lowerMap, true);
                if ($idx !== false) $mes = (int)$idx;
            }
        }

        $cat = null;
        if ($catRaw !== '') {
            if (ctype_digit($catRaw)) {
                $cInt = (int)$catRaw;
                if (isset($categorias[$cInt])) $cat = $cInt;
            } else {
                $catLower = mb_strtolower($catRaw);
                $lowerCat = array_map('mb_strtolower', $categorias);
                $idxCat = array_search($catLower, $lowerCat, true);
                if ($idxCat !== false) $cat = (int)$idxCat;
            }
        }

        $dos_noticias = $this->noticiasModel->getLastNewsTwo($idPais, $idIdioma);
        $perPage = 9;
        $offset  = ($p - 1) * $perPage;

        if ($anio !== null || $mes !== null || $cat !== null) {
            $total = $this->noticiasModel->getAllNewsCountSearch($idPais, $idIdioma, $anio, $mes, $cat);
            $result_noticias = $this->noticiasModel->getAllNewsSearch(
                $perPage, $offset, $idPais, $idIdioma, $anio, $mes, $cat
            );
        } else {
            $total = $this->noticiasModel->getAllNewsCount($idPais, $idIdioma);
            $result_noticias = $this->noticiasModel->getAllNews($perPage, $offset, $idPais, $idIdioma);
        }

        $paginator = $this->paginator;
        $paginator->set_total($total);
        if ($p > 1) { $titulo .= ' - Page ' . (int)$p; }

        View::render('headernoti.php', [
            'titleSeo' => $titulo,
            'descSeo'  => '',          // o $this->descSeo si lo tienes en inglés
            'imageSeo' => ''
        ]);
        View::render(
            'News/index.php',
            compact('dos_noticias', 'anios', 'meses', 'categorias', 'result_noticias', 'paginator', 'idPais')
        );
        View::render('footer.php');
    }


    public function detalleAction()
    {
        $slug = $this->route_params['slug'];
        $idPais = 2;
        $idIdioma = $_SESSION['alicorp']['idIdioma'];
        $noticia = $this->noticiasModel->getBySlugEn($slug, $idPais, $idIdioma);
        if($noticia){
            $noticiadesc = empty($noticia['desc_corta']) ? 'Latest news' : $noticia['desc_corta'];

            View::render('headernoti.php',['titleSeo'=>"{$noticia['titulo']} | Alicorp",'descSeo'=>"{$noticiadesc} | Alicorp",'imageSeo'=> resolve_media_file_url($noticia['image_mobile'])]);
            View::render('News/detalle.php', compact('noticia'));
            View::render('footer.php');

        } else {
            View::renderTemplate('404.html');
        }
    }


}
