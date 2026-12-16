<style>
    /* (A) MATERIAL ICONS */
.aWrap .svg-inline--fa {
  color: white !important;
}

/* (B) WRAPPER */
.aWrap {
  font-family: Arial, Helvetica, sans-serif;
  display: flex;
  align-items: center;
  justify-content: space-between;
  /* allow buttons to wrap into another row on small screens */
  /* flex-wrap: wrap; */
  width: 550px;
  max-width: 100%;
  padding: 10px 30px;
  margin: 5px 0;
  border-radius: 10px;
  background: black;
  gap: 1rem;
}

.aWrap,
.aWrap * {
  box-sizing: border-box;
}

/* (C) PLAY/PAUSE BUTTON */
.aPlay {
  padding: 0;
  margin: 0;
  background: 0;
  border: 0;
  cursor: pointer;
}

/* (D) TIME */
.aCron {
      font-size: 10px;
    color: #cbcbcb;
    margin: 0px 2px;
}

/* (E) RANGE SLIDERS */
/* (E1) HIDE DEFAULT */
.aWrap input[type="range"] {
  appearance: none;
  border: none;
  outline: none;
  box-shadow: none;
  width: 150px;
  padding: 0;
  margin: 0;
  background: 0;
}

.range,
.range-volume {
  position: relative;
  display: flex;
  align-items: center;
}

.range input,
.range-volume input {
  position: relative;
  z-index: 1;
}

.range .change-range,
.range-volume .change-range {
  position: absolute;
  left: 0;
  top: 0;
  height: 10px;
  width: 0px;
  background-color: var(--color-rojo);
  border-radius: 10px 0 0 10px;
}

.range-volume .change-range {
  height: 10px;
  width: 95%;
}

.under-ranger {
  position: absolute;
  left: 0;
  top: 0;
  height: 10px;
  width: 100%;
  background-color: rgb(63, 63, 63);
  border-radius: 10px;
}

.range-volume .under-ranger {
  height: 10px;
}

.aWrap input[type="range"]::-webkit-slider-thumb {
  appearance: none;
}

/* (E2) CUSTOM SLIDER TRACK */
.aWrap input[type="range"]::-webkit-slider-runnable-track {
  background: transparent;
  height: 6px;
  border-radius: 10px;
}

/* (E3) CUSTOM SLIDER BUTTON */
.aWrap input[type="range"]::-webkit-slider-thumb {
  width: 16px;
  height: 16px;
  border-radius: 50%;
  border: 0;
  background: #fff;
  position: relative;
  cursor: pointer;
  margin-top: -5px;
}

.aWrap input[type="range"]::-moz-range-thumb {
  width: 16px;
  height: 16px;
  border-radius: 50%;
  border: 0;
  background: #fff;
  position: relative;
  cursor: pointer;
  margin-top: -5px;
}

/* (F) VOLUME */
.aVolIco {
  margin: 0 10px;
  cursor: pointer;
}

input.aVolume {
  width: 100px !important;
}

.aVolume::-webkit-slider-runnable-track {
  height: 10px !important;
}

.aVolume::-webkit-slider-thumb {
  margin-top: -3px !important;
}

.aVolume::-moz-range-thumb {
  margin-top: -3px !important;
}

.volume-container {
  display: flex;
  align-items: center;
}

