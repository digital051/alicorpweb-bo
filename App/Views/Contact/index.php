<?php
$lang = $_SESSION['alicorp']['lang'];
$pais = $_SESSION['alicorp']['pais'];
$country = $_SESSION['alicorp']['country'];
//$idIdioma = $_SESSION['alicorp']['idIdioma'];
?>
    <section class="seccion-interna-banner franja">
        <div class="slider-interna-banner">
            <div class="item">
                <img src="<?php echo URL_PATH ?>/images/banner/hero_1920x500_desktop_generico.webp"
                     class="img-fluid d-none d-lg-block" alt="web">
                <img src="<?php echo URL_PATH ?>/images/banner/hero_992x768_movil_generico.webp"
                     class="img-fluid d-lg-none" alt="rwd">
            </div>
        </div>
    </section>
<?php if ($pais == 'pe'): ?>
    <section class="seccion-interna-general">
        <div class="container seccion-contactanos">
            <div class="row">
                <div class="title mb-5">
                    <h1 class="color-rojo svg m-0">Contact Us</h1>
                    <img src="<?php echo URL_PATH ?>/images/bandera-peru.svg" width="32" height="32" alt="bandera">
                </div>
                <div>
                    <div class="row">
                        <div class="col-lg-4 mb-4">
                            <div class="card mb-5 d-flex justify-content-between flex-column">
                                <div class="card-content-text mb-5">
                                    <img src="<?php echo URL_PATH ?>/images/contactanos/contactanos_350x200_pontecontacto.webp"
                                         class="img-fluid w-100 rounded-4 mb-5" alt="contactos">
                                    <h2 class="color-verde mb-4">Get in touch</h2>
                                    <p>
                                        We have a dedicated customer service area to address inquiries and complaints.
                                    </p>
                                </div>
                                 <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-formulario"
                                   class="btn btn-lg btn-outline-red">Access the form</a>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <div class="card mb-5 d-flex justify-content-between flex-column">
                                <div class="card-content-text mb-5">
                                    <img src="<?php echo URL_PATH ?>/images/contactanos/contactanos_350x200_faq.webp"
                                         class="img-fluid w-100 rounded-4 mb-5" alt="preguntas">
                                    <h2 class="color-verde mb-4">FAQ</h2>
                                    <p>
                                        Find answers to the most common questions about our products and
                                        services.
                                    </p>
                                </div>
                                <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-frequentquestions"
                                   class="btn btn-lg btn-outline-red">See queries</a>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <div class="card mb-5 d-flex justify-content-between flex-column">
                                <div class="card-content-text mb-5">
                                    <img src="<?php echo URL_PATH ?>/images/contactanos/contactanos_350x200_dondeestamos.webp"
                                         class="img-fluid w-100 rounded-4 mb-5" alt="ubicacion">
                                    <h2 class="color-verde mb-4">Where are we located?</h2>
                                    <p>
                                        Learn more about our national headquarters. If you have any questions
                                        contact us.
                                    </p>
                                </div>
                               <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-locations"
                                   class="btn btn-lg btn-outline-red">See locations</a>
                            </div>
                        </div>
                    </div>
                </div>
    </section>
