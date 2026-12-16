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
                            <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-frequentquestions-clients">Clients</a>
                        </li>
                        <li>
                            <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-frequentquestions-suppliers" class="active">Suppliers</a>
                        </li>
                        <li>
                            <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-frequentquestions-investors">Investors</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="contenido">
                    <h1 class="svg color-red mb-5">Suppliers</h1>

                    <h3 class="color-green">I Want to Be a Supplier for Alicorp</h3>
                    <p>
                        Click on 'clients and suppliers' in the top menu bar. In the 'new supplier requirements' section, you will find all the information you need.
                    </p>

                    <h3 class="color-green">I Am an Alicorp Supplier and Want to Check My Account</h3>
                    <p>
                        Click on 'clients and suppliers' in the top menu bar. In the 'B2M' section, you will find more information.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>