</style>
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
            <h1 class="svg color-rojo text-center">Financial Information</h1>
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
                            <button class="nav-link active" id="pills-01-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-01" type="button" role="tab" aria-controls="pills-01"
                                    aria-selected="true">Financial Statements
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-02-tab" data-bs-toggle="pill" data-bs-target="#pills-02"
                                    type="button" role="tab" aria-controls="pills-02" aria-selected="false">Conference
                                Calls
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="seccion-content-tab-inversionista content-tab-border no-bg">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="row">
                    <div class="col-12">
                        <div class="tab-content" id="pills-tabContent">

                            <!-- TAB 1: ESTADOS FINANCIEROS -->
                            <div class="tab-pane fade show active" id="pills-01" role="tabpanel"
                                 aria-labelledby="pills-01-tab">
                                <ul class="nav nav-tabs slider-tab owl-carousel owl-theme mb-5">
                                    <?php
                                    $aniosUnicos = [];
                                    foreach ($estados as $estado) {
                                        if (!in_array($estado['anio'], $aniosUnicos)) {
                                            $aniosUnicos[] = $estado['anio'];
                                        }
                                    }
                                    // Ordenar los años en orden descendente
                                    rsort($aniosUnicos);

                                    foreach ($aniosUnicos as $index => $anio) {
                                        ?>
                                        <li class="nav-item">
                                            <button class="nav-link <?php echo ($index === 0) ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#ef-<?php echo $anio; ?>">
                                                <?php echo $anio; ?>
                                            </button>
                                        </li>
                                    <?php } ?>
                                </ul>

                                <div class="tab-content mb-5">
                                    <?php foreach ($aniosUnicos as $anio): ?>
                                        <div class="tab-pane fade <?php echo ($anio == $aniosUnicos[0]) ? 'show active' : '' ?>"
                                             id="ef-<?php echo $anio; ?>">
                                            <div class="row">
                                                <?php
                                                $titulosAgrupados = [];
                                                foreach ($estados as $estado) {
                                                    if ($estado['anio'] == $anio) {
                                                        $titulosAgrupados[$estado['titulo']][] = $estado;
                                                    }
                                                }

                                                foreach ($titulosAgrupados as $titulo => $documentos): ?>
                                                    <div class="col-xl-3">
                                                        <h3 class="mb-3"><?php echo htmlspecialchars($titulo); ?></h3>
                                                        <ul class="lista-download">
                                                            <?php foreach ($documentos as $doc): ?>
                                                                <li>
                                                                    <a href="<?php echo htmlspecialchars(resolve_public_file_url($doc['url_pdf']), ENT_QUOTES, 'UTF-8'); ?>"
                                                                       target="_blank">
                                                                        <?php echo htmlspecialchars($doc['subtitulo']); ?>
                                                                    </a>
                                                                </li>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- TAB 2: CONFERENCE CALLS -->
                            <div class="tab-pane fade" id="pills-02" role="tabpanel" aria-labelledby="pills-02-tab">
                                <ul class="nav nav-tabs slider-tab owl-carousel owl-theme mb-5">
                                    <?php
                                    $aniosConferencias = [];
                                    foreach ($conferencias as $conferencia) {
                                        if (!in_array($conferencia['anio'], $aniosConferencias)) {
                                            $aniosConferencias[] = $conferencia['anio'];
                                        }
                                    }
                                    // Ordenar los años en orden descendente
                                    rsort($aniosConferencias);

                                    foreach ($aniosConferencias as $index => $anio) {
                                        ?>
                                        <li class="nav-item">
                                            <button class="nav-link <?php echo ($index === 0) ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#conf-<?php echo $anio; ?>">
                                                <?php echo $anio; ?>
                                            </button>
                                        </li>
                                    <?php } ?>
                                </ul>

                                <div class="tab-content mb-5">
                                    <?php foreach ($aniosConferencias as $anio): ?>
                                        <div class="tab-pane fade <?php echo ($anio == $aniosConferencias[0]) ? 'show active' : '' ?>"
                                             id="conf-<?php echo $anio; ?>">
                                            <div class="row">
                                                <?php
                                                $titulosAgrupados = [];
                                                foreach ($conferencias as $doc) {
                                                    if ($doc['anio'] == $anio) {
                                                        $titulosAgrupados[$doc['titulo']][] = $doc;
                                                    }
                                                }

                                                foreach ($titulosAgrupados as $titulo => $documentos): ?>
                                                    <div class="col-xl-3">
                                                        <h3 class="mb-3"><?php echo htmlspecialchars($titulo); ?></h3>
                                                        <ul class="lista-download">
                                                            <?php foreach ($documentos as $index => $doc): ?>
                                                                <?php if ($doc['subtitulo'] === 'Audio'):
                                                                    $slugTitulo = preg_replace('/[^a-z0-9]+/i', '-', strtolower($doc['titulo']));
                                                                    $modalId = "audioModal-" . $doc['anio'] . "-" . $slugTitulo;
                                                                    ?>
                                                                    <li>
                                                                        <a href="javascript:void(0);"
                                                                           data-bs-toggle="modal"
                                                                           data-bs-target="#<?php echo $modalId ?>">
                                                                            <span>Audio</span>
                                                                        </a>
                                                                    </li>
                                                                <?php else: ?>
                                                                    <li>
                                                                        <a href="<?php echo htmlspecialchars(resolve_public_file_url($doc['url_pdf']), ENT_QUOTES, 'UTF-8') ?>"
                                                                           target="_blank">
                                                                            <?php echo htmlspecialchars($doc['subtitulo']); ?>
                                                                        </a>
                                                                    </li>
                                                                <?php endif; ?>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- AUDIO MODALS -->
                            <?php foreach ($conferencias as $doc): ?>
                                <?php
                                if (is_array($doc) && isset($doc['subtitulo']) && $doc['subtitulo'] === 'Audio'):
                                    $slugTitulo = preg_replace('/[^a-z0-9]+/i', '-', strtolower($doc['titulo']));
                                    $modalId = "audioModal-" . $doc['anio'] . "-" . $slugTitulo;
                                    ?>
                                    <div class="modal fade" id="<?php echo $modalId ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-md" >
                                            <div class="modal-content" style="padding: 10px;">
                                                <div class="modal-header" style="padding: 8px;">
                                                    <h5 class="modal-title">Audio - <?php echo htmlspecialchars($doc['titulo']) ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body text-center" style="padding: 15px;">
                                                    <?php
                                                    $audioPath = resolve_public_file_url($doc['url_pdf']);
                                                    $audioFilePath = resolve_public_file_path($doc['url_pdf']);
                                                    if ($audioFilePath !== null && file_exists($audioFilePath)):
                                                        ?>
                                                        <!--<audio controls>
                                                            <source src="<?php echo htmlspecialchars($audioPath, ENT_QUOTES, 'UTF-8'); ?>" type="audio/mpeg">
                                                            Your browser does not support the audio element.
                                                        </audio>-->
                                                        <div class="aWrap" data-src="<?php echo htmlspecialchars($audioPath, ENT_QUOTES, 'UTF-8'); ?>">
                                                          <button class="aPlay" disabled><span class="aPlayIco"><i class="fa fa-play"></i></span></button>
                                                          <div class="range">
                                                            <span class="under-ranger"></span>
                                                            <input class="aSeek" type="range" min="0" value="0" step="1" disabled><span class="change-range"></span>
                                                          </div>
                                                          <div class="aCron">
                                                            <span class="aNow"></span> / <span class="aTime"></span>
                                                          </div>
                                                          <div class="volume-container">
                                                            <span class="aVolIco"><i class="fa fa-volume-up"></i></span>
                                                            <div class="range-volume">
                                                              <span class="under-ranger"></span>
                                                              <input class="aVolume" type="range" min="0" max="1" value="1" step="0.1" disabled><span class="change-range"></span>
                                                            </div>
                                                          </div>
                                                        </div>
                                                    <?php else: ?>
                                                        <p class="text-danger"> Audio not available.</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>

                        </div>
                    </div>
                </div>
            </div>
