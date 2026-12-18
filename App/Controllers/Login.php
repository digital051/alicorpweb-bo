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
                $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';

                // Verificar reCAPTCHA
                if (!is_string($recaptchaResponse) || trim($recaptchaResponse) === '') {
                    $msjrobot = true;
                } else {
                    $recaptchaSecret = KEY_SECRET_RECAPCHA;
                    $responseKeys = null;
                    try {
                        $context = stream_context_create([
                            'http' => [
                                'method' => 'POST',
                                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                                'content' => http_build_query([
                                    'secret' => $recaptchaSecret,
                                    'response' => $recaptchaResponse,
                                ]),
                                'timeout' => 10,
                            ],
                        ]);
                        $response = @file_get_contents(
                            'https://www.google.com/recaptcha/api/siteverify', false, $context
                        );
                        if (is_string($response)) {
                            $responseKeys = json_decode($response, true);
                        }
                    } catch (\Throwable $exception) {
                        // Si Google no responde, no permitir el acceso.
                        $responseKeys = null;
                    }

                    // Verificar si la validación de reCAPTCHA es exitosa
                    if (($responseKeys['success'] ?? false) !== true) {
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
