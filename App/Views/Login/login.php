<div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
     data-sidebar-position="fixed" data-header-position="fixed">
    <div class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
        <div class="d-flex align-items-center justify-content-center w-100">
            <div class="row justify-content-center w-100">
                <div class="col-md-8 col-lg-6 col-xxl-3">
                    <div class="card mb-0">
                        <div class="card-body">
                            <a class="text-nowrap logo-img text-center d-block py-3 w-100">
                                <img src="<?php echo URL_PATH; ?>/images/logo-alicorp-header.svg" alt=""
                                     class="bg-content-logo-alicorp"></a>
                            </a>
                            <p class="text-center">Alicorp Control</p>
                            <form method="post" action="">
                                <div class="mb-3">
                                    <label class="form-label" value="">Email</label>
                                    <input type="text" class="form-control" id="email" name="ingresoEmail">
                                </div>
                                <div class="mb-4">
                                    <label class="form-label" value="">Password</label>
                                    <input type="password" class="form-control" id="pwd" name="ingresoPassword">
                                </div>

                                <!-- reCAPTCHA -->
                                <div class="text-center" style="width: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                    <div class="recaptcha-container">
                                        <div class="g-recaptcha" data-sitekey="<?php echo KEY_WEB_RECAPCHA; ?>"></div>
                                    </div>
                                    <?php
                                    if ($msjrobot):
                                        ?>
                                        <div class="alert alert-danger" style="white-space: nowrap; color: #e74c3c; font-size: 16px; font-weight: bold; text-align: center; margin-top: 10px;">Por favor, verifica que no eres un robot.
                                        </div>
                                    <?php
                                    endif;
                                    ?>
                                </div>
                                <script src="https://www.google.com/recaptcha/api.js" async defer></script>

                                <br>
                                <input type="submit" class="btn btn-primary w-100 py-8 fs-4 mb-4 rounded-2"
                                       style="background-color:#4d4d4d;" value="Ingresar">
                                <?php
                                if ($msj):
                                    ?>
                                    <div class="alert alert-danger">Error al ingresar al sistema, el email o la
                                        contraseña no coinciden
                                    </div>
                                <?php
                                endif;
                                ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

