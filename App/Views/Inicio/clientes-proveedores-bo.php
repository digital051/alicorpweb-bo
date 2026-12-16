<section class="seccion-interna-banner franja">
    <div class="slider-interna-banner">
        <div class="item">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_1920x500_desktop_generico.webp" class="img-fluid d-none d-lg-block" alt="desk">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_992x768_movil_generico.webp" class="img-fluid d-lg-none" alt="rwd">
        </div>
    </div>
</section>
<section class="seccion-interna-general">
    <div class="container seccion-acceso-proveedores">
        <div class="row">
            <div class="title mb-5">
                <h1 class="color-rojo svg m-0">Proveedores y clientes</h1>
                <img src="<?php echo URL_PATH ?>/images/bandera-bolivia.svg" width="32" height="32" alt="bandera">
            </div>
        <div>
        <h2 class="svg text-center mb-5">Acceso a proveedores</h2>
        <div class="row d-flex justify-content-center">
            <div class="col-xl-8 mb-4">
                <div class="card bg-light p-5 mb-5 card-grid-lg d-flex justify-content-between flex-column">
                    <div class="card-content-text mb-5">
                        <h2 class="h2-small text-center color-verde mb-2">Portal de proveedores</h2>
                        <h2 class="h2-small text-center color-verde mb-4">iProvider</h2>
                        <ul>
                            <li>
                                Realiza el pre-registro de tu factura (paso obligatorio para el pago de tu factura).
                            </li>
                            <li>
                               Vizualiza el estado de tu factura.
                            </li>
                            <li>
                                Descarga de comprobantes de retención.
                            </li>
                        </ul>
                    </div>
                    <div class="col-12 text-center">
                        <a href="https://i-provider-alicorp-bo.csticorp.biz/aliconsumo/Alicorp/Seguridad/Login" target="_blank" class="btn btn-xl btn-red mx-2 mb-4">Aliconsumo</a>
                        <a href="https://i-provider.csticorp.biz/portal/Alicorp/Seguridad/Login" target="_blank" class="btn btn-xl btn-red mx-2 mb-4">Industrias del aceite</a>
                    </div>
                </div>
                <div class="row lista-download">
                    <div class="col-12">
                        <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#proveedor"><span>¿Quieres ser un nuevo proveedor?</span></a>
                    </div>
                    <div class="col-12">
                        <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#manual"><span>Descarga de manuales</span></a>
                    </div>
                    <div class="col-12">
                        <a href="https://www.alicorp.com.pe/media/Guia compromisos eticos 2026 V10 - ESP.pdf">Guía de compromisos éticos</a>
                    </div>
                    <div class="col-12">
                        <a href="<?php echo URL_STORAGE; ?>/media/PDF/Clausula-Informativa-sobre-el-Tratamiento-de-Datos-Personales-al-Usar-Trato.pdf">Cláusula informativa sobre el tratamiento de datos personales al usar trato</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="modal fade" id="proveedor" tabindex="-1" aria-labelledby="proveedor" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 class="modal-title text-center" id="exampleModalLabel">¿Quieres ser un nuevo proveedor?</h4>
                <h3 class="color-verde text-center mb-4">1. Homologación de calidad o equivalente</h3>
                <p>
                    Comprende la certificación de la empresa en los siguientes aspectos: situación financiera y obligaciones legales, capacidad operativa y gestión de la calidad y del medio ambiente.
                    <br><br>
                    La evaluación se aplica de acuerdo a la actividad de la empresa: de servicios, comercializadoras, fabricantes y operadores logísticos. <a href="<?php echo URL_PATH ?>/media/PDF/requisitos_para_trabajar_con_licorp_proveedores.pdf">Descargar los requisitos.</a>
                </p>
                <h3 class="color-verde text-center mt-4">2. Asociación de buenos emprendedores (ABE)</h3>
                <p>
                    En Alicorp, apoyamos la responsabilidad social laboral y extendemos esta filosofía a nuestros proveedores, quienes deben obtener la certificación ABE en buenas prácticas laborales. Para más información sobre esta certificación, contáctate con ABE al <a href="mailto:abe@amcham.org.pe"> abe@amcham.org.pe</a>
                </p>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="manual" tabindex="-1" aria-labelledby="manual" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body seccion-interna-general">
                <h4 class="modal-title text-center" id="exampleModalLabel">Manuales para proveedores</h4>
                <div class="row lista-download pt-4">
                    <div class="col-12">
                        <a href="<?php echo URL_STORAGE; ?>/media/PDF/manual_portal_proveedores_bolivia.pdf" target="_blank"><span>Manual de usuario para proveedores iProvider</span></a>
                    </div>
                    <div class="col-12">
                        <a href="<?php echo URL_STORAGE; ?>/media/PDF/manual_plataforma_mesa_servicios_bolivia.pdf" target="_blank"><span>Manual de plataforma de mesa de servicios</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>