<?php elseif ($pais == 'bol'): ?>
    <section class="seccion-interna-general">
        <div class="container seccion-contactanos">
            <div class="row">
                <div class="title mb-5">
                    <h1 class="color-rojo svg m-0">Contact Us</h1>
                    <img src="<?php echo URL_PATH ?>/images/bandera-bolivia.svg" width="32" height="32" alt="bandera">
                </div>
                <div>
                    <div class="row">
                        <div class="col-lg-4 mb-4">
                            <div class="card mb-5 d-flex justify-content-between flex-column">
                                <div class="card-content-text mb-5">
                                    <img src="<?php echo URL_PATH ?>/images/contactanos/contactanos_350x200_pontecontacto.webp"
                                         class="img-fluid w-100 rounded-4 mb-5" alt="contactos">
                                    <h2 class="color-verde mb-4">Get in touch</h2>
                                    <p>
                                        We have a personalized service area to resolve queries and
                                        claims.
                                    </p>
                                </div>
                                <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-formulario"
                                   class="btn btn-lg btn-outline-red">Access the form</a>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <div class="card mb-5 d-flex justify-content-between flex-column">
                                <div class="card-content-text mb-5">
                                    <img src="<?php echo URL_PATH ?>/images/contactanos/contactanos_350x200_faq.webp"
                                         class="img-fluid w-100 rounded-4 mb-5" alt="preguntas">
                                    <h2 class="color-verde mb-4">FAQ</h2>
                                    <p>
                                        Find answers to the most common questions about our products and
                                        services.
                                    </p>
                                </div>
                                <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-frequentquestions"
                                   class="btn btn-lg btn-outline-red">See queries</a>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <div class="card mb-5 d-flex justify-content-between flex-column">
                                <div class="card-content-text mb-5">
                                    <img src="<?php echo URL_PATH ?>/images/contactanos/contactanos_350x200_dondeestamos.webp"
                                         class="img-fluid w-100 rounded-4 mb-5" alt="ubicacion">
                                    <h2 class="color-verde mb-4">Where are we located?</h2>
                                    <p>
                                        Learn more about our national headquarters. If you have any questions
                                        contact us.
                                    </p>
                                </div>
                                <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-locations"
                                   class="btn btn-lg btn-outline-red">See locations</a>
                            </div>
                        </div>
                    </div>
                </div>
    </section>
<?php elseif ($pais == 'ecu'): ?>
    <section class="seccion-interna-general">
        <div class="container seccion-contactanos">
            <div class="row">
                <div class="title mb-5">
                    <h1 class="color-rojo svg m-0">Contact Us</h1>
                    <img src="<?php echo URL_PATH ?>/images/bandera-ecuador.svg" width="32" height="32" alt="bandera">
                </div>
                <div>
                    <div class="row">
                        <div class="col-lg-4 mb-4">
                            <div class="card mb-5 d-flex justify-content-between flex-column">
                                <div class="card-content-text mb-5">
                                    <img src="<?php echo URL_PATH ?>/images/contactanos/contactanos_350x200_pontecontacto.webp"
                                         class="img-fluid w-100 rounded-4 mb-5" alt="contactos">
                                    <h2 class="color-verde mb-4">Get in touch</h2>
                                    <p>
                                        We have a personalized service area to resolve queries and
                                        claims.
                                    </p>
                                </div>
                                <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-formulario"
                                   class="btn btn-lg btn-outline-red">Access the form</a>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <div class="card mb-5 d-flex justify-content-between flex-column">
                                <div class="card-content-text mb-5">
                                    <img src="<?php echo URL_PATH ?>/images/contactanos/contactanos_350x200_faq.webp"
                                         class="img-fluid w-100 rounded-4 mb-5" alt="preguntas">
                                    <h2 class="color-verde mb-4">FAQ</h2>
                                    <p>
                                        Find answers to the most common questions about our products and
                                        services.
                                    </p>
                                </div>
                                <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-frequentquestions"
                                   class="btn btn-lg btn-outline-red">See queries</a>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <div class="card mb-5 d-flex justify-content-between flex-column">
                                <div class="card-content-text mb-5">
                                    <img src="<?php echo URL_PATH ?>/images/contactanos/contactanos_350x200_dondeestamos.webp"
                                         class="img-fluid w-100 rounded-4 mb-5" alt="ubicacion">
                                    <h2 class="color-verde mb-4">Where are we located?</h2>
                                    <p>
                                        Learn more about our national headquarters. If you have any questions
                                        contact us.
                                    </p>
                                </div>
                                <a href="<?php echo URL_PATH . '/' . $lang ?>/contactus/contactus-locations"
                                   class="btn btn-lg btn-outline-red">See locations</a>
                            </div>
                        </div>
                    </div>
                </div>
    </section>
<?php endif;

