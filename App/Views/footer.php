<?php if (($_SESSION['alicorp']['lang'] ?? 'es') === 'es') { require __DIR__ . '/footerbol.php'; return; } ?>
<?php
$lang = $_SESSION['alicorp']['lang'];
$pais = $_SESSION['alicorp']['pais'];
$country = $_SESSION['alicorp']['country'];
$idIdioma = $_SESSION['alicorp']['idIdioma'];

?>
<!-- Footer-->
<section class="seccion-brand-footer">
    <div class="container d-flex justify-content-between align-items-center h-100">
        <div class="logo-brand-footer">
            <img src="<?php echo URL_PATH ?>/images/logo-alicorp-footer.svg" class="img-fluid" width="200" height="70" loading="lazy" decoding="async" alt="logo footer">
        </div>
        <div class="redes-sociales">
            <ul class="d-flex">
                <li>
                    <a href="https://www.facebook.com/alicorpoficial/" class="btn-social mx-3" target="_blank"><i class="fab fa-fw fa-facebook-f"></i></a>
                </li>
                <li>
                    <a href="https://www.instagram.com/alicorpoficial/" class="btn-social mx-3" target="_blank"><i class="fab fa-fw fa-instagram"></i></a>
                </li>
                <li>
                    <a href="https://www.linkedin.com/company/alicorpoficial/posts/?feedView=all" class="btn-social mx-3" target="_blank"><i class="fab fa-fw fa-linkedin-in"></i></a>
                </li>
            </ul>
        </div>
    </div>
</section>
<?php if($lang == 'es'): ?>
    <footer>
        <div class="container">
            <div class="row mb-5">
                <div class="footer-item col-md-3">
                    <a class="d-lg-none block-toggler collapsed" data-bs-toggle="collapse" href="#footerMenu0" aria-expanded="false" aria-controls="footerMenu0">Acerca de Alicorp<span class="block-toggler-icon"></span></a>
                    <div class="expand-lg collapse" id="footerMenu0">
                        <h4 class="mb-4 d-none d-lg-block">
                            Acerca de Alicorp
                        </h4>
                        <ul>
                            <li>
                                <a href="<?php echo URL_PATH ?>/pe/es/nosotros">Nosotros</a>
                            </li>
                            <li>
                                <a href="<?php echo URL_PATH ?>/pe/es/contacto/contacto-ubicaciones">Dónde estamos</a>
                            </li>
                            <li>
                                <a href="https://oportunidadesalicorp.com/">Oportunidades Alicorp</a>
                            </li>
                            <li>
                                <a href="/es/inversionistas">Inversionistas</a>
                            </li>
                            <li>
                                <a href="<?php echo URL_PATH ?>/pe/es/clientes-y-proveedores">Clientes y proveedores</a>
                            </li>
                            <li>
                                <a href="<?php echo URL_PATH ?>/pe/es/promociones">Promociones</a>
                            </li>
                            <!--<li>
                                <a href="<?php echo URL_PATH ?>/pe/es/declaracion-beneficiario-final">Declaración de beneficiario final</a>
                            </li>-->
                            <li>
                                <a href="https://www.lineaeticaalicorp.com/">Línea ética Alicorp</a>
                            </li>

                        </ul>
                    </div>
                </div>
                <div class="footer-item col-md-3">
                    <a class="d-lg-none block-toggler collapsed" data-bs-toggle="collapse" href="#footerMenu1" aria-expanded="false" aria-controls="footerMenu1">Productos y soluciones<span class="block-toggler-icon"></span></a>
                    <div class="expand-lg collapse" id="footerMenu1">
                        <h4 class="mb-4 d-none d-lg-block">
                            Productos y soluciones
                        </h4>
                        <ul>
                            <li>
                                <a href="<?php echo URL_PATH ?>/pe/es/productos/consumo-masivo">Consumo masivo</a>
                            </li>
                            <li>
                                <a href="<?php echo URL_PATH ?>/pe/es/productos/alicorp-b2b">Alicorp Soluciones - B2B</a>
                            </li>
                            <li>
                                <a href="<?php echo URL_PATH ?>/pe/es/productos/acuicultura">Acuicultura</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="footer-item col-md-3">
                    <a class="d-lg-none block-toggler collapsed" data-bs-toggle="collapse" href="#footerMenu2" aria-expanded="false" aria-controls="footerMenu2">Central telefónica<span class="block-toggler-icon"></span></a>
                    <div class="expand-lg collapse" id="footerMenu2">
                        <h4 class="mb-4 d-none d-lg-block">
                            Central telefónica
                        </h4>
                        <p>
                            De lunes a sábado<br>9:00 am a 7:00 pm<br>Lima +511 315 0800
                        </p>
                    </div>
                </div>
                <div class="footer-item col-md-3">
                    <a class="d-lg-none block-toggler collapsed" data-bs-toggle="collapse" href="#footerMenu3" aria-expanded="false" aria-controls="footerMenu3">Servicio al cliente<span class="block-toggler-icon"></span></a>
                    <div class="expand-lg collapse" id="footerMenu3">
                        <h4 class="mb-4 d-none d-lg-block">
                            Servicio al cliente
                        </h4>
                        <ul>
                            <li>
                                <a href="<?php echo URL_PATH ?>/pe/es/contacto">Contacto</a>
                            </li>
                        </ul>
                        <p>
                            De lunes a viernes<br>8:00 am a 6:00 pm<br>sábado 9:00 am a 2:00 pm<br>Lima +511 708 9300
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="container container-clausula">
            <div class="row">
                <div class="col-12 text-center">
                    <p>
                        Cláusula informativa para reclamos: Acceder a la información <a href="<?php echo URL_PATH ?>/static/file/Clausula-Informativa-Reclamos.pdf " target="_blank">[ click aquí ]</a><br>Sobre la información pública de Alicorp: Para acceder a la información pública de Alicorp<br> que se difunde en el portal del mercado de valores puedes hacer <a href="https://www.smv.gob.pe/SIMV/Bp_LisDatosGenerales.aspx?op=bq1" target="_blank">[ click aquí ]</a>
                    </p>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 text-center">
                    <ul class="footer-widget-links">
                        <li class="list-inline-item">
                            ©Alicorp. Todos lo derechos reservados 2024
                        </li>
                        <li class="list-inline-item">
                            <a href="<?php echo URL_PATH ?>/pe/es/politicas-de-privacidad">Políticas de privacidad</a>
                        </li>
                        <li class="list-inline-item">
                            <a href="<?php echo URL_PATH ?>/pe/es/terminos-y-condiciones">Términos y condiciones</a>
                        </li>
                         <li class="list-inline-item">
                            <a href="<?php echo URL_PATH ?>/pe/es/oficial-de-datos-personales">Oficial de datos personales</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
