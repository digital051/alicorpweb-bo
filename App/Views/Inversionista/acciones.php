<section class="seccion-interna-banner franja">
    <div class="slider-interna-banner">
        <div class="item">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_1920x300_desktop_inversionistas_generico.webp" class="img-fluid d-none d-lg-block h-300" alt="desk">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_992x768_movil_inversionistas_generico.webp" class="img-fluid d-lg-none" alt="rwd">
        </div>
    </div>
</section>
<section>
    <div class="container d-flex justify-content-center align-items-center">
        <div class="row">
            <h1 class="svg color-rojo text-center">Información de la Acción</h1>
        <div>
    </div>
</section>
<section class="seccion-menu-tab-inversionista">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="menu-tab menu-tab-border d-flex justify-content-center align-items-center">
                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-01-tab" data-bs-toggle="pill" data-bs-target="#pills-01" type="button" role="tab" aria-controls="pills-01" aria-selected="true"><?php echo $data['nemotecnico'];?></button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-02-tab" data-bs-toggle="pill" data-bs-target="#pills-02" type="button" role="tab" aria-controls="pills-02" aria-selected="false"><?php echo $datacori1['nemotecnico'];?></button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="seccion-content-tab-inversionista content-tab-border">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-01" role="tabpanel" aria-labelledby="pills-01-tab">
                        <div class="row seccion-stock-informacion">
                            <div class="col-lg-6 d-flex align-items-center">
                                <div class="data-inversiones text-center">
                                    <span>última</span>
                                    <p class="mb-4"><?php echo $data['fecha'];?></p>
                                    <h2 class="mb-4"><?php echo "S/ ",$data['ultima'];?></h2>
                                    <ul class="d-flex justify-content-around">
                                        <li>
                                            <span>Compra</span>
                                            <?php echo "S/ ",$data['compra'];?>
                                        </li>
                                        <li>
                                            <span>Venta</span>
                                            <?php echo "S/ ",$data['venta'];?>
                                        </li>
                                        <li>
                                            <span>Volumen</span>
                                            <?php echo "S/ ",$data['cantidad'];?>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="content-estadistica ratio ratio-21x9">
                                    <iframe class="iframe-estadistica" src="https://contenidos.valorfuturo.com/contenidos_vf/proyectos/clientes/alicorp/graficoAccion.asp?nemo=ALICORC1"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-02" role="tabpanel" aria-labelledby="pills-02-tab">
                        <div class="row seccion-stock-informacion">
                            <div class="col-lg-6 d-flex align-items-center">
                                <div class="data-inversiones text-center">
                                    <span>última</span>
                                    <p class="mb-4"><?php echo $datacori1['fecha'];?></p>
                                    <h2 class="mb-4"><?php echo "S/ ",$datacori1['ultima'];?></h2>
                                    <ul class="d-flex justify-content-around">
                                        <li>
                                            <span>Compra</span>
                                            <?php echo "S/ ",$datacori1['compra'];?>
                                        </li>
                                        <li>
                                            <span>Venta</span>
                                            <?php echo "S/ ",$datacori1['venta'];?>
                                        </li>
                                        <li>
                                            <span>Volumen</span>
                                            <?php echo "S/ ",$datacori1['cantidad'];?>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="content-estadistica ratio ratio-21x9">
                                    <iframe class="iframe-estadistica" src="https://contenidos.valorfuturo.com/contenidos_vf/proyectos/clientes/alicorp/graficoAccion.asp?nemo=ALICORC1"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row seccion-slider-stock">
            <div class="col-12">
                <div class="slider-items-dividendos owl-carousel owl-theme">
                    <div class="item">
                        <div class="box-content-item">
                            <div class="date mb-3"><span>16 Mayo 2023</span></div>
                            <div class="amount mb-3">Monto<span>S/ 214,021,000.00</span></div>
                            <div class="by-stock">
                                <div class="text-stock">S/ por acción</div>
                                <div class="amount-stock">S/ 0.28</div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="box-content-item">
                            <div class="date mb-3"><span>31 Mayo 2022</span></div>
                            <div class="amount mb-3">Monto<span>S/ 213,645,000.00</span></div>
                            <div class="by-stock">
                                <div class="text-stock">S/ por acción</div>
                                <div class="amount-stock">S/ 0.25</div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="box-content-item">
                            <div class="date mb-3"><span>16 Setiembre 2021</span></div>
                            <div class="amount mb-3">Monto<span>S/ 499,930,000.00</span></div>
                            <div class="by-stock">
                                <div class="text-stock">S/ por acción</div>
                                <div class="amount-stock">S/ 0.59</div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="box-content-item">
                            <div class="date mb-3"><span>28 Mayo 2021</span></div>
                            <div class="amount mb-3">Monto<span>S/ 213,645,000.00</span></div>
                            <div class="by-stock">
                                <div class="text-stock">S/ por acción</div>
                                <div class="amount-stock">S/ 0.25</div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="box-content-item">
                            <div class="date mb-3"><span>10 Setiembre 2020</span></div>
                            <div class="amount mb-3">Monto<span>S/ 213,645,000.00</span></div>
                            <div class="by-stock">
                                <div class="text-stock">S/ por acción</div>
                                <div class="amount-stock">S/ 0.25</div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="box-content-item">
                            <div class="date mb-3"><span>20 Mayo 2019</span></div>
                            <div class="amount mb-3">Monto<span>S/ 205,099,248.00</span></div>
                            <div class="by-stock">
                                <div class="text-stock">S/ por acción</div>
                                <div class="amount-stock">S/ 0.24</div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="box-content-item">
                            <div class="date mb-3"><span>25 Mayo 2018</span></div>
                            <div class="amount mb-3">Monto<span>S/ 205,099,248.00</span></div>
                            <div class="by-stock">
                                <div class="text-stock">S/ por acción</div>
                                <div class="amount-stock">S/ 0.24</div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="box-content-item">
                            <div class="date mb-3"><span>26 Mayo 2017</span></div>
                            <div class="amount mb-3">Monto<span>S/ 119,641,228.00</span></div>
                            <div class="by-stock">
                                <div class="text-stock">S/ por acción</div>
                                <div class="amount-stock">S/ 0.14</div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="box-content-item">
                            <div class="date mb-3"><span>27 Mayo 2016</span></div>
                            <div class="amount mb-3">Monto<span>S/ 46,147,331.00</span></div>
                            <div class="by-stock">
                                <div class="text-stock">S/ por acción</div>
                                <div class="amount-stock">S/ 0.05</div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="box-content-item">
                            <div class="date mb-3"><span>26 Mayo 2014</span></div>
                            <div class="amount mb-3">Monto<span>S/ 102,549,624.00</span></div>
                            <div class="by-stock">
                                <div class="text-stock">S/ por acción</div>
                                <div class="amount-stock">S/ 0.12</div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="box-content-item">
                            <div class="date mb-3"><span>27 Mayo 2013</span></div>
                            <div class="amount mb-3">Monto<span>S/ 102,549,624.00</span></div>
                            <div class="by-stock">
                                <div class="text-stock">S/ por acción</div>
                                <div class="amount-stock">S/ 0.12</div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="box-content-item">
                            <div class="date mb-3"><span>23 Mayo 2012</span></div>
                            <div class="amount mb-3">Monto<span>S/ 162,370,238.00</span></div>
                            <div class="by-stock">
                                <div class="text-stock">S/ por acción</div>
                                <div class="amount-stock">S/ 0.19</div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="box-content-item">
                            <div class="date mb-3"><span>23 Mayo 2011</span></div>
                            <div class="amount mb-3">Monto<span>S/ 145,278,634.00</span></div>
                            <div class="by-stock">
                                <div class="text-stock">S/ por acción</div>
                                <div class="amount-stock">S/ 0.17</div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="box-content-item">
                            <div class="date mb-3"><span>20 Mayo 2010</span></div>
                            <div class="amount mb-3">Monto<span>S/ 110,000,000.00</span></div>
                            <div class="by-stock">
                                <div class="text-stock">S/ por acción</div>
                                <div class="amount-stock">S/ 0.13</div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="box-content-item">
                            <div class="date mb-3"><span>20 Mayo 2009</span></div>
                            <div class="amount mb-3">Monto<span>S/ 95,000,000.00</span></div>
                            <div class="by-stock">
                                <div class="text-stock">S/ por acción</div>
                                <div class="amount-stock">S/ 0.11</div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="box-content-item">
                            <div class="date mb-3"><span>16 Junio 2008</span></div>
                            <div class="amount mb-3">Monto<span>S/ 42,000,000.00</span></div>
                            <div class="by-stock">
                                <div class="text-stock">S/ por acción</div>
                                <div class="amount-stock">S/ 0.05</div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="box-content-item">
                            <div class="date mb-3"><span>03 Mayo 2006</span></div>
                            <div class="amount mb-3">Monto<span>S/ 50,000,000.00</span></div>
                            <div class="by-stock">
                                <div class="text-stock">S/ por acción</div>
                                <div class="amount-stock">S/ 0.06</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>