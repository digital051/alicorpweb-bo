<?php
$lang = $_SESSION['alicorp']['lang'];
$pais = $_SESSION['alicorp']['pais'];
$country = $_SESSION['alicorp']['country'];
//$idIdioma = $_SESSION['alicorp']['idIdioma'];
?>
<section class="seccion-interna-banner franja">
    <div class="slider-interna-banner">
        <div class="item">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_1920x500_desktop_generico.webp" class="img-fluid d-none d-lg-block" alt="desk">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_992x768_movil_generico.webp" class="img-fluid d-lg-none" alt="rwd">
        </div>
    </div>
</section>
<section class="seccion-interna-general">
    <div class="container seccion-ponte-contacto">
        <div class="row">
            <div class="title mb-5">
                <h1 class="color-rojo svg m-0">Get in touch</h1>
                <?php if ($country == 'Perú'): ?>
                    <img src="<?php echo URL_PATH ?>/images/bandera-peru.svg" width="32" height="32" alt="bandera">
                <?php elseif ($country == 'Bolivia'): ?>
                    <img src="<?php echo URL_PATH ?>/images/bandera-bolivia.svg" width="32" height="32" alt="bandera">
                <?php elseif ($country == 'Ecuador'): ?>
                    <img src="<?php echo URL_PATH ?>/images/bandera-ecuador.svg" width="32" height="32" alt="bandera">
                <?php else: ?>
                    <img src="<?php echo URL_PATH ?>/images/bandera-peru.svg" width="32" height="32" alt="bandera">
                <?php endif; ?>
            </div>
            <div>
                <?php if ($country == 'Perú'): ?>
                    <div class="row">
                        <div class="col-lg-6 text-center">
                            <div class="box-content">
                                <h2>Telephone exchange</h2>
                                <p class="color-darkest">Oficinas Callao</p>
                            </div>
                            <h4 class="color-verde">+ 511 315 0800</h4>
                        </div>
                        <div class="col-lg-6 text-center">
                            <div class="box-content">
                                <h2>Customer service</h2>
                                <p class="color-darkest">Administrative offices</p>
                            </div>
                            <h4 class="color-verde">+ 511 708 9300</h4>
                        </div>
                    </div>
                <?php elseif ($country == 'Bolivia'): ?>
                    <div class="row d-flex justify-content-center">
                        <div class="col-lg-6 text-center">
                            <div class="box-content">
                                <h2>Customer service</h2>
                                <p class="color-darkest"></p>
                            </div>
                            <h4 class="color-verde">800 10 8080</h4>
                        </div>
                    </div>
                <?php elseif ($country == 'Ecuador'): ?>
                    <div class="row d-flex justify-content-center">
                        <div class="col-lg-6 text-center">
                            <div class="box-content">
                                <h2></h2>
                                <p class="color-darkest"></p>
                            </div>
                            <h4 class="color-verde">(593) 4601-7890</h4>
                        </div>
                    </div>
                <?php else: ?>
                <?php endif; ?>
            </div>
            <div class="container seccion-form-ponte-contacto">
                <div class="row mb-5">
                    <div class="col-12">
                        <h2 class="text-center mb-5">Contact us</h2>
                    </div>
                </div>
                <form action="" name="form-contacto" id="form-contacto" method="POST">
                    <input type="hidden" name="pais" value="<?php echo $country; ?>">
                    <div class="row mb-5">
                        <div class="col-lg-4 mb-4">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="nombre" name="nombre" placeholder="">
                                <label for="nombre">Name *</label>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="apellido" name="apellido" placeholder="">
                                <label for="apellido">Last name *</label>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" id="email" name="email" placeholder="">
                                <label for="email">Mail *</label>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="motivo" name="motivo">
                                    <option selected disabled>Select an option</option>
                                    <option value="Consultas">Consultations</option>
                                    <option value="Reclamos">Claims</option>
                                    <option value="Clientes">Customers</option>
                                    <option value="Nuevo Cliente">New Customer</option>
                                    <option value="Proveedores">Suppliers</option>
                                    <option value="Otros">Others</option>
                                </select>
                                <label for="motivo">Reason for contact*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="telefono" name="telefono" placeholder="">
                                <label for="telefono">Phone</label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-floating">
                        <textarea class="form-control" id="comentario" style="height: 100px"
                                  name="comentario" placeholder=""></textarea>
                                <label for="comentario">Comment *</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-5">
                        <div class="col-xl-5 m-auto">
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input is-invalid" type="checkbox" value="s"
                                               id="politica" name="politica">
                                        <label class="form-check-label small" for="politica">
                                            I have read and accepted the <a
                                                    href="<?php echo URL_PATH ?>/pe/en/privacy-policies"
                                                    target="_blank">Alicorp privacy policy</a>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input is-invalid" type="checkbox" value="s"
                                               id="consentimiento" name="consentimiento">
                                        <label class="form-check-label small" for="consentimiento">
                                            I have read and accepted the <a
                                                    href="<?php echo URL_PATH ?>/pe/en/terms-and-conditions"
                                                    target="_blank">consent for additional uses</a>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- reCAPTCHA -->
                    <div class="recaptcha-container text-center">
                        <div class="g-recaptcha" data-sitekey="<?php echo KEY_WEB_RECAPCHA; ?>"></div>
                    </div>
                    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                    <br>
                    <div class="row">
                        <div class="col-12 text-center">
                            <input type="submit" class="btn btn-red btn-md" value="Send">
                        </div>
                    </div>
                    <br><div class="alert alert-success text-lg-center mt-2" id="msjok" style="display:none"> Sent Correctly</div>
                    <div class="alert alert-danger text-center mt-2" id="msjrobot" style="display:none; width: 50%; margin: 10px auto;">
                        Please verify that you are not a robot.
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