<?php elseif ($lang == 'en'): ?>
    <footer>
        <div class="container">
            <div class="row mb-5">
                <div class="footer-item col-md-3">
                    <a class="d-lg-none block-toggler collapsed" data-bs-toggle="collapse" href="#footerMenu0" aria-expanded="false" aria-controls="footerMenu0">About Alicorp<span class="block-toggler-icon"></span></a>
                    <div class="expand-lg collapse" id="footerMenu0">
                        <h4 class="mb-4 d-none d-lg-block">
                            About Alicorp
                        </h4>
                        <ul>
                            <li>
                                <a href="<?php echo URL_PATH . '/' . $lang ?>/about-us">About Us</a>
                            </li>
                            <li>
                                <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-locations">Where We Are</a>
                            </li>
                            <li>
                                <a href="https://oportunidadesalicorp.com/">Alicorp Opportunities</a>
                            </li>
                            <li>
                                <a href="https://www.alicorp.com.pe/pe/en/investors">Investors</a>
                            </li>
                            <li>
                                <a href="<?php echo URL_PATH . '/' . $lang ?>/clients-and-suppliers">Clients and Suppliers</a>
                            </li>
                            <!--<li>
                                <a href="https://www.alicorp.com.pe/pe/en/promotions">Sales promotions</a>
                            </li>-->
                            <!--<li>
                                <a href="https://www.alicorp.com.pe/pe/en/final-beneficiary-statement">Final Beneficiary Declaration</a>
                            </li>-->
                            <li>
                                <a href="https://www.lineaeticaalicorp.com/">Alicorp Ethics Line</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="footer-item col-md-3">
                    <a class="d-lg-none block-toggler collapsed" data-bs-toggle="collapse" href="#footerMenu1" aria-expanded="false" aria-controls="footerMenu1">Products and Solutions<span class="block-toggler-icon"></span></a>
                    <div class="expand-lg collapse" id="footerMenu1">
                        <h4 class="mb-4 d-none d-lg-block">
                            Products and Solutions
                        </h4>
                        <ul>
                            <?php if($pais=='pe'): ?>
                                <li><a href="<?php echo URL_PATH . '/' . $lang ?>/products/consumer-goods">Consumer Goods</a></li>
                                <li><a href="<?php echo URL_PATH . '/' . $lang ?>/products/alicorp-b2b">Alicorp Solutions - B2B</a></li>
                                <li><a href="<?php echo URL_PATH . '/' . $lang ?>/products/aquaculture">Aquaculture</a></li>
                            <?php elseif($pais == 'ecu'): ?>
                                <li><a href="<?php echo URL_PATH . '/' . $lang ?>/products/consumer-goods">Consumer Goods</a></li>
                                <li><a href="<?php echo URL_PATH . '/' . $lang ?>/products/aquaculture">Aquaculture</a></li>
                            <?php elseif($pais == 'bol'): ?>
                                <li><a href="<?php echo URL_PATH . '/' . $lang ?>/products/consumer-goods">Consumer Goods</a></li>
                                <li><a href="<?php echo URL_PATH . '/' . $lang ?>/products/alicorp-b2b">Alicorp Solutions - B2B</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                <div class="footer-item col-md-3">
                    <a class="d-lg-none block-toggler collapsed" data-bs-toggle="collapse" href="#footerMenu2" aria-expanded="false" aria-controls="footerMenu2">Call center<span class="block-toggler-icon"></span></a>
                    <div class="expand-lg collapse" id="footerMenu2">
                        <h4 class="mb-4 d-none d-lg-block">
                            Call center
                        </h4>
                        <p>
                            (591) 3-3443000
                        </p>
                    </div>
                </div>
                <div class="footer-item col-md-3">
                    <a class="d-lg-none block-toggler collapsed" data-bs-toggle="collapse" href="#footerMenu3" aria-expanded="false" aria-controls="footerMenu3">Customer Service<span class="block-toggler-icon"></span></a>
                    <div class="expand-lg collapse" id="footerMenu3">
                        <h4 class="mb-4 d-none d-lg-block">
                            Customer Service
                        </h4>
                        <ul>
                            <li>
                                <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus">Contact</a>
                            </li>
                        </ul>
                        <p>
                            800 10 8080
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="container container-clausula">
            <div class="row">
                <div class="col-12 text-center">
                    <p>
                        Informative clause for complaints: Access the information <a href="<?php echo URL_PATH ?>/static/file/Clausula-Informativa-Reclamos.pdf " target="_blank">[ click here ]</a><br>About Alicorp public information: To access Alicorp's public information<br> published on the stock market portal, you can <a href="https://www.smv.gob.pe/SIMV/Bp_LisDatosGenerales.aspx?op=bq1" target="_blank">[ click here ]</a>
                    </p>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 text-center">
                    <ul class="footer-widget-links">
                        <li class="list-inline-item">
                            ©Alicorp. All rights reserved 2024
                        </li>
                        <li class="list-inline-item">
                            <a href="https://www.alicorp.com.pe/pe/en/privacy-policies">Privacy Policies</a>
                        </li>
                        <li class="list-inline-item">
                            <a href="https://www.alicorp.com.pe/pe/en/terms-and-conditions">Terms and Conditions</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

<?php endif;?>

<!-- Bootstrap core JS-->
<script src="<?php echo URL_PATH ?>/js/jquery.js" defer></script>
<script src="<?php echo URL_PATH ?>/js/bootstrap.bundle.min.js" defer></script>
<!-- Core theme JS-->
<script src="<?php echo URL_PATH ?>/js/owl.carousel.min.js" defer></script>
<script src="<?php echo URL_PATH ?>/js/wow.min.js" defer></script>
<?php if(isset($show_chart_js)): ?>
    <script src="<?php echo URL_PATH ?>/js/chart.js" defer></script>
<?php endif; ?>
<script src="<?php echo URL_PATH ?>/js/scripts.js" defer></script>
<script src="<?php echo URL_PATH ?>/js/jquery.validate.min.js" defer></script>
<script src="<?php echo URL_PATH ?>/js/contacto.js" defer></script>
<script src="<?php echo URL_PATH ?>/js/search.js" defer></script>