</section>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var modalesAudio = document.querySelectorAll(".modal");

        modalesAudio.forEach(function (modal) {
            modal.addEventListener("hidden.bs.modal", function () {
                var audio = modal.querySelector("audio");
                if (audio) {
                    audio.pause();
                    audio.currentTime = 0;
                }
            });
        });
    });
</script>
<script>
    // Coded by: https://mmzand.ir
// Credit: https://code-boxx.com/html-custom-audio-player/#sec-audio
// (A) SUPPORT FUNCTION - FORMAT HH:MM:SS
var timeString = (secs) => {
  // (A1) HOURS, MINUTES, SECONDS
  let ss = Math.floor(secs),
    hh = Math.floor(ss / 3600),
    mm = Math.floor((ss - hh * 3600) / 60);
  ss = ss - hh * 3600 - mm * 60;

  // (A2) RETURN FORMATTED TIME
  if (hh > 0) {
    mm = mm < 10 ? "0" + mm : mm;
  }
  ss = ss < 10 ? "0" + ss : ss;
  return hh > 0 ? `${hh}:${mm}:${ss}` : `${mm}:${ss}`;
};

function setProgress(elTarget) {
  let divisionNumber = elTarget.getAttribute("max") / 100;
  let rangeNewWidth = Math.floor(elTarget.value / divisionNumber);
  if (rangeNewWidth > 95) {
    elTarget.nextSibling.style.width = "95%";
  } else {
    elTarget.nextSibling.style.width = rangeNewWidth + "%";
  }
}

