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
                            <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-frequentquestions" class="active" >General</a>
                        </li>
                        <li>
                            <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-frequentquestions-opportunities">Alicorp Opportunities</a>
                        </li>
                        <li>
                            <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-frequentquestions-clients">Clients</a>
                        </li>
                        <li>
                            <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-frequentquestions-suppliers">Suppliers</a>
                        </li>
                        <li>
                            <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-frequentquestions-investors" >Investors</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="contenido">
                    <div class="title mb-5">
                        <h1 class="color-rojo svg m-0">FAQ</h1>
                        <img src="<?php echo URL_PATH ?>/images/bandera-bolivia.svg" width="32" height="32" alt="bandera">
                    </div>
                    <h2 class="mb-4">General</h2>
                    <h3 class="color-green">Company information</h3>
                    <p>
                        On our website you will find our reason for being, financial information, values, history, among other topics of interest.
                    </p>
                    <h3 class="color-green">Customer service</h3>
                    <p>
                        If you have any problem with any of our products, please send us the following information to the email: <a href="mailto:atencionconsumidor@alicorp.com.pe">atencionconsumidor@alicorp.com.pe</a> so we can contact you directly:
                    </p>
                    <ul>
                        <li>
                            Full name
                        </li>
                        <li>
                            DNI number
                        </li>
                        <li>
                            Contact phone
                        </li>
                        <li>
                            Product and place of purchase
                        </li>
                    </ul>
                    <p>
                        We look forward to your response!
                    </p>
                    <h3 class="color-green">I want to purchase a product</h3>
                    <ul>
                        <li>
                            If you are a consumer (or natural person) you can find our products in warehouses, markets, supermarkets and convenience stores.
                        </li>
                        <li>
                            If you are a B2B client, please contact customer service.
                        </li>
                        <li>
                            If you have a winery and want to purchase a product from our exclusive distributors, enter <a href="<?php echo URL_PATH ?>/en/contactus/contactus-formulario">[ here ]</a>
                        </li>
                        <li>
                            If you have additional questions, call us at customer service number 800 10 8080.
                        </li>
                        <ul>
                            <li>Option 2: Mass consumption (CMP)</li>
                            <li>Option 4: Industries and baking (Alicorp B2B)</li>
                        </ul>
                    </ul>
                    <h3 class="color-green">Communicate an ethical breach</h3>
                    <p>
                       The Alicorp ethics line allows you to report conduct that goes against our Ethical Commitments guide through the website and telephone line. This channel is operated by an independent firm; All reported issues are taken into consideration and we ensure that the person reporting them is free from retaliation. You can check the phone numbers and report a breach at <a href="https://www.lineaeticaalicorp.com/">https://www.lineaeticaalicorp.com</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>