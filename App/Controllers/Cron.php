<?php

namespace App\Controllers;

use App\Models\Noticias;
use App\Models\Promociones;


/**
 * Home controller
 *
 * PHP version 7.0
 */
class Cron extends \Core\Controller
{

    public function __construct($route_params)
    {
        parent::__construct($route_params);
    }

    public function activarProgramadasAction()
    {
        error_log('[CRON] Inicio: Activar noticias y promociones programadas - ' . date("H:i:s"));
        $noticias      = Noticias::getNoticiasProgramadas();
        $promociones   = Promociones::getPromocionesProgramadas();
        if (!empty($noticias)) {
            foreach ($noticias as $item) {
                Noticias::activarNoticia($item['id']);
                error_log("[CRON] Noticia activada ID: {$item['id']}");
            }
        }
        if (!empty($promociones)) {
            foreach ($promociones as $item) {
                Promociones::activarPromocion($item['id']);
                error_log("[CRON] Promoción activada ID: {$item['id']}");
            }
        }
        error_log('[CRON] Fin: Activación completada - ' . date("H:i:s"));
        echo "OK";
    }








}
