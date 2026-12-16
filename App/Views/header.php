<?php
use App\Controllers\Helper;
$uri = $_SERVER['REQUEST_URI']; // Ruta actual
$lang = $_SESSION['alicorp']['lang']; // 'es' o 'en'
$pais = $_SESSION['alicorp']['pais'];
$country = $_SESSION['alicorp']['country'];
$idIdioma = $_SESSION['alicorp']['idIdioma']; // no se usa directamente aquí

// Detectar idioma alternativo
$lang_alt = ($lang == 'es') ? 'en' : 'es';
$ruta_alternativa = Helper::obtenerRutaAlternativa($uri, $lang);

$escapeHtml = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$canonicalUrl = rtrim(URL_PATH, '/') . ($_SERVER['REQUEST_URI'] ?? '/');


?>
<!DOCTYPE html>
<html lang="<?php echo $escapeHtml($lang); ?>">
<head>
    <?php if (preg_match('/^GTM-[A-Z0-9]+$/', getenv('BO_GTM_ID') ?: '')): ?>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
                new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','<?php echo htmlspecialchars(getenv('BO_GTM_ID'), ENT_QUOTES, 'UTF-8'); ?>');</script>
    <!-- End Google Tag Manager -->
    <?php endif; ?>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title><?php echo $escapeHtml($titleSeo); ?></title>
    <meta name="description" content="<?php echo $escapeHtml($descSeo); ?>" />
    <link rel="canonical" href="<?php echo $escapeHtml($canonicalUrl); ?>"/>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="<?php echo URL_PATH ?>/images/favicon.ico" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous" defer></script>
    <link href="<?php echo URL_PATH ?>/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" />
    <link href="<?php echo URL_PATH ?>/css/style.css" rel="stylesheet" />
    <link href="<?php echo URL_PATH ?>/css/style-option2.css" rel="stylesheet" />
    <link href="<?php echo URL_PATH ?>/css/owl.carousel.min.css" rel="stylesheet" />
    <link href="<?php echo URL_PATH ?>/css/owl.theme.default.min.css" rel="stylesheet" />

    <!-- Facebook meta tags-->
    <meta property="og:title" content="<?php echo $escapeHtml($titleSeo); ?>">
    <meta property="og:description" content="<?php echo $escapeHtml($descSeo); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $escapeHtml($canonicalUrl); ?>">
    <meta property="og:site_name" content="<?php echo $escapeHtml($titleSeo); ?>"/>
    <meta property="og:image" content="<?php echo $escapeHtml($imageSeo); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <!-- Twitter meta tags-->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $escapeHtml($titleSeo); ?>">
    <meta name="twitter:description" content="<?php echo $escapeHtml($descSeo); ?>">
    <meta name="twitter:image" content="<?php echo $escapeHtml($imageSeo); ?>">
    <meta name="twitter:image:width" content="1200">
    <meta name="twitter:image:height" content="630">
    <!-- Nuevo Server Alicorp -->
</head>
<body>
<?php if (preg_match('/^GTM-[A-Z0-9]+$/', getenv('BO_GTM_ID') ?: '')): ?>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo htmlspecialchars(getenv('BO_GTM_ID'), ENT_QUOTES, 'UTF-8'); ?>"
                  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<?php endif; ?>

<?php if($lang == 'es'): ?>
<!-- Navigation Español-->
<nav class="navbar navbar-expand-lg navbar-dark bg-white fixed-top" id="mainNav">
    <div class="container h-100">
        <a class="navbar-brand" href="<?php echo URL_PATH . '/' . $lang ?>"><img src="<?php echo URL_PATH ?>/images/logo-alicorp-header.svg" class="img-fluid" width="200" height="70" alt="logo header"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
        <span class="material-symbols-outlined">
            menu
        </span>
        </button>
        <div class="navbar-collapse offcanvas-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto menu-primary">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo URL_PATH . '/' . $lang ?>/nosotros">Nosotros</a>
                </li>
                <li class="nav-item">
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Productos y soluciones
                        </a>
                        <ul class="dropdown-menu dropdown-menu-v2 ">
                            <a class="nav-link dropdown-toggle btnrwd" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="top-link">
                                Volver
                            </a>
                            <?php if($pais=='pe'): ?>
                                <li><a class="dropdown-item" href="<?php echo URL_PATH . '/' . $lang ?>/productos/consumo-masivo">Consumo masivo</a></li>
                                <li><a class="dropdown-item" href="<?php echo URL_PATH . '/' . $lang ?>/productos/alicorp-b2b">Alicorp Soluciones - B2B </a></li>
                                <li><a class="dropdown-item" href="<?php echo URL_PATH . '/' . $lang ?>/productos/acuicultura">Acuicultura</a></li>
                                <li><a class="dropdown-item" href="<?php echo URL_PATH . '/' . $lang ?>/productos/del-espino/consumo-masivo">Industrias del Espino</a></li>
                            <?php elseif($pais == 'ecu'): ?>
                                <li><a class="dropdown-item" href="<?php echo URL_PATH . '/' . $lang ?>/productos/consumo-masivo">Consumo masivo</a></li>
                                <li><a class="dropdown-item" href="<?php echo URL_PATH . '/' . $lang ?>/productos/acuicultura">Acuicultura</a></li>
                            <?php elseif($pais == 'bol'): ?>
                                <li><a class="dropdown-item" href="<?php echo URL_PATH . '/' . $lang ?>/productos/consumo-masivo">Consumo masivo</a></li>
                                <li><a class="dropdown-item" href="<?php echo URL_PATH . '/' . $lang ?>/productos/alicorp-b2b">Alicorp Soluciones - B2B </a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo URL_PATH . '/' . $lang ?>/sostenibilidad">Sostenibilidad</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="https://oportunidadesalicorp.com/" target="_blank">Oportunidades Alicorp</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo URL_PATH . '/' . $lang ?>/noticias">Noticias</a>
                </li>
            </ul> 
            <div class="navbar-top d-flex align-items-center">
                <ul class="navbar-nav ms-auto menu-secondary">
                    <li class="nav-item"><a class="nav-link" href="<?php echo URL_PATH . '/' . $lang ?>/inversionistas">Inversionistas</a></li>
                    <li class="nav-item">
                        <div class="dropdown">
                            <a class="nav-link"  href="<?php echo URL_PATH . '/' . $lang ?>/clientes-y-proveedores">
                                Clientes y proveedores
                            </a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <div class="dropdown">
                            <a class="nav-link" href="<?php echo URL_PATH . '/' . $lang ?>/contacto">
                                Contacto
                            </a>
                        </div>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="https://www.lineaeticaalicorp.com/">Línea Ética Alicorp</a></li>
                    
                    <li class="nav-item">
                        <div class="dropdown">
                            <a class="nav-link color-rojo dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="top-link">
                                <?php echo mb_strtoupper($lang) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-v2">
                                <a class="nav-link color-rojo dropdown-toggle  btnrwd" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Volver
                                </a>
                                <li>
                                    <a class="dropdown-item"
                                       href="<?php echo htmlspecialchars($ruta_alternativa); ?>">
                                        <?php echo strtoupper($lang_alt); ?>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
