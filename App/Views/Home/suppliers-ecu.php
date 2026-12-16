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
                <h1 class="color-rojo svg m-0">Suppliers and clients</h1>
                <img src="<?php echo URL_PATH ?>/images/bandera-ecuador.svg" width="32" height="32" alt="bandera">
            </div>
        <div>
        <h2 class="svg text-center mb-5">Access to suppliers</h2>
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card bg-verde-40 p-5 mb-5 card-grid-xl d-flex justify-content-between flex-column card-rwd">
                    <div class="card-content-text mb-5 ">
                        <h2 class="h2-small text-center color-verde mb-2">B2M</h2>
                        
                        <ul>
                            <li>
                                Pre-register your invoice (mandatory step to pay your invoice).
                            </li>
                            <li>
                                View the status of your invoice.
                            </li>
                            <li>
                                Download withholding receipts.<br><br>
                            </li>
                        </ul>
                    </div>
                    <a href="https://ebiz.pe/proveedores-alicorp/" target="_blank" class="btn btn-lg btn-red m-auto btn-top-rwd">Access eBIZ</a>
                </div>
                <div class="row lista-download">
                    <div class="col-12">
                        <a href="javascript:;"  data-bs-toggle="modal" data-bs-target="#proveedor"><span>Do you want to be a new supplier?</span></a>
                    </div>
                    <div class="col-12">
                        <a href="javascript:;"  data-bs-toggle="modal" data-bs-target="#manual"><span>Download manuals</span></a>
                    </div>
                    <div class="col-12">
                        <a href="<?php echo URL_PATH ?>/media/PDF/politica_integrada_de_los_sistemas_de_gestion.pdf" target="_blank"><span>Integrated Managemente Systems Policy</span></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card bg-light p-5 mb-5 card-grid-xl d-flex justify-content-between flex-column card-rwd">
                    <div class="card-content-text mb-5 ">
                        <h2 class="h2-small text-center color-verde mb-4">Service Desk Platform</h2>
                        <ul>
                            <li>
                                Know the details of your payment.
                            </li>
                            <li>
                                Check the difference in amount between what was invoiced and what was published.
                            </li>
                            <li>
                               Request payment receipt.
                            </li>
                            <li>
                                Other queries related to the payment of your document.
                            </li>
                        </ul>
                    </div>
                    <a href="https://mesadeservicioalicorp.com/" class="btn btn-lg btn-red m-auto btn-top-rwd" target="_blank">Access</a>
                </div>
                <div class="row lista-download">
                    <div class="col-12">
                        <a href="https://www.alicorp.com.pe/media/PDF/Guia compromisos eticos 2026 V10 - ING.pdf">Guide to ethical commitments</a>
                    </div>
                    <div class="col-12">
                        <a href="<?php echo URL_STORAGE; ?>/media/PDF/Clausula-Informativa-sobre-el-Tratamiento-de-Datos-Personales-al-Usar-Trato.pdf">Information clause on the processing of personal data when using treatment</a>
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
                <h4 class="modal-title text-center" id="exampleModalLabel">Do you want to be a new supplier?</h4>
                <h3 class="color-verde text-center mb-4">1. Quality approval or equivalent</h3>
                <p>
                    It includes the certification of the company in the following aspects: financial situation and legal obligations, operational capacity and quality and environmental management.
                    <br><br>
                    The evaluation is applied according to the company's activity: services, marketers, manufacturers and logistics operators. <a href="<?php echo URL_PATH ?>/media/PDF/requisitos_para_trabajar_con_licorp_proveedores.pdf">Download the requirements.</a>
                </p>
                <h3 class="color-verde text-center mt-4">2. Association of good entrepreneurs (ABE)</h3>
                <p>
                    At Alicorp, we support labor social responsibility and extend this philosophy to our suppliers, who must obtain ABE certification in good labor practices. For more information about this certification, contact ABE at <a href="mailto:abe@amcham.org.pe"> abe@amcham.org.pe</a>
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
                <h4 class="modal-title text-center" id="exampleModalLabel">Supplier manuals</h4>
                <div class="row lista-download pt-4">
                    <div class="col-12">
                        <a href="<?php echo URL_PATH ?>/media/PDF/Exportar_o_Importar_cotizaciones_con_formato_Excel_2.pdf"><span>Export or import quotes with Excel format</span></a>
                    </div>
                    <div class="col-12">
                        <a href="<?php echo URL_PATH ?>/media/PDF/Cotizaciones_con_petici%C3%B3n_de_ofertas.pdf"><span>Quotes with request for offer</span></a>
                    </div>
                    <div class="col-12">
                        <a href="<?php echo URL_PATH ?>/media/PDF/Folleto-instructivo-recepcion-facturas-Alicorp.pdf"><span>Instructional brochure for receipt of Alicorp invoices</span></a>
                    </div>
                    <div class="col-12">
                        <a href="<?php echo URL_STORAGE; ?>/media/PDF/ecuador_manual_portal_de_proveedores_ecuador.pdf"><span>User Manual for B2M Suppliers</span></a>
                    </div>
                    <div class="col-12">
                        <a href="<?php echo URL_PATH ?>/media/PDF/Manual-de-plataforma-de-Mesa-de-Servicios.pdf"><span>Service Desk Platform Manual</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>