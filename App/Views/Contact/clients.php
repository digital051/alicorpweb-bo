<?php
$lang = $_SESSION['alicorp']['lang'];
$pais = $_SESSION['alicorp']['pais'];
$country = $_SESSION['alicorp']['country'];
$idIdioma = $_SESSION['alicorp']['idIdioma'];
?>
<section class="seccion-interna-banner franja">
    <div class="slider-interna-banner">
        <div class="item">
             <img src="<?php echo URL_PATH ?>/images/banner/hero_1920x500_desktop_generico.webp" class="img-fluid d-none d-lg-block" alt="desk">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_992x768_movil_generico.webp" class="img-fluid d-lg-none" alt="rwd">
        </div>
    </div>
</section>
<section class="seccion-interna-general-menu">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="menu-categorias">
                    <h2 class="mb-4">Categories</h2>
                    <ul>
                        <li>
                            <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-frequentquestions" >General</a>
                        </li>
                        <li>
                            <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-frequentquestions-opportunities">Alicorp Opportunities</a>
                        </li>
                        <li>
                            <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-frequentquestions-clients" class="active">Clients</a>
                        </li>
                        <li>
                            <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-frequentquestions-suppliers">Suppliers</a>
                        </li>
                        <li>
                            <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-frequentquestions-investors">Investors</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="contenido">
                    <h1 class="svg color-red mb-5">Clients</h1>

                    <h3 class="color-green">I Want to Be an Alicorp Client</h3>
                    <p>
                        To become an Alicorp client, you can call us at 800 10 8080.
                    </p>

                    <h3 class="color-green">I Am an Alicorp Client and Want to Check My Orders</h3>
                    <p>
                        Click on 'Clients and Suppliers' in the top menu bar. In the 'B2M' section, you will find all the necessary information.
                    </p>

                    <h3 class="color-green">How Can I Contact Consumer Services?</h3>
                    <p>
                        You can reach us via Aló Alicorp at 800 10 8080.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>