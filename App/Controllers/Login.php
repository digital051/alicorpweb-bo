<?php

namespace App\Controllers;

use App\Models\Usuarios;
use \Core\View;

/**
 * Login controller
 *
 * PHP version 7.0
 */
class Login extends \Core\Controller
{
    public function __construct($route_params)
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_SESSION["sessionControl"])) {
            header('Location: ' . URL_PATH . '/al-control/dashboard', TRUE, 301);
            exit();
        }

        parent::__construct($route_params);
    }

    /**
     * Show the index page
     *
     * @return void
     */
    public function loginAction()
    {
        $msj = false;
        $msjrobot = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Verificar que los campos no estén vacíos
            if (empty($_POST['ingresoEmail']) || empty($_POST['ingresoPassword'])) {
                $msj = true;
            } else {
                $email = $_POST['ingresoEmail'];
                $pass = $_POST['ingresoPassword'];
                $recaptchaResponse = $_POST['g-recaptcha-response'];

                // Verificar reCAPTCHA
                if (empty($recaptchaResponse)) {
                    $msjrobot = true;
                } else {
                    $recaptchaSecret = KEY_SECRET_RECAPCHA;
                    $response = file_get_contents(
                        "https://www.google.com/recaptcha/api/siteverify?secret=$recaptchaSecret&response=$recaptchaResponse"
                    );
                    $responseKeys = json_decode($response, true);

                    // Verificar si la validación de reCAPTCHA es exitosa
                    if (!$responseKeys['success']) {
                        $msjrobot = true;
                    } else {
                        // Validar las credenciales del usuario
                        $modelo_Usuarios = new Usuarios();
                        $clave = md5($pass); // Se asume que la contraseña se guarda como un hash MD5
                        $data_Usuarios = $modelo_Usuarios->getValidacion($email, $clave);

                        // Si se encontró el usuario, guardar datos en la sesión
                        if ($data_Usuarios) {
                            $_SESSION["sessionControl"] = $data_Usuarios;
                            // Regenerar el ID de la sesión para mayor seguridad
                            session_regenerate_id(true);

                            // Verificar que la sesión se haya guardado correctamente
                            header('Location: ' . URL_PATH . '/al-control/dashboard', TRUE, 301);
                            exit();
                        } else {
                            // Si las credenciales son incorrectas
                            $msj = true;
                        }
                    }
                }
            }
        }

        // Renderizar las vistas
        View::render('Login/headeradmin.php');
        View::render('Login/login.php', ['msj' => $msj, 'msjrobot' => $msjrobot]);
        View::render('Login/footeradmin.php');
    }
}