<?php elseif ($lang == 'en'): ?>

    <!-- Navigation Ingles-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-white fixed-top" id="mainNav">
        <div class="container h-100">
            <a class="navbar-brand" href="<?php echo URL_PATH . '/' . $lang ?>"><img src="<?php echo URL_PATH ?>/images/logo-alicorp-header.svg" class="img-fluid" width="200" height="70" alt="logo header"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
        <span class="material-symbols-outlined">
            menu
        </span>
            </button>
            <div class="navbar-collapse offcanvas-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto menu-primary">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo URL_PATH . '/' . $lang ?>/about-us">About us</a>
                    </li>
                    <li class="nav-item">
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Products and solutions
                            </a>
                           <ul class="dropdown-menu dropdown-menu-v2 ">
                                <a class="nav-link color-rojo dropdown-toggle  btnrwd" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                   Return
                                </a>
                                <?php if($pais=='pe'): ?>
                                    <li><a class="dropdown-item" href="<?php echo URL_PATH . '/' . $lang ?>/products/consumer-goods">Consumer goods</a></li>
                                    <li><a class="dropdown-item" href="<?php echo URL_PATH . '/' . $lang ?>/products/alicorp-b2b">Alicorp Solutions - B2B </a></li>
                                    <li><a class="dropdown-item" href="<?php echo URL_PATH . '/' . $lang ?>/products/aquaculture">Aquaculture</a></li>
                                    <li><a class="dropdown-item" href="<?php echo URL_PATH . '/' . $lang ?>/products/del-espino/consumer-goods">Espino Industries</a></li>
                                <?php elseif($pais == 'ecu'): ?>
                                    <li><a class="dropdown-item" href="<?php echo URL_PATH . '/' . $lang ?>/products/consumer-goods">Consumer goods</a></li>
                                    <li><a class="dropdown-item" href="<?php echo URL_PATH . '/' . $lang ?>/products/aquaculture">Aquaculture</a></li>
                                <?php elseif($pais == 'bol'): ?>
                                    <li><a class="dropdown-item" href="<?php echo URL_PATH . '/' . $lang ?>/products/consumer-goods">Consumer goods</a></li>
                                    <li><a class="dropdown-item" href="<?php echo URL_PATH . '/' . $lang ?>/products/alicorp-b2b">Alicorp Solutions - B2B </a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo URL_PATH . '/' . $lang ?>/sustainability">Sustainability</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="https://oportunidadesalicorp.com/" target="_blank">Alicorp Opportunities</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo URL_PATH . '/' . $lang ?>/news">News</a>
                    </li>
                </ul>
                <div class="navbar-top d-flex align-items-center">
                    <ul class="navbar-nav ms-auto menu-secondary">
                        <li class="nav-item">
                            <div class="dropdown">
                                <a class="nav-link"  href="<?php echo URL_PATH . '/' . $lang ?>/clients-and-suppliers">
                                    Clients and suppliers
                                </a>
                            </div>
                        </li>
                        <li class="nav-item">
                            <div class="dropdown">
                                <a class="nav-link" href="<?php echo URL_PATH . '/' . $lang ?>/contactus">
                                    Contact
                                </a>
                            </div>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="https://www.lineaeticaalicorp.com/">Alicorp Ethics Line</a></li>
                        
                        <li class="nav-item">
                            <div class="dropdown">
                                <a class="nav-link color-rojo dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <?php echo mb_strtoupper($lang) ?>
                                </a>
                                 <ul class="dropdown-menu dropdown-menu-v2 ">
                                    <a class="nav-link color-rojo dropdown-toggle  btnrwd" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                       Return
                                    </a>
                                    <li>
                                        <a class="dropdown-item"
                                           href="<?php echo htmlspecialchars($ruta_alternativa); ?>">
                                            <?php echo strtoupper($lang_alt); ?>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

<?php endif;