for (let i of document.querySelectorAll(".aWrap")) {
  // (B) AUDIO + HTML SETUP + FLAGS
  i.audio = new Audio(encodeURI(i.dataset.src));
  (i.aPlay = i.querySelector(".aPlay")),
    (i.aPlayIco = i.querySelector(".aPlayIco")),
    (i.aNow = i.querySelector(".aNow")),
    (i.aTime = i.querySelector(".aTime")),
    (i.aSeek = i.querySelector(".aSeek")),
    (i.aVolume = i.querySelector(".aVolume")),
    (i.aVolIco = i.querySelector(".aVolIco"));
  i.seeking = false; // user is dragging the seek bar

  // (C) PLAY & PAUSE
  // (C1) CLICK TO PLAY/PAUSE
  i.aPlay.onclick = () => {
    if (i.audio.paused) {
      i.audio.play();
    } else {
      i.audio.pause();
    }
  };

  // (C2) SET PLAY/PAUSE ICON
  i.audio.onplay = () => (i.aPlayIco.innerHTML = '<i class="fa fa-pause"></i>');
  i.audio.onpause = () => (i.aPlayIco.innerHTML = '<i class="fa fa-play"></i>');

  // (D) TRACK PROGRESS & SEEK TIME
  // (D1) TRACK LOADING
  i.audio.onloadstart = () => {
    i.aNow.innerHTML = "Loading";
    i.aTime.innerHTML = "";
  };

  // (D2) ON META LOADED
  i.audio.onloadedmetadata = () => {
    // (D2-1) INIT SET TRACK TIME
    i.aNow.innerHTML = timeString(0);
    i.aTime.innerHTML = timeString(i.audio.duration);

    // (D2-2) SET SEEK BAR MAX TIME
    i.aSeek.max = Math.floor(i.audio.duration);

    // (D2-3) USER CHANGE SEEK BAR TIME
    i.aSeek.oninput = () => (i.seeking = true); // prevents clash with (d2-4)
    i.aSeek.onchange = () => {
      i.audio.currentTime = i.aSeek.value;
      if (!i.audio.paused) {
        i.audio.play();
      }
      i.seeking = false;
    };

    // (D2-4) UPDATE SEEK BAR ON PLAYING
    i.audio.ontimeupdate = () => {
      if (!i.seeking) {
        i.aSeek.value = Math.floor(i.audio.currentTime);
      }
      i.aNow.innerHTML = timeString(i.audio.currentTime);
      let divisionNumber = i.aSeek.getAttribute("max") / 100;
      let rangeNewWidth = Math.floor(i.aSeek.value / divisionNumber);
      if (rangeNewWidth > 95) {
        i.aSeek.nextSibling.style.width = "95%";
      } else {
        i.aSeek.nextSibling.style.width = rangeNewWidth + "%";
      }
    };
  };

  // (E) VOLUME
  i.aVolIco.onclick = () => {
    i.audio.volume = i.audio.volume == 0 ? 1 : 0;
    i.aVolume.value = i.audio.volume;
    i.aVolIco.innerHTML =
      i.aVolume.value == 0
        ? '<i class="fa fa-volume-off"></i>'
        : '<i class="fa fa-volume-up"></i>';
    if (i.aVolume.value == 0) {
      i.aVolume.nextSibling.style.width = "0%";
    } else {
      i.aVolume.nextSibling.style.width = "95%";
    }
  };
  i.aVolume.onchange = () => {
    i.audio.volume = i.aVolume.value;
    i.aVolIco.innerHTML =
      i.aVolume.value == 0
        ? '<i class="fa fa-volume-off"></i>'
        : '<i class="fa fa-volume-up"></i>';
  };

  // (F) ENABLE/DISABLE CONTROLS
  i.audio.oncanplaythrough = () => {
    i.aPlay.disabled = false;
    i.aVolume.disabled = false;
    i.aSeek.disabled = false;
  };
  i.audio.onwaiting = () => {
    i.aPlay.disabled = true;
    i.aVolume.disabled = true;
    i.aSeek.disabled = true;
  };

  i.aSeek.addEventListener("input", function () {
    setProgress(this);
  });

  i.aVolume.addEventListener("input", function () {
    setProgress(this);
  });
}

</script>
