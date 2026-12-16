<section class="seccion-interna-banner franja">
    <div class="slider-interna-banner">
        <div class="item">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_1920x300_desktop_inversionistas_generico.webp"
                 class="img-fluid d-none d-lg-block h-300" alt="desk">
            <img src="<?php echo URL_PATH ?>/images/banner/hero_992x768_movil_inversionistas_generico.webp"
                 class="img-fluid d-lg-none" alt="rwd">
        </div>
    </div>
</section>
<section>
    <div class="container d-flex justify-content-center align-items-center">
        <div class="row">
            <h1 class="svg color-rojo text-center">Investors</h1>
            <div>
            </div>
</section>
            <section class="seccion-menu-tab-inversionista">
                <div class="container d-flex justify-content-center align-items-center">
                    <div class="row">
                        <div class="col-12">
                            <div class="menu-tab d-flex justify-content-center align-items-center">
                                <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="pills-01-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-01" type="button" role="tab"
                                                aria-controls="pills-01"
                                                aria-selected="true"><?php echo $data['nemotecnico']; ?></button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-02-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-02" type="button" role="tab"
                                                aria-controls="pills-02"
                                                aria-selected="false"><?php echo $datacori1['nemotecnico']; ?></button>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="seccion-content-tab-inversionista">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-01" role="tabpanel"
                                     aria-labelledby="pills-01-tab">
                                    <div class="row seccion-stock-informacion">
                                        <div class="col-lg-6 d-flex align-items-center">
                                            <div class="data-inversiones text-center">
                                                <span>Last</span>
                                                <p class="mb-4"><?php echo $data['fecha']; ?></p>
                                                <h2 class="mb-4"><?php echo "S/ ", str_replace(',', '.', $data['ultima']); ?></h2>
                                                <ul class="d-flex justify-content-around">
                                                    <li>
                                                        <span>Bid</span>
                                                        <?php echo "S/ ", str_replace(',', '.', $data['compra']); ?>
                                                    </li>
                                                    <li>
                                                        <span>Ask</span>
                                                        <?php echo "S/ ", str_replace(',', '.', $data['venta']); ?>
                                                    </li>
                                                    <li>
                                                        <span>Volume</span>
                                                        <?php echo str_replace('.', ',', $data['cantidad']); ?>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="content-estadistica ratio ratio-21x9">
                                                <iframe class="iframe-estadistica"
                                                        src="https://contenidos.valorfuturo.com/contenidos_vf/proyectos/clientes/alicorp/graficoAccion.asp?nemo=ALICORC1"></iframe>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row seccion-slider-stock">
                                        <div class="col-12">
                                            <div class="slider-items-dividendos owl-carousel owl-theme">
                                                 <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>22 Dec 2025</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 202,282,693</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.35</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>14 May 2025</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 218,752,522</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.38</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>16 May 2023</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 214,021,366</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.28</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>31 May 2022</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 213,645,000.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.25</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>16 September 2021</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 499,930,000.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.59</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>28 May 2021</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 213,645,000.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.25</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>10 September 2020</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 213,645,000.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.25</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>20 May 2019</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 205,099,248.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.24</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>25 May 2018</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 205,099,248.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.24</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>26 May 2017</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 119,641,228.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.14</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>27 May 2016</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 46,147,331.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.05</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>26 May 2014</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 102,549,624.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.12</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>27 May 2013</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 102,549,624.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.12</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>23 May 2012</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 162,370,238.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.19</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>23 May 2011</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 145,278,634.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.17</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>20 May 2010</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 110,000,000.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.13</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>20 May 2009</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 95,000,000.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.11</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>16 June 2008</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 42,000,000.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.05</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>03 May 2006</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 50,000,000.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.06</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="pills-02" role="tabpanel" aria-labelledby="pills-02-tab">
                                    <div class="row seccion-stock-informacion">
                                        <div class="col-lg-6 d-flex align-items-center">
                                            <div class="data-inversiones text-center">
                                                <span>Last</span>
                                                <p class="mb-4"><?php echo $datacori1['fecha']; ?></p>
                                                <h2 class="mb-4"><?php echo "S/ ", str_replace(',', '.', $datacori1['ultima']); ?></h2>
                                                <ul class="d-flex justify-content-around">
                                                    <li>
                                                        <span>Bid</span>
                                                        <?php echo "S/ ", str_replace(',', '.', $datacori1['compra']); ?>
                                                    </li>
                                                    <li>
                                                        <span>Ask</span>
                                                        <?php echo "S/ ", str_replace(',', '.', $datacori1['venta']); ?>
                                                    </li>
                                                    <li>
                                                        <span>Volume</span>
                                                        <?php echo str_replace('.', ',', $datacori1['cantidad']); ?>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="content-estadistica ratio ratio-21x9">
                                                <iframe class="iframe-estadistica"
                                                        src="https://contenidos.valorfuturo.com/contenidos_vf/proyectos/clientes/alicorp/graficoAccion.asp?nemo=ALICORI1"></iframe>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row seccion-slider-stock">
                                        <div class="col-12">
                                            <div class="slider-items-dividendos owl-carousel owl-theme">
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>14 May 2025</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 218,752,522</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.38</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>16 May 2023</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 214,021,366</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.28</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>31 May 2022</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 213,645,000.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.25</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>16 September 2021</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 499,930,000.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.59</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>28 May 2021</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 213,645,000.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.25</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>10 September 2020</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 213,645,000.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.25</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>20 May 2019</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 205,099,248.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.24</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>25 May 2018</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 205,099,248.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.24</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>26 May 2017</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 119,641,228.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.14</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>27 May 2016</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 46,147,331.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.05</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>26 May 2014</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 102,549,624.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.12</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>27 May 2013</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 102,549,624.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.12</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>23 May 2012</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 162,370,238.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.19</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>23 May 2011</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 145,278,634.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.17</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>20 May 2010</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 110,000,000.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.13</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>20 May 2009</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 95,000,000.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.11</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>16 June 2008</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 42,000,000.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.05</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="box-content-item">
                                                        <div class="date mb-3"><span>03 May 2006</span></div>
                                                        <div class="amount mb-3">Amount<span>S/ 50,000,000.00</span>
                                                        </div>
                                                        <div class="by-stock">
                                                            <div class="text-stock">S/ per share</div>
                                                            <div class="amount-stock">S/ 0.06</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="seccion-kit-v2">
                <div class="container">
                    <div class="row seccion-highlights card-grid justify-content-center pb-2">
                        <div class="col-lg-6 col-xl-3 mb-4 wow fadeIn" data-wow-delay=".1s" data-wow-duration="1s">

                            <div class="card card-grid card-bg-scale">
                                <div class="card-overlay-image">
                                    <img src="<?php echo URL_PATH ?>/images/inversionistas/inversionistas-highlights-informacionfinanciera.webp"
                                         class="img-fluid w-100" alt="financiera">
                                </div>
                                <div class="card-img-overlay d-flex p-3 p-sm-4">
                                    <div class="position-relative d-flex align-items-end w-100">
                                        <div class="card-info-header w-100">
                                            <h2 class="h2-small text-white text-left lh-sm">Financial <br> Reporting
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <ul>
                                <li><a href="/en/investors/financial-information">Financial Information</a></li>
                                <li><a href="/en/investors/presentations">Other Presentations</a></li>
                                <li><a href="/en/investors/annual-report"> Annual Reports</a></li>
                            </ul>
                        </div>
                        <div class="col-lg-6 col-xl-3 mb-4 wow fadeIn" data-wow-delay=".2s" data-wow-duration="2s">

                            <div class="card card-grid card-bg-scale">
                                <div class="card-overlay-image">
                                    <img src="<?php echo URL_PATH ?>/images/inversionistas/inversionistas-highlights-memoriaanual.webp"
                                         class="img-fluid w-100" alt="memoria">
                                </div>
                                <div class="card-img-overlay d-flex p-3 p-sm-4">
                                    <div class="position-relative d-flex align-items-end w-100">
                                        <div class="card-info-header w-100">
                                            <h2 class="h2-small text-white text-left lh-sm">Investor <br> Information
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <ul>
                                <li><a href="/en/investors/significant-events"> Significant Events</a></li>
                                <li><a href="/en/investors/analysts-coverage">Analyst Coverage</a></li>
                                <li><a href="/en/investors/frequent-questions">Frequently Asked Questions</a></li>
                            </ul>
                        </div>
                        <div class="col-lg-6 col-xl-3 mb-4 wow fadeIn" data-wow-delay=".1s" data-wow-duration="1s">
                            <div class="card card-grid card-bg-scale">
                                <div class="card-overlay-image">
                                    <img src="<?php echo URL_PATH ?>/images/inversionistas/inversionistas-highlights-gobiernocorporativo.webp"
                                         class="img-fluid w-100" alt="gobierno">
                                </div>
                                <div class="card-img-overlay d-flex p-3 p-sm-4">
                                    <div class="position-relative d-flex align-items-end w-100">
                                        <div class="card-info-header w-100">
                                            <h2 class="h2-small text-white text-left lh-sm">Corporate <br>Governance
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <ul>
                                <li><a href="/en/investors/corporate-governance">Our Corporate Governance</a></li>
                                <li><a href="/en/investors/board-of-directors">Board of Directors</a></li>
                                <li><a href="/en/investors/committees">Committees</a></li>
                                <li><a href="/en/investors/executives">Management</a></li>
                                <li><a href="/en/investors/documents">Documentation</a></li>
                                <li><a href="/en/investors/shareholders-meetings">Shareholders’ Meeting</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>
            <section class="seccion-kit ">
                <div class="container">
                    <div class="row seccion-kit-inversionistas pt-3">
                        <div class="col-12 text-center mb-5">
                            <h2 class="svg mb-5">Investor Kit</h2>
                            <p>Learn more about Alicorp by downloading our investor kit, which includes everything you
                                need to know more about us and our management.</p>
                        </div>
                        <div class="slider-kit-inversionistas owl-carousel owl-theme">
                            <?php foreach ($total as $documento): ?>
                                <?php if (!preg_match('/update/i', $documento['titulo'])): ?>
                                    <div class="item">
                                        <div class="card-inversionistas d-flex justify-content-between flex-column">
                                            <h3>
                                                <?php echo htmlspecialchars($documento['titulo']); ?>
                                            </h3>
                                            <a href="<?php echo htmlspecialchars(resolve_public_file_url($documento['url_pdf']), ENT_QUOTES, 'UTF-8'); ?>"
                                               target="_blank">Download</a>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <?php $ultimoDocumento = $documento; ?>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php if (isset($ultimoDocumento)): ?>
                        <div class="row seccion-kit-inversionistas-descarga d-flex justify-content-center">
                            <div class="col-12 col-lg-6 text-center">
                                <p class="text-small"><?php echo htmlspecialchars($ultimoDocumento['titulo']); ?></p>
                                <a href="<?php echo htmlspecialchars(resolve_public_file_url($ultimoDocumento['url_pdf']), ENT_QUOTES, 'UTF-8'); ?>"
                                   class="btn btn-xl btn-red mb-4" target="_blank">Download complete kit</a>
                                <p class="text-small color-verde">The kit includes: Earnings Report, Financial
                                    Statements, Notes to the Financial Statements, Conference Call and 2024 Corporate
                                    Presentation.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="row mb-5 pb-5">
                        <div class="col-12">
                            <div class="alert-message-inversionistas d-flex justify-content-center align-items-center"
                                 role="alert">
                                <p>To access Alicorp's public information that is published on the SMV stock market
                                    portal, you can click the following <a
                                            href="https://www.smv.gob.pe/SIMV/Frm_HechosDeImportancia?data=AEC85625CCC24CEF792DAE7794ED2132F7CFCB8B1C"
                                            target="_blank">[ link ]</a></p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <p class="text-center">
                                If you have any questions, please contact us at <a
                                        href="mailto:InvestorRelations@alicorp.com.pe">InvestorRelations@alicorp.com.pe</a>
                            </p>
                        </div>
                    </div>
                </div>
            </section>
