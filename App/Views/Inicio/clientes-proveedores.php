<section class="seccion-interna-banner franja">
    <div class="slider-interna-banner">
        <div class="item">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_1920x500_desktop_generico.webp" class="img-fluid d-none d-lg-block" alt="desk">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_992x768_movil_generico.webp" class="img-fluid d-lg-none" alt="rwd">
        </div>
    </div>
</section>
<section class="seccion-interna-general">
    <div class="container seccion-acceso-proveedores px-5">
        <div class="row">
            <div class="title mb-5">
                <h1 class="color-rojo svg m-0">Proveedores y clientes</h1>
                <img src="<?php echo URL_PATH ?>/images/bandera-peru.svg" width="32" height="32" alt="bandera">
            </div>
        <div>
        <h2 class="svg text-center mb-5">Acceso a proveedores</h2>
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card bg-verde-40 p-5 mb-5 card-grid-xl d-flex justify-content-between flex-column card-rwd">
                    <div class="card-content-text mb-5">
                        <h2 class="h2-small text-center color-verde mb-4">B2M</h2>
                        <ul>
                            <li>
                                Realiza el pre-registro de tu factura (paso obligatorio para el pago de tu factura).
                            </li>
                            <li>
                                Visualiza el estado de tu factura.
                            </li>
                            <li>
                                Descarga de comprobantes de retención.<br><br>
                            </li>
                        </ul>
                    </div>
                    <a href="https://ebiz.pe/proveedores-alicorp/" class="btn btn-lg btn-red m-auto btn-top-rwd">Acceder a eBIZ</a>
                </div>
                <div class="row lista-download">
                    <div class="col-12">
                        <a href="javascript:;"  data-bs-toggle="modal" data-bs-target="#proveedor"><span>¿Quieres ser un nuevo proveedor?</span></a>
                    </div>
                    <div class="col-12">
                        <a href="javascript:;"  data-bs-toggle="modal" data-bs-target="#manual"><span>Descarga de manuales</span></a>
                    </div>
                    <div class="col-12">
                        <a href="<?php echo URL_STORAGE; ?>/media/PDF/ide-politica-de-calidad-e-inocuidad-de-los-alimentos-y-medio-ambiente-2026.pdf" target="_blank"><span>Política Integrada de los Sistemas de Gestión IDE</span></a>
                    </div>
                     <div class="col-12">
                        <a href="https://www.alicorp.com.pe/media/PDF/politica-integrada-sistemas-gestion-agosto-2026-gonzalo-uribe.pdf" target="_blank"><span>Política Integrada de los Sistemas de Gestión</span></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card bg-light p-5 mb-5 card-grid-xl d-flex justify-content-between flex-column card-rwd">
                    <div class="card-content-text mb-5">
                        <h2 class="h2-small text-center color-verde mb-4">Plataforma de mesa de servicios</h2>
                        <ul>
                            <li>
                                Conoce el detalle de tu pago.
                            </li>
                            <li>
                                Consulta la diferencia de importe entre lo facturado y lo publicado.
                            </li>
                            <li>
                                Solicita un comprobante de pago.
                            </li>
                            <li>
                                Otras consultas relacionadas con el pago de tu documento.
                            </li>
                        </ul>
                    </div>
                    <a href="https://mesadeservicioalicorp.com/" class="btn btn-lg btn-red m-auto btn-top-rwd">Acceder</a>
                </div>
                <div class="row lista-download">
                    <div class="col-12">
                        <a href="https://www.alicorp.com.pe/media/Guia compromisos eticos 2026 V10 - ESP.pdf" target="_blank">Guía de compromisos éticos</a>
                    </div>
                    <div class="col-12">
                        <a href="<?php echo URL_STORAGE; ?>/media/PDF/Clausula-Informativa-sobre-el-Tratamiento-de-Datos-Personales-al-Usar-Trato.pdf">Cláusula informativa sobre el tratamiento de datos personales al usar trato</a>
                    </div>



                    <div class="col-12">
                        <a href="https://www.alicorp.com.pe/media/PDF/Política Corporativa de Prevención del Fraude y Corrupción_V007_ESP.pdf" target="_blank">Política Corporativa de Prevención del Fraude y la Corrupción</a>
                    </div>
                    <div class="col-12">
                        <a href="https://www.alicorp.com.pe/media/documents/poliitica_de_abastecimiento_responsable_alicorp_2024.pdf">Política de Abastecimiento Responsable</a>
                    </div>
                    <div class="col-12">
                        <a href="https://www.alicorp.com.pe/media/documents/politica_de_sanciones_economicas-agosto2024.pdf">Política de Sanciones Económicas</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="seccion-interna-general bg-light">
    <div class="container px-5">
        <div class="row">
            <div class="col-12">
                <h2 class="svg text-center mb-5">Acceso a clientes</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-6">
                <img src="<?php echo URL_PATH ?>/images/proveedores/proveedores_480x200.webp" class="img-fluid w-100 rounded-4 mb-4" alt="proveedor">
            </div>
            <div class="col-xl-6 text-center">
                <h3 class="color-verde">¿Ya conoces nuestra plataforma insuma?</h3>
                <p>
                    Con ella puedes acceder a más de 800 productos de diferentes<br> categorías y marcas, para realizar tus pedidos y abastecer tu <br>negocio según tus tiempos y necesidades.
                </p>
                <p class="text-small">Haz tu pedido aquí</p>
                <a href=" https://www.insuma.com.pe/" class="btn btn-lg btn-red" target="_blank">Acceder a Insuma</a>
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
                    La evaluación se aplica de acuerdo a la actividad de la empresa: de servicios, comercializadoras, fabricantes y operadores logísticos. <a href="<?php echo URL_STORAGE; ?>/media/PDF/Requisitos%20para%20trabajar%20en%20Alicorp.pdf" target="_blank">Descargar los requisitos.</a>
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
                        <a href="<?php echo URL_PATH ?>/media/PDF/Exportar_o_Importar_cotizaciones_con_formato_Excel_2.pdf"><span>Exportar o importar cotizaciones con formato Excel</span></a>
                    </div>
                    <div class="col-12">
                        <a href="<?php echo URL_PATH ?>/media/PDF/Cotizaciones_con_petici%C3%B3n_de_ofertas.pdf"><span>Cotizaciones con petición de oferta</span></a>
                    </div>
                    <div class="col-12">
                        <a href="<?php echo URL_PATH ?>/media/PDF/Folleto-instructivo-recepcion-facturas-Alicorp.pdf"><span>Folleto instructivo recepción de facturas Alicorp</span></a>
                    </div>
                    <div class="col-12">
                        <a href="<?php echo URL_PATH ?>/media/PDF/Manual-de-navegacion-B2M.pdf"><span>Manual de usuario para proveedores B2M</span></a>
                    </div>
                    <div class="col-12">
                        <a href="<?php echo URL_PATH ?>/media/PDF/Manual-de-plataforma-de-Mesa-de-Servicios.pdf"><span>Manual de plataforma de mesa de servicios</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>