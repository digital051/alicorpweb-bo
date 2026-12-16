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
                            <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-frequentquestions-opportunities" class="active">Alicorp Opportunities</a>
                        </li>
                        <li>
                            <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-frequentquestions-clients">Clients</a>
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
                    <h1 class="svg color-red mb-5">Alicorp Opportunities</h1>

                    <h3 class="color-green">Internships and/or Employment</h3>
                    <p>
                        If you're interested in joining Alicorp, click <a href="https://career4.successfactors.com/career?company=Alicorp">[here]</a> to find a position of interest.
                    </p>

                    <h3 class="color-green">Working Hours</h3>
                    <p>
                        Work hours are 30 weekly for interns and 48 weekly for employees.
                    </p>

                    <h3 class="color-green">Already sent your CV? Should you reapply?</h3>
                    <p>
                        If you’ve already sent your CV, you can also apply <a href="https://career4.successfactors.com/career?company=Alicorp">[here]</a>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>