<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Alicorp Dashboard</title>
    <link rel="shortcut icon" type="image/png" href="<?php echo URL_PATH ?>/images/logo-alicorp-header.svg"/>
    <link rel="stylesheet" href="<?php echo URL_PATH ?>/css/styles-admin.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.9.1/dist/summernote-lite.min.css">
    <meta name="robots" content="noindex, nofollow">
</head>

<body>
<!--  Body Wrapper -->
<div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
     data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar Start -->
    <aside class="left-sidebar">
        <!-- Sidebar scroll-->
        <div>
            <div class="brand-logo d-flex align-items-center justify-content-between" style="background-color:#101820;">
                <a href="<?php echo URL_PATH; ?>/al-control" class="text-nowrap logo-img">
                    <img src="<?php echo URL_PATH; ?>/images/logo-alicorp-footer.svg" alt=""
                         class="logo-alicorp-header">
                </a>
                <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                    <i class="ti ti-x fs-8"></i>
                </div>
            </div>
            <!-- Sidebar navigation-->
            <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
                <ul id="sidebarnav">
                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                        <span class="hide-menu">Home</span>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href='/al-control/dashboard' aria-expanded="false">
            <span>
                <i class="ti ti-layout-dashboard"></i>
            </span>
                            <span class="hide-menu">Dashboard</span>
                        </a>
                    </li>

                    <?php if ($_SESSION["sessionControl"]['rol'] <= 20): ?>
                        <!-- Categorías visibles solo para roles 10 y 20 -->
                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                            <span class="hide-menu">Noticias</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="<?php echo URL_PATH; ?>/al-control/noticias" aria-expanded="false">
                <span>
                    <i class="ti ti-list"></i>
                </span>
                                <span class="hide-menu">Listado</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="<?php echo URL_PATH; ?>/al-control/noticias-agregar" aria-expanded="false">
                <span>
                    <i class="ti ti-plus"></i>
                </span>
                                <span class="hide-menu">Agregar noticia</span>
                            </a>
                        </li>

                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                            <span class="hide-menu">Promociones</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="<?php echo URL_PATH; ?>/al-control/promociones" aria-expanded="false">
                <span>
                    <i class="ti ti-list"></i>
                </span>
                                <span class="hide-menu">Listado</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="<?php echo URL_PATH; ?>/al-control/promociones-agregar" aria-expanded="false">
                <span>
                    <i class="ti ti-plus"></i>
                </span>
                                <span class="hide-menu">Agregar Promoción</span>
                            </a>
                        </li>
                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                            <span class="hide-menu">Banner</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="<?php echo URL_PATH; ?>/al-control/banner" aria-expanded="false">
                <span>
                    <i class="ti ti-list"></i>
                </span>
                                <span class="hide-menu">Listado</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="<?php echo URL_PATH; ?>/al-control/banner-agregar" aria-expanded="false">
                <span>
                    <i class="ti ti-plus"></i>
                </span>
                                <span class="hide-menu">Agregar Banner</span>
                            </a>
                        </li>

                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                            <span class="hide-menu">Archivos</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="<?php echo URL_PATH; ?>/al-control/archivos-listado" aria-expanded="false">
                                <span><i class="ti ti-list"></i></span>
                                <span class="hide-menu">Listado de archivos</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="<?php echo URL_PATH; ?>/al-control/archivos-subir" aria-expanded="false">
                                <span><i class="ti ti-plus"></i></span>
                                <span class="hide-menu">Subir archivo</span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if ($_SESSION["sessionControl"]['rol'] <= 30): ?>
                        <!-- Categorías visibles solo para rol 30 y también para 10 y 20 -->
                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                            <span class="hide-menu">Documento Inversionista</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="<?php echo URL_PATH; ?>/al-control/documentacion" aria-expanded="false">
                <span>
                    <i class="ti ti-list"></i>
                </span>
                                <span class="hide-menu">Documentacion</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="<?php echo URL_PATH; ?>/al-control/document-inversionista" aria-expanded="false">
                <span>
                    <i class="ti ti-list"></i>
                </span>
                                <span class="hide-menu">Ubicaciones</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="<?php echo URL_PATH; ?>/al-control/document-inversionista-agregar" aria-expanded="false">
                <span>
                    <i class="ti ti-plus"></i>
                </span>
                                <span class="hide-menu">Agregar</span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if ($_SESSION["sessionControl"]['rol'] <= 20): ?>
                        <!-- Sección de Usuarios solo para roles 10 y 20 -->
                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                            <span class="hide-menu">Usuarios</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="<?php echo URL_PATH; ?>/al-control/usuarios-listado" aria-expanded="false">
                <span>
                    <i class="ti ti-users"></i>
                </span>
                                <span class="hide-menu">Listado</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="<?php echo URL_PATH; ?>/al-control/usuarios-agregar" aria-expanded="false">
                <span>
                    <i class="ti ti-user-plus"></i>
                </span>
                                <span class="hide-menu">Agregar</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="<?php echo URL_PATH; ?>/al-control/deploys"
                               aria-expanded="false">
                                <span>
                                  <i class="ti ti-rocket"></i>
                                </span>
                                <span class="hide-menu">Deploys</span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>

            </nav>
        </div>
    </aside>
    <div class="body-wrapper">
        <header class="app-header" style="background-color:#101820;">
            <nav class="navbar navbar-expand-lg navbar-light" style="background-color:#101820;">
                <ul class="navbar-nav">
                    <li class="nav-item d-block d-xl-none">
                        <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                            <i class="ti ti-menu-2"></i>
                        </a>
                    </li>
                </ul>
