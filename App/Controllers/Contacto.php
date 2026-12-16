<?php

namespace App\Controllers;

use App\Seo;
use \Core\View;
use \App\Models\User;
use Mailgun\Mailgun;

/**
 * Home controller
 *
 * PHP version 7.0
 */
class Contacto extends \Core\Controller
{
    private $titleSeo;
    private $descSeo;
    private $imageSeo;
    public function __construct($route_params)
    {
        parent::__construct($route_params);

        $this->titleSeo = empty(Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']]['title']) ? SHARE_IMAGEN_DEFAULT : Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']]['title'];
        $this->descSeo = empty(Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']]['desc']) ? SHARE_IMAGEN_DEFAULT : Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']]['desc'];
        $this->imageSeo = empty(Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']]['image']) ? SHARE_IMAGEN_DEFAULT : Seo::SEO_GLOBAL[$route_params['controller']][$route_params['action']]['image'];
    }

    /**
     * Show the index page
     *
     * @return void
     */
    public function indexAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/index.php');
        View::render('footer.php');
    }

    public function formularioAction()
    {
        $uri = $_SERVER['REQUEST_URI'];

        switch ($uri) {
            case (stripos($uri, '/pe/es') !== false):
                $country = 'Perú';
                break;
            case (stripos($uri, '/es') !== false):
                $country = 'Ecuador';
                break;
            case (stripos($uri, '/bol/es') !== false):
                $country = 'Bolivia';
                break;
        }


            View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
            View::render('Contacto/formulario.php', compact('country'));
            View::render('footer.php');

    }

    public function formularioBoAction()
    {
        $country = 'Bolivia';


        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/formulario.php', compact('country'));
        View::render('footerbol.php');
    }
    public function formularioEcuAction()
    {
        $uri = $_SERVER['REQUEST_URI'];

        switch ($uri) {
            case (stripos($uri, '/pe/es') !== false):
                $country = 'Perú';
                break;
            case (stripos($uri, '/es') !== false):
                $country = 'Ecuador';
                break;
            case (stripos($uri, '/bol/es') !== false):
                $country = 'Bolivia';
                break;
        }

        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/formulario.php', compact('country'));
        View::render('footerecu.php');
    }
    public function preguntasfrecuentesAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/preguntasfrecuentes.php');
        View::render('footerecu.php');
    }

    public function oportunidadesAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/oportunidades.php');
        View::render('footer.php');
    }

    public function clientesAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/clientes.php');
        View::render('footer.php');
    }

    public function proveedoresAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/proveedores.php');
        View::render('footer.php');
    }

    public function inversionistasAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/inversionistas.php');
        View::render('footer.php');
    }

    public function ubicacionesAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/ubicaciones.php');
        View::render('footer.php');
    }
    public function ubicacionesBoAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/ubicacionesbo.php');
        View::render('footerbol.php');
    }
    public function ubicacionesEcuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/ubicacionesecu.php');
        View::render('footerecu.php');
    }

    public function contactoEcuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/contacto-ecu.php');
        View::render('footerecu.php');
    }

    public function contactoBoAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/contacto-bo.php');
        View::render('footerbol.php');
    }

    public function ajaxcontactoAction()
    {
        $rpt = [
            'status' => 'error',
            'msg' => 'No se registró correctamente',
        ];

        header('Content-Type: application/json; charset=utf-8');
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { http_response_code(405); echo json_encode($rpt); exit; }
        if (!KEY_MAILGUN || !KEY_SECRET_RECAPCHA || !EMAIL_TO_USER) { http_response_code(503); echo json_encode(['status'=>'error','msg'=>'Servicio de contacto pendiente de configuración.']); exit; }
        if (isset($_POST['nombre']) && isset($_POST['grecaptcharesponse'])) {
            $data_usuario = [
                'nombre' => $_POST['nombre'],
                'apellido' => $_POST['apellido'],
                'email' => $_POST['email'],
                'motivo' => $_POST['motivo'],
                'telefono' => $_POST['telefono'],
                'comentario' => $_POST['comentario'],
                'politica' => $_POST['politica'],
                'consentimiento' => $_POST['consentimiento'],
                'pais' => 'Bolivia',
            ];

            $recaptchaResponse = $_POST['grecaptcharesponse'];
            $recaptchaSecret = KEY_SECRET_RECAPCHA;

            $response = file_get_contents(
                "https://www.google.com/recaptcha/api/siteverify?secret=$recaptchaSecret&response=$recaptchaResponse"
            );
            $responseKeys = json_decode($response, true);

            if (!$responseKeys['success']) {
                $rpt = [
                    'status' => 'error',
                    'msg' => 'Por favor, verifica que no eres un robot.'
                ];
                echo json_encode($rpt);
                exit;
            }

            $mgClient = Mailgun::create(KEY_MAILGUN);

            $sub = EMAIL_ASUNTO_CC_BOL;
            if ($data_usuario['pais'] == 'Perú') {
                $sub = EMAIL_ASUNTO_CC;
            } elseif ($data_usuario['pais'] == 'Bolivia') {
                $sub = EMAIL_ASUNTO_CC_BOL;
            } elseif ($data_usuario['pais'] == 'Ecuador') {
                $sub = EMAIL_ASUNTO_CC_ECU;
            }

            $result = $mgClient->messages()->send(DOMINIO_MARCA, [
                'from' => EMAIL_FROM_USER,
                'to' => EMAIL_TO_USER,
                'subject' => $sub,
                'text' => "Nombre: {$data_usuario['nombre']}\nApellido: {$data_usuario['apellido']}\nEmail: {$data_usuario['email']}\nMotivo: {$data_usuario['motivo']}\nTelefono: {$data_usuario['telefono']}\nComentario: {$data_usuario['comentario']}"
            ]);

            $form_contacto = new User();
            $id_usuario = $form_contacto->addregistercontacto($data_usuario);

            if ($id_usuario > 0) {
                $rpt = [
                    'status' => 'ok',
                    'msg' => 'Formulario enviado correctamente.'
                ];
            }
        }
        echo json_encode($rpt);
        exit;
    }






    public function preguntasfrecuentesEcuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/preguntasfrecuentes-ecu.php');
        View::render('footerecu.php');
    }

    public function preguntasfrecuentesBoAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/preguntasfrecuentes-bo.php');
        View::render('footerbol.php');
    }

    public function oportunidadesbolAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/oportunidadesbol.php');
        View::render('footerbol.php');
    }

    public function oportunidadesecuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/oportunidadesecu.php');
        View::render('footerecu.php');
    }

    public function clientesbolAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/clientesbol.php');
        View::render('footerbol.php');
    }
    public function clientesecuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/clientesecu.php');
        View::render('footerecu.php');
    }

    public function proveedoresbolAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/proveedoresbol.php');
        View::render('footerbol.php');
    }

    public function proveedoresecuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/proveedoresecu.php');
        View::render('footerecu.php');
    }

    public function inversionistasbolAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/inversionistasbol.php');
        View::render('footerbol.php');
    }

    public function inversionistasecuAction()
    {
        View::render('header.php',['titleSeo'=>$this->titleSeo,'descSeo'=>$this->descSeo,'imageSeo'=>$this->imageSeo]);
        View::render('Contacto/inversionistasecu.php');
        View::render('footerecu.php');
    }


}
