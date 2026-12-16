<?php
$uri = $_SERVER['REQUEST_URI'];
switch ($uri) {
    case (stripos($uri, '/pe/es') !== false):
        $urlpais = '/pe/es';
        $country = 'Perú';
        break;
    case (stripos($uri, '/ecu/es') !== false):
        $urlpais = '/ecu/es';
        $country = 'Ecuador';
        break;
    case (stripos($uri, '/es') !== false):
        $urlpais = '/es';
        $country = 'Bolivia';
        break;
    case (stripos($uri, '/es') !== false):
        $urlpais = '/es';
        $country = 'Perú';
        break;
}

$escapeHtml = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$canonicalUrl = rtrim(URL_PATH, '/') . ($_SERVER['REQUEST_URI'] ?? '/');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
                new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-PKFN43M');</script>
    <!-- End Google Tag Manager -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title><?php echo $escapeHtml($titleSeo); ?></title>
    <meta name="description" content="<?php echo $escapeHtml($descSeo); ?>" />
    <link rel="canonical" href="<?php echo $escapeHtml($canonicalUrl); ?>"/>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="<?php echo URL_PATH ?>/images/favicon.ico" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link href="<?php echo URL_PATH ?>/css/bootstrap.min.css" rel="stylesheet" />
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
</head>
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PKFN43M"
                  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<!-- Navigation-->
<nav class="navbar navbar-expand-lg navbar-dark bg-white fixed-top" id="mainNav">
    <div class="container h-100">
        <a class="navbar-brand" href="<?php echo URL_PATH ?>/es"><img src="<?php echo URL_PATH ?>/images/logo-alicorp-header.svg" class="img-fluid" alt="logo"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
        <span class="material-symbols-outlined">
            menu
        </span>
        </button>
        <div class="navbar-collapse offcanvas-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto menu-primary">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo URL_PATH ?>/es/nosotros">Nosotros</a>
                </li>
                <li class="nav-item">
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Productos y soluciones
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?php echo URL_PATH ?>/es/productos/consumo-masivo">Consumo masivo</a></li>
                            <li><a class="dropdown-item" href="<?php echo URL_PATH ?>/es/productos/alicorp-b2b">Alicorp Soluciones - B2B </a></li>
<!--                            <li><a class="dropdown-item" href="--><?php //echo URL_PATH ?><!--/es/productos/acuicultura">Acuicultura</a></li>-->
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="https://www.alicorp.com.pe/pe/es/sostenibilidad">Sostenibilidad</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="https://oportunidadesalicorp.com/" target="_blank">Oportunidades Alicorp</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo URL_PATH ?>/es/noticias">Noticias</a>
                </li>
            </ul> 
            <div class="navbar-top d-flex align-items-center">
                <ul class="navbar-nav ms-auto menu-secondary">
                    <li class="nav-item"><a class="nav-link" href="https://www.alicorp.com.pe/pe/es/inversionistas">Inversionistas</a></li>
                    <li class="nav-item">
                        <div class="dropdown">
                            <a class="nav-link"  href="<?php echo URL_PATH ?>/es/clientes-y-proveedores">
                                Clientes y proveedores
                            </a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <div class="dropdown">
                            <a class="nav-link" href="<?php echo URL_PATH ?>/es/contacto">
                                Contacto
                            </a>
                        </div>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="https://www.lineaeticaalicorp.com/">Línea Ética Alicorp</a></li>
                    <li class="nav-item">
                        <div class="dropdown">
                            <a class="nav-link color-rojo dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <?php echo $country; ?>
                            </a>
                            <ul class="dropdown-menu">
                                <?php if ($country == 'Bolivia'): ?>
                                    <li><a class="dropdown-item <?php echo ($country == 'Perú') ? 'active' : ''; ?>"
                                           href="<?php echo URL_PATH ?>/pe/es"><img src="<?php echo URL_PATH ?>/images/bandera-peru.svg" class="me-2" width="20" height="20" alt="bandera">Perú</a></li>
                                    <li><a class="dropdown-item <?php echo ($country == 'Ecuador') ? 'active' : ''; ?>"
                                           href="<?php echo URL_PATH ?>/ecu/es"><img src="<?php echo URL_PATH ?>/images/bandera-ecuador.svg" class="me-2" width="20" height="20" alt="bandera">Ecuador</a></li>
                                <?php elseif ($country == 'Ecuador'): ?>
                                    <li><a class="dropdown-item <?php echo ($country == 'Perú') ? 'active' : ''; ?>"
                                           href="<?php echo URL_PATH ?>/pe/es"><img src="<?php echo URL_PATH ?>/images/bandera-peru.svg" class="me-2" width="20" height="20" alt="bandera">Perú</a></li>
                                    <li><a class="dropdown-item <?php echo ($country == 'Bolivia') ? 'active' : ''; ?>"
                                           href="<?php echo URL_PATH ?>/es"><img src="<?php echo URL_PATH ?>/images/bandera-bolivia.svg" class="me-2" width="20" height="20" alt="bandera">Bolivia</a></li>
                                <?php else: ?>
                                    <li><a class="dropdown-item <?php echo ($country == 'Bolivia') ? 'active' : ''; ?>"
                                           href="<?php echo URL_PATH ?>/es"><img src="<?php echo URL_PATH ?>/images/bandera-bolivia.svg" class="me-2" width="20" height="20" alt="bandera">Bolivia</a></li>
                                    <li><a class="dropdown-item <?php echo ($country == 'Ecuador') ? 'active' : ''; ?>"
                                           href="<?php echo URL_PATH ?>/ecu/es"><img src="<?php echo URL_PATH ?>/images/bandera-ecuador.svg" class="me-2" width="20" height="20" alt="bandera">Ecuador</a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <div class="dropdown">
                            <a class="nav-link color-rojo">
                                ES
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