<!--                <div class="navbar-collapse justify-content-end px-0" id="navbarNav">-->
<!--                    <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">-->
<!--                        <li class="nav-item dropdown">-->
<!--                            <a class="nav-link dropdown-toggle" href="javascript:void(0)" id="drop2"-->
<!--                               style="background-color:#101820;"-->
<!--                               data-bs-toggle="dropdown"-->
<!--                               aria-expanded="false">Es</a>-->
<!--                            <div class="dropdown-menu dropdown-menu-lg-end dropdown-menu-animate-up"-->
<!--                                 aria-labelledby="drop2">-->
<!--                                <a href="#">EN</a>-->
<!--                            </div>-->
<!--                        </li>-->
<!--                    </ul>-->
<!--                </div>-->
<!--                <div id="navbarNav">-->
<!--                    <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">-->
<!--                        <li class="nav-item dropdown">-->
<!--                            <a class="nav-link dropdown-toggle" href="javascript:void(0)" id="drop2"-->
<!--                               style="background-color:#101820;"-->
<!--                               data-bs-toggle="dropdown"-->
<!--                               aria-expanded="false">-->
<!--                                <img src="--><?php //echo URL_PATH; ?><!--/images/bandera-peru.svg" alt="" width="35"-->
<!--                                     height="35" class="rounded-bottom">-->
<!--                            </a>-->
<!--                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up"-->
<!--                                 aria-labelledby="drop2">-->
<!--                                <div class="message-body-center">-->
<!--                                    <a class="flag" href="#">-->
<!--                                        <img src="--><?php //echo URL_PATH; ?><!--/images/bandera-peru.svg" alt="" width="50"-->
<!--                                             height="35"></a><br>-->
<!--                                    <a class="flag" href="#">-->
<!--                                        <img src="--><?php //echo URL_PATH; ?><!--/images/bandera-bolivia.svg" alt="" width="50"-->
<!--                                             height="35"></a><br>-->
<!--                                    <a class="flag" href="#">-->
<!--                                        <img src="--><?php //echo URL_PATH; ?><!--/images/bandera-ecuador.svg" alt="" width="50"-->
<!--                                             height="35"></a><br>-->
<!--                                    <a class="flag" href="#">-->
<!--                                        <img src="--><?php //echo URL_PATH; ?><!--/images/bandera-latam.jpg" alt="" width="50"-->
<!--                                             height="35"></a><br>-->
<!--                                </div>-->
<!---->
<!--                            </div>-->
<!--                        </li>-->
<!--                    </ul>-->
<!--                </div>-->
                <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
                    <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                        <li class="nav-item dropdown">
                            <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2"
                               style="background-color:#101820;"
                               data-bs-toggle="dropdown"
                               aria-expanded="false">
                                <img src="<?php echo URL_PATH; ?>/images/favicon.ico" alt="" width="35"
                                     height="35" class="rounded-circle">
                            </a>
                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up"
                                 aria-labelledby="drop2">
                                <div class="message-body">
                                    <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                                        <i class="ti ti-user fs-6"></i>
                                        <?php
                                        print_r($_SESSION["sessionControl"]['nombre']);
                                        ?>
                                    </a>
                                    <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                                        <i class="ti ti-mail fs-6"></i>
                                        <?php
                                        print_r($_SESSION["sessionControl"]['email']);
                                        ?>
                                    </a>
                                    <a class="btn btn-outline-primary mx-3 mt-2 d-block"
                                       href='<?php echo URL_PATH; ?>/al-control/salir'>salir</a>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>
        <!--  Header End -->