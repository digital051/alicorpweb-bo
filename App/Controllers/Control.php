<?php

namespace App\Controllers;

use App\Models\Paginator;
use App\Models\Usuarios;
use App\Services\LocalStorage;
use \Core\View;

/**
 * Home controller
 *
 * PHP version 7.0
 */
class Control extends \Core\Controller
{
    private $inversionistaModel;
    private $noticiasModel;
    private $promocionesModel;
    private $usuarioModel;
    private $bannerModel;
    private $paginatorAdmin;
    private $storage;

    public function __construct($route_params)
    {
        // Iniciar sesión si aún no se ha hecho
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        // Verificar si la sesión de usuario está activa
        if (!isset($_SESSION["sessionControl"])) {
            header('Location: ' . URL_PATH . '/al-control', TRUE, 301); // Redirigir al login
            exit();
        }

        parent::__construct($route_params);

        // Inicializar los modelos
        $this->inversionistaModel = new \App\Models\InversiontDocu();
        $this->noticiasModel = new \App\Models\Noticias();
        $this->promocionesModel = new \App\Models\Promociones();
        $this->usuarioModel = new \App\Models\Usuarios();
        $this->bannerModel = new \App\Models\Banner();
        $this->paginatorAdmin = new \App\Models\PaginatorAdmin(PAGINACION_ADMIN, 'p');
        $this->storage = new LocalStorage();
    }

    public function dashboardAction()
    {
        View::render('header-admin.php');
        View::render('Dashboard/dashboard.php');
        View::render('footer-admin.php');
    }

    public function salirAction()
    {
//        if (isset($_SESSION["dash"])) {
        unset($_SESSION["sessionControl"]);
        header('Location: ' . URL_PATH . '/al-control', TRUE, 301);
        exit();
//        } else {
//            header('Location: ' . URL_PATH . '/al-control', TRUE, 301);
//            exit();
//        }
    }

    public function noticiasAction()
    {

//        $noticias = $this->noticiasModel->getAll();
        if (!empty($_GET['p'])) {
            $p = $_GET['p'];
        }
        $is_seach=false;
        $total = $this->noticiasModel->getBoliviaAdminCount();
        $result_noticias = $this->noticiasModel->getBoliviaAdminList($this->paginatorAdmin->get_limit());
        $paginator_admin = $this->paginatorAdmin;
        $paginator_admin->set_total($total);
        if (isset($_POST["busqueda"])) {
            $is_seach=true;
            $busqueda = $_POST['busqueda'];
            $result_noticias = $this->noticiasModel->searchBoliviaAdmin($busqueda);

        }

            View::render('header-admin.php');
            View::render('Dashboard/noticia/noticias.php', compact('result_noticias','paginator_admin','is_seach'));
            View::render('footer-admin.php');
    }

    public function noticiasNewAction()
    {
        $msj = false;
        $error = '';
        $formData = [];
        $image_desk = '';
        $image_mobile = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = $this->cleanPostData($_POST);

            try {
                $required = ['idIdioma', 'idCat', 'titulo', 'slug', 'contenido', 'fch_pub', 'status'];
                foreach ($required as $field) {
                    if (!isset($formData[$field]) || trim((string)$formData[$field]) === '') {
                        throw new \InvalidArgumentException('Completa todos los campos obligatorios antes de guardar.');
                    }
                }

                if (!empty($_FILES['image_desk']['name'])) {
                    $rpt_desk = $this->subirFiles(
                        $_FILES['image_desk']['name'],
                        $_FILES['image_desk']['tmp_name']
                    );
                    if (isset($rpt_desk['status']) && $rpt_desk['status'] === 'ok') {
                        $image_desk = $rpt_desk['path_relative'];
                    }
                }

                if (!empty($_FILES['image_mobile']['name'])) {
                    $rpt_mobile = $this->subirFiles(
                        $_FILES['image_mobile']['name'],
                        $_FILES['image_mobile']['tmp_name']
                    );
                    if (isset($rpt_mobile['status']) && $rpt_mobile['status'] === 'ok') {
                        $image_mobile = $rpt_mobile['path_relative'];
                    }
                }

                $slugTraducido = isset($formData['slug_traducido'])
                    ? trim($formData['slug_traducido'])
                    : '';
                $fechaProgramada = !empty($formData['fecha_programada'])
                    ? trim($formData['fecha_programada'])
                    : null;

                $data = [
                    'idIdioma' => (int)$formData['idIdioma'],
                    'idPais' => 2, // Bolivia: fijo en el servidor
                    'idCat' => (int)$formData['idCat'],
                    'titulo' => trim($formData['titulo']),
                    'desc_corta' => isset($formData['desc_corta']) ? trim($formData['desc_corta']) : '',
                    'slug' => trim($formData['slug']),
                    'contenido' => $formData['contenido'],
                    'image_desk' => $image_desk,
                    'image_mobile' => $image_mobile,
                    'fch_publicacion' => $formData['fch_pub'],
                    'fecha_programada' => $fechaProgramada,
                    'status' => (int)$formData['status']
                ];

                $rutaEs = null;
                $rutaEn = null;

                if ($slugTraducido !== '') {
                    if ($data['idIdioma'] === 2) {
                        $rutaEs = '/es/noticias/' . $slugTraducido;
                        $rutaEn = '/en/news/' . $data['slug'];
                    } else {
                        $rutaEs = '/es/noticias/' . $data['slug'];
                        $rutaEn = '/en/news/' . $slugTraducido;
                    }
                }

                // La noticia y la relación de idioma se guardan en una sola transacción.
                $idNoticia = $this->noticiasModel->registrarConTraduccion($data, $rutaEs, $rutaEn);
                $msj = !empty($idNoticia);
                $formData = [];
            } catch (\Throwable $e) {
                error_log('[Noticias::nuevo] ' . $e->getMessage());

                if (stripos($e->getMessage(), 'Incorrect string value') !== false) {
                    $error = 'La base de datos aún no está configurada en utf8mb4. Ejecuta el SQL incluido en el paquete y vuelve a guardar.';
                } else {
                    $error = $e instanceof \InvalidArgumentException
                        ? $e->getMessage()
                        : 'No se pudo guardar la noticia. Revisa los campos e inténtalo nuevamente.';
                }
            }
        }

        View::render('header-admin.php');
        View::render('Dashboard/noticia/noticia-new.php', compact('msj', 'error', 'formData'));
        View::render('footer-admin.php');
    }

    /**
     * Normaliza la entrada del formulario a UTF-8 válido y elimina bytes de control.
     */
    private function cleanPostData($data)
    {
        $clean = [];

        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $clean[$key] = $this->cleanPostData($value);
                continue;
            }

            if (!is_string($value)) {
                $clean[$key] = $value;
                continue;
            }

            $value = str_replace("\0", '', $value);

            if (!mb_check_encoding($value, 'UTF-8')) {
                $converted = function_exists('iconv')
                    ? @iconv('UTF-8', 'UTF-8//IGNORE', $value)
                    : false;

                $value = ($converted !== false)
                    ? $converted
                    : mb_convert_encoding($value, 'UTF-8', 'UTF-8');
            }

            $clean[$key] = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value);
        }

        return $clean;
    }


    public function ajaxslugnoticiasAction()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['slug'])) {
            $slug = trim($_POST['slug']);

            // Llamar al modelo para verificar el slug
            $isTaken = $this->noticiasModel->verificarSlug($slug);

            // Devolver JSON como respuesta
            header('Content-Type: application/json');
            echo json_encode(["taken" => $isTaken]);
        }
    }

    public function ajaxslugnoticiastraductorAction()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['busqueda'])) {
            $texto = trim($_POST['busqueda']);
            $resultados = $this->noticiasModel->buscarCoincidencias($texto);
            header('Content-Type: application/json');
            echo json_encode(["resultados" => $resultados]);
        }
    }



    public function noticiasUpdateAction()
    {
        $id = $this->route_params['id'];

        $msj = false;
        if (!$this->noticiasModel->getBoliviaAdminById($id)) {
            http_response_code(404);
            exit('Noticia no encontrada en Bolivia.');
        }
        if ($_POST) {

            $image_desk = $_POST['image_desk_hidden'];
            $image_mobile = $_POST['image_mobile_hidden'];
            if($_FILES){
                $rpt_desk = $this->subirFiles($_FILES['image_desk']['name'], $_FILES['image_desk']['tmp_name']);
                $rpt_mobile = $this->subirFiles($_FILES['image_mobile']['name'], $_FILES['image_mobile']['tmp_name']);

                if($rpt_desk['status'] == 'ok'){
                    $image_desk = $rpt_desk['path_relative'];
                }
                if($rpt_mobile['status'] == 'ok'){
                    $image_mobile = $rpt_mobile['path_relative'];
                }
            }

            $fecha_programada = isset($_POST['fecha_programada']) && !empty($_POST['fecha_programada'])
                ? trim($_POST['fecha_programada']) : null;

            $data = [
                'id' => $id,
                'idIdioma' => $_POST['idIdioma'],
                'idPais' => 2, // Bolivia: no confiar en POST
                'idCat' => $_POST['idCat'],
                'titulo' => $_POST['titulo'],
                'slug' => $_POST['slug'],
                'contenido' => $_POST['contenido'],
                'desc_corta' => $_POST['desc_corta'],
                'image_desk' => $image_desk,
                'image_mobile' => $image_mobile,
                'fch_publicacion' => $_POST['fch_pub'],
                'fecha_programada' => $fecha_programada,
                'status' => $_POST['status']
            ];
            $idNoticia = $this->noticiasModel->update($id, $data);
            $msj = true;
        }
        $noticia = $this->noticiasModel->getBoliviaAdminById($id);

        if (!$noticia) {
            header('Location: /al-control/noticias', TRUE, 301);
            exit();
        }
        View::render('header-admin.php');
        View::render('Dashboard/noticia/noticia-update.php', compact('msj', 'noticia'));
        View::render('footer-admin.php');
    }

    public function noticiasDuplicateAction()
    {
        $id = $this->route_params['id'];

        $noticia = $this->noticiasModel->getBoliviaAdminById($id);

        if (!$noticia) {
            header('Location: /al-control/noticias', TRUE, 301);
            exit();
        }

        $image_desk = $noticia['image_desk'];
        $image_mobile = $noticia['image_mobile'];

        if (!empty($_FILES['image_desk']['name'])) {
            $rpt_desk = $this->subirFiles($_FILES['image_desk']['name'], $_FILES['image_desk']['tmp_name']);
            if ($rpt_desk['status'] === 'ok') {
                $image_desk = $rpt_desk['path_relative'];
            }
        }

        if (!empty($_FILES['image_mobile']['name'])) {
            $rpt_mobile = $this->subirFiles($_FILES['image_mobile']['name'], $_FILES['image_mobile']['tmp_name']);
            if ($rpt_mobile['status'] === 'ok') {
                $image_mobile = $rpt_mobile['path_relative'];
            }
        }
        $contenido = htmlspecialchars($noticia['contenido']);
        $data = [
            'idIdioma' => $noticia['idIdioma'],
            'idPais' => 2,
            'idCat' => $noticia['idCat'],
            'titulo' => $noticia['titulo'] . '(Copia)',
            'slug' => $noticia['slug'] . '-copia',
            'contenido' => $contenido,
            'desc_corta' => $noticia['desc_corta'],
            'image_desk' => $image_desk,
            'image_mobile' => $image_mobile,
            'fch_publicacion' => $noticia['fch_publicacion'],
            'status' => 2
        ];

        $newId = $this->noticiasModel->registrar($data);

        if ($newId) {

            header("Location: /al-control/noticias/$newId", TRUE, 301);
            exit();
        }
    }



    public function noticiasDeleteAction()
    {
        $id = $this->route_params['id'];
        if (!$this->noticiasModel->getBoliviaAdminById($id)) {
            http_response_code(404);
            exit('Noticia no encontrada en Bolivia.');
        }
        $this->noticiasModel->delete($id);
        header('Location: /al-control/noticias?delete=ok', TRUE, 301);
        exit();
    }


    public function promocionesAction()
    {
        $is_seach = false;
        $total = $this->promocionesModel->getAdminCount();
        $result_promo = $this->promocionesModel->getAllpromoalls($this->paginatorAdmin->get_limit());
        $paginator_admin = $this->paginatorAdmin;
        $paginator_admin->set_total($total);

        if (isset($_POST['busqueda'])) {
            $is_seach = true;
            $result_promo = $this->promocionesModel->searchAdmin($_POST['busqueda']);
        }

        View::render('header-admin.php');
        View::render('Dashboard/promociones/promociones.php', compact('result_promo', 'paginator_admin', 'is_seach'));
        View::render('footer-admin.php');
    }

    public function promocionesAgregarAction()
    {
        $msj = false;
        if ($_POST) {
            $fecha_programada = isset($_POST['fecha_programada']) && !empty($_POST['fecha_programada'])
                ? trim($_POST['fecha_programada']) : null;
            $data = [
                'titulo' => $_POST['titulo'],
                'desc_corta' => $_POST['desc_corta'],
                'slug' => $_POST['slug'],
                'fch_publicacion' => $_POST['fch_pub'],
                'titulo_contenido' => $_POST['titulo_contenido'],
                'contenido' => $_POST['contenido'],
                'fecha_programada' => $fecha_programada,
                'status' => $_POST['status']
            ];
            $this->promocionesModel->registrar($data);
            $msj = true;
        }
        View::render('header-admin.php');
        View::render('Dashboard/promociones/promociones-agregar.php', compact('msj'));
        View::render('footer-admin.php');
    }

    public function promocionesUpdateAction()
    {
        $id = $this->route_params['id'];
        $msj = false;
        if ($_POST) {
            $fecha_programada = isset($_POST['fecha_programada']) && !empty($_POST['fecha_programada'])
                ? trim($_POST['fecha_programada']) : null;
            $data = [
                'id' => $id,
                'titulo' => $_POST['titulo'],
                'desc_corta' => $_POST['desc_corta'],
                'slug' => $_POST['slug'],
                'fch_publicacion' => $_POST['fch_pub'],
                'titulo_contenido' => $_POST['titulo_contenido'],
                'contenido' => $_POST['contenido'],
                'fecha_programada' => $fecha_programada,
                'status' => $_POST['status']
            ];
            $this->promocionesModel->update($id, $data);
            $msj = true;
        }
        $promociones = $this->promocionesModel->getById($id);
        if (!$promociones) {
            header('Location: /al-control/promociones', true, 302);
            exit();
        }
        View::render('header-admin.php');
        View::render('Dashboard/promociones/promociones-update.php', compact('msj', 'promociones'));
        View::render('footer-admin.php');
    }

    public function promocionesDeleteAction()
    {
        $id = $this->route_params['id'];
        $this->promocionesModel->delete($id);
        header('Location: /al-control/promociones?delete=ok', true, 302);
        exit();
    }

    public function bannerAction()
    {
        $banner = $this->bannerModel->getAll();
        View::render('header-admin.php');
        View::render('Dashboard/banner/banner.php', compact('banner'));
        View::render('footer-admin.php');
    }

    public function bannerAgregarAction()
    {
        $msj = false;
        if ($_POST) {
            if($_FILES){
                $rpt_desk = $this->subirFiles($_FILES['imagen_web']['name'], $_FILES['imagen_web']['tmp_name']);
                $rpt_mobile = $this->subirFiles($_FILES['imagen_mobile']['name'], $_FILES['imagen_mobile']['tmp_name']);

                if(isset($rpt_desk['status'])){
                    $imagen_web = $rpt_desk['path_relative'];
                }
                if(isset($rpt_mobile['status'])){
                    $imagen_mobile = $rpt_mobile['path_relative'];
                }
            }

            $data = [
                'titulo' => $_POST['titulo'],
                'desc_corta' => $_POST['desc_corta'],
                'encabezado' => $_POST['encabezado'],
                'descripcion' => $_POST['descripcion'],
                'url' => $_POST['url'],
                'imagen_web' => $imagen_web,
                'imagen_mobile' =>$imagen_mobile,
                'pais' => 2, // Bolivia fijo: no confiar en POST
                'idioma' =>$_POST['idioma'],
                'status' => $_POST['status'],
            ];
            $idbanner = $this->bannerModel->registrar($data);
            $msj = true;
        }
        View::render('header-admin.php');
        View::render('Dashboard/banner/banner-agregar.php', compact('msj'));
        View::render('footer-admin.php');
    }

    public function bannerUpdateAction()
    {
        $id = $this->route_params['id'];

        $msj = false;
        if ($_POST) {

            $imagen_web = $_POST['imagen_web'];
            $imagen_mobile = $_POST['imagen_mobile'];

            if($_FILES){
                $rpt_desk = $this->subirFiles($_FILES['imagen_web']['name'], $_FILES['imagen_web']['tmp_name']);
                $rpt_mobile = $this->subirFiles($_FILES['imagen_mobile']['name'], $_FILES['imagen_mobile']['tmp_name']);

                if (isset($rpt_desk['status']) && $rpt_desk['status'] && isset($rpt_desk['path_relative'])) {
                    $imagen_web = $rpt_desk['path_relative'];
                }
                if (isset($rpt_mobile['status']) && $rpt_mobile['status'] && isset($rpt_mobile['path_relative'])) {
                    $imagen_mobile = $rpt_mobile['path_relative'];
                }
            }

            $data = [
                'id' => $id,
                'titulo' => $_POST['titulo'],
                'desc_corta' => $_POST['desc_corta'],
                'encabezado' => $_POST['encabezado'],
                'descripcion' => $_POST['descripcion'],
                'url' => $_POST['url'],
                'imagen_web' => $imagen_web,
                'imagen_mobile' => $imagen_mobile,
                'pais' => 2, // Bolivia fijo: no confiar en POST
                'idioma' => $_POST['idioma'],
                'status' => $_POST['status']
            ];
            $idbanner = $this->bannerModel->update($id, $data);
            $msj = true;
        }
        $banner = $this->bannerModel->getById($id);

        if (!$banner) {
            header('Location: /al-control/banner', TRUE, 301);
            exit();
        }
        View::render('header-admin.php');
        View::render('Dashboard/banner/banner-update.php', compact('msj', 'banner'));
        View::render('footer-admin.php');
    }
    public function bannerDuplicateAction()
    {
        $id = $this->route_params['id'];

        $banner = $this->bannerModel->getById($id);

        if (!$banner) {
            header('Location: /al-control/banner', TRUE, 301);
            exit();
        }

        $imagen_web = $banner['imagen_web'];
        $imagen_mobile = $banner['imagen_mobile'];

        if (!empty($_FILES['imagen_web']['name'])) {
            $rpt_desk = $this->subirFiles($_FILES['imagen_web']['name'], $_FILES['imagen_web']['tmp_name']);
            if ($rpt_desk['status'] === 'ok') {
                $imagen_web = $rpt_desk['path_relative'];
            }
        }

        if (!empty($_FILES['imagen_mobile']['name'])) {
            $rpt_mobile = $this->subirFiles($_FILES['imagen_mobile']['name'], $_FILES['imagen_mobile']['tmp_name']);
            if ($rpt_mobile['status'] === 'ok') {
                $imagen_mobile = $rpt_mobile['path_relative'];
            }
        }
        $data = [
            'titulo' => $banner['titulo'].'(copia)',
            'desc_corta' => $banner['desc_corta'],
            'encabezado' => $banner['encabezado'],
            'descripcion' => $banner['descripcion'],
            'url' => $banner['url'],
            'imagen_web' => $imagen_web,
            'imagen_mobile' => $imagen_mobile,
            'pais' => 2, // Bolivia fijo también al duplicar
            'idioma' => $banner['idioma'],
            'status' => 2
        ];

        $idbanner = $this->bannerModel->registrar($data);

        if ($idbanner) {

            header("Location: /al-control/banner/$idbanner", TRUE, 301);
            exit();
        }
    }

    public function bannerDeleteAction()
    {
        $id = $this->route_params['id'];
        $this->bannerModel->delete($id);
        header('Location: /al-control/banner?delete=ok', TRUE, 301);
        exit();
    }

    public function usuariolistadoAction()
    {
        $listado_Usuarios = new Usuarios();
        $data_Usuarios = $listado_Usuarios->getlistado();

        View::render('header-admin.php');
        View::render('Dashboard/Usuarios/listados.php', ['data_Usuarios' => $data_Usuarios]);
        View::render('footer-admin.php');
    }

    public function usuarioagregarAction()
    {
        $msj = false;
        if (isset($_POST['registroNombre'])) {

            $data_usuario = [
                'nombre' => $_POST['registroNombre'],
                'email' => $_POST['registroEmail'],
                'pass' => md5($_POST['registroPassword']),
                'rol' => $_POST['registrorol'],

            ];
            $modelo_Usuarios = new Usuarios();
            $id_usuario = $modelo_Usuarios->registrar($data_usuario);

            if ($id_usuario > 0) {
                $msj = true;
            }
        }

        View::render('header-admin.php');
        View::render('Dashboard/Usuarios/usuarios.php', ['msj' => $msj]);
        View::render('footer-admin.php');
    }

    public function usuarioseditarAction()
    {
        $msj = true;
        $listado_Usuarios = new Usuarios();
        $usuario_id = $this->route_params['id'];

        if (isset($_POST['editarnombre'])) {
            $data_usuario = [
                'id' => $usuario_id,
                'nombre' => $_POST['editarnombre'],
                'email' => $_POST['editaremail'],
                'rol' => $_POST['editarol'],
                'status' => $_POST['editaestado'],
            ];

            if (!empty($_POST['editarpass'])) {
                $data_usuario['pass'] = md5($_POST['editarpass']);
            }
            $modelo_Usuarios = new Usuarios();
            $edit_usuario = $modelo_Usuarios->editarlistado($data_usuario);

        } else {
            $msj = false;
        }
        $data_Usuario = $listado_Usuarios->listadousuarioeditar($usuario_id);

        View::render('header-admin.php');
        View::render('Dashboard/Usuarios/editar.php', ['usuario_id' => $usuario_id, 'data_Usuario' => $data_Usuario, 'msj' => $msj]);
        View::render('footer-admin.php');
    }

    public function usuarioDeleteAction()
    {
        $id = $this->route_params['id'];
        $this->usuarioModel->delete($id);
        header('Location: /al-control/usuarios?delete=ok', TRUE, 301);
        exit();
    }

    public function subirAction()
    {
        $fileLink = false;
        $apiError = false;

        if (isset($_POST['upload']) && isset($_FILES['upload_file'])) {
            $result = $this->subirFiles(
                $_FILES['upload_file']['name'] ?? '',
                $_FILES['upload_file']['tmp_name'] ?? ''
            );

            if ($result['status'] === 'ok') {
                $fileLink = $result['msj'];
            } else {
                $apiError = $result['msj'];
            }
        }

        View::render('header-admin.php');
        View::render('Dashboard/Imagenes/subir.php', [
            'file_link' => $fileLink,
            'api_error' => $apiError
        ]);
        View::render('footer-admin.php');
    }

    public function listFilesAction()
    {
        // Se conservan los recursos históricos: public/s3/media y public/media.
        // Ambos son directorios LOCALES; no se realiza ninguna petición a S3.
        $files = [];
        foreach ($this->storage->listMediaFiles() as $path) {
            $relative = ltrim(str_replace('\\', '/', (string)$path), '/');
            $files[] = ['path' => $relative, 'url' => rtrim(URL_STORAGE, '/') . '/' . $relative, 'source' => 'Histórico'];
        }

        $mediaRoot = rtrim(PUBLIC_PATH, '/\\') . '/media';
        if (is_dir($mediaRoot)) {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($mediaRoot, \FilesystemIterator::SKIP_DOTS)
            );
            foreach ($iterator as $item) {
                if (!$item->isFile() || str_starts_with($item->getFilename(), '.')) {
                    continue;
                }
                $suffix = str_replace('\\', '/', substr($item->getPathname(), strlen($mediaRoot) + 1));
                $relative = 'media/' . $suffix;
                $files[] = ['path' => $relative, 'url' => rtrim(URL_PATH, '/') . '/' . implode('/', array_map('rawurlencode', explode('/', $relative))), 'source' => 'Local'];
            }
        }
        usort($files, static function ($a, $b) { return strcasecmp($a['path'], $b['path']); });

        View::render('header-admin.php');
        View::render('Dashboard/Imagenes/listado.php', ['objects' => $files]);
        View::render('footer-admin.php');
    }

    /**
     * Mantiene la firma histórica para no alterar los formularios de noticias y banners.
     */
    public function subirFiles($fileName, $temporaryPath)
    {
        return $this->storage->upload($fileName, $temporaryPath);
    }
    public function getFileExtension($fileName)
    {
        return strtolower(pathinfo((string)$fileName, PATHINFO_EXTENSION));
    }

    public function subirlocalesAction()
    {
        $file_link = false;
        $api_error = false;

        if (isset($_POST['upload'])) {
            $upload_dir = isset($_POST['upload_dir']) && !empty(trim($_POST['upload_dir']))
                ? trim($_POST['upload_dir'], '/')
                : '';

            $file_name = $_FILES['upload_file']['name'];
            $tmp_file = $_FILES['upload_file']['tmp_name'];

            $rpt = $this->subirlocalesFiles($file_name, $tmp_file, $upload_dir);

            if ($rpt['status'] == 'ok') {
                $file_link = $rpt['msj'];
            } else {
                $api_error = $rpt['msj'];
            }
        }

        View::render('header-admin.php');
        View::render('Dashboard/imgLocales/subir.php', ['file_link' => $file_link, 'api_error' => $api_error]);
        View::render('footer-admin.php');
    }

    public function subirlocalesFiles($file_name, $tmp_file, $upload_dir)
    {
        $valid_file_formats = array("jpg", "png", "jpeg", "webp", "pdf", "xlsx", "xls", "csv", "zip", "mp3", "doc","docx");
        $file_extension = $this->getFileExtension($file_name);

        if (in_array($file_extension, $valid_file_formats)) {
            $base_dir = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . '/media';
            $full_path = $base_dir . '/' . trim($upload_dir, '/');

            if (!is_dir($full_path)) {
                if (!mkdir($full_path, 0777, true)) {
                    return ['status' => 'error', 'msj' => 'Error al crear el directorio.'];
                }
            }

            $destination = $full_path . '/' . basename($file_name);

            if (move_uploaded_file($tmp_file, $destination)) {
                $relative_path = 'media/'
                    . ($upload_dir !== '' ? trim($upload_dir, '/') . '/' : '')
                    . basename($file_name);

                return [
                    'status' => 'ok',
                    'msj' => rtrim(URL_PATH, '/') . '/' . ltrim($relative_path, '/')
                ];
            } else {
                return ['status' => 'error', 'msj' => 'Error al mover el archivo.'];
            }
        } else {
            return ['status' => 'error', 'msj' => 'Archivo no permitido.'];
        }
    }



    public function listalocalesAction()
    {
        $directory = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . '/media';
        $files = [];
        $api_error = null;

        if (!is_dir($directory)) {

            $api_error = "El directorio no existe: $directory";
        } else {
            function scanDirectory($directory, &$files)
            {
                $items = scandir($directory);

                foreach ($items as $item) {
                    if ($item === '.' || $item === '..') {
                        continue;
                    }

                    $path = $directory . '/' . $item;

                    if (is_dir($path)) {
                        scanDirectory($path, $files);
                    } elseif (is_file($path)) {
                        $relativePath = str_replace($_SERVER['DOCUMENT_ROOT'], '', $path);
                        $files[] = $relativePath;
                    }
                }
            }

            scanDirectory($directory, $files);
        }

        View::render('header-admin.php');
        View::render('Dashboard/imgLocales/listado.php', [
            'objects' => $files,
            'api_error' => $api_error
        ]);
        View::render('footer-admin.php');
    }

    public function documentinversionistaAction()
    {

        $total = $this->inversionistaModel->getAll();


        View::render('header-admin.php');
        View::render('Dashboard/inversionista/docu-inversionista.php', compact('total'));
        View::render('footer-admin.php');
    }

    public function documentInversionistaAgregarAction()
    {
        $msj = false;

        if ($_POST) {

            $url_pdf = '';

// Definir carpeta base
            $base_dir = $_SERVER['DOCUMENT_ROOT'] . "/media/";

// Capturar opción seleccionada
            $selected_option = $_POST['lugardocu'] ?? 'otros';

// Mapeo de directorios
            $directory_map = [
                "kits" => "investor_kit",
                "presentaciones" => "presentations",
                "acuerdos" => "agreements",
                "convocatoria" => "calls",
                "directorio" => "investor_directory",
                "estados" => "financial_statements",
                "conferencia" => "conference_calls",
                "documento" => "documents",
                "politicas" => "documents",
                "procedimientos" => "documents",
                "reglamentos" => "documents",
                "otros" => "documents"
            ];

// Determinar directorio
            $upload_dir = isset($directory_map[$selected_option])
                ? $directory_map[$selected_option]
                : 'documents';

// Ruta completa
            $full_path = $base_dir . trim($upload_dir, '/');

// Crear carpeta si no existe
            if (!is_dir($full_path)) {
                mkdir($full_path, 0777, true);
            }

// ========================================
// PRIORIDAD 1: ARCHIVO SUBIDO
// ========================================
            if (
                isset($_FILES['urlpdf']) &&
                $_FILES['urlpdf']['error'] === 0 &&
                !empty($_FILES['urlpdf']['name'])
            ) {

                // Nombre seguro para evitar duplicados
                $file_name = time() . '_' . preg_replace(
                        '/[^A-Za-z0-9\.\-_]/',
                        '',
                        basename($_FILES['urlpdf']['name'])
                    );

                $tmp_file = $_FILES['urlpdf']['tmp_name'];
                $file_path = $full_path . '/' . $file_name;

                // Mover archivo
                if (move_uploaded_file($tmp_file, $file_path)) {

                    // Guardar ruta relativa
                    $url_pdf = "media/" .
                        trim($upload_dir, '/') .
                        '/' .
                        $file_name;
                }
            }

// ========================================
// PRIORIDAD 2: URL EXTERNA
// ========================================
            elseif (!empty(trim($_POST['urlpdf'] ?? ''))) {

                $external_url = trim($_POST['urlpdf']);

                // Agregar https:// si no viene
                if (!preg_match('/^https?:\/\//i', $external_url)) {
                    $external_url = 'https://' . $external_url;
                }

                // Validar URL real
                if (filter_var($external_url, FILTER_VALIDATE_URL)) {
                    $url_pdf = $external_url;
                }
            }

            // ==================================================
            // SOLO PARA DIRECTORIO: orden + grupo_traduccion AUTOMÁTICO
            // ==================================================
            $orden = 0;
            $grupo_traduccion = null;

            if ($_POST['lugardocu'] === 'directorio') {
                $titulo = trim($_POST['titulo'] ?? '');
                $idioma = trim($_POST['idioma'] ?? '');

                $registroRelacionado = $this->inversionistaModel->buscarDirectorioRelacionadoPorTitulo($titulo, $idioma);

                if ($registroRelacionado) {
                    // Ya existe el mismo director, reutiliza grupo y orden
                    $grupo_traduccion = (int)$registroRelacionado['grupo_traduccion'];
                    $orden = (int)$registroRelacionado['orden'];
                } else {
                    // Es un director nuevo
                    $grupo_traduccion = $this->inversionistaModel->obtenerSiguienteGrupoTraduccion();
                    $orden = $this->inversionistaModel->obtenerSiguienteOrdenPorLugar('directorio');
                }
            }

            $data = [
                'titulo' => $_POST['titulo'],
                'anio' => isset($_POST['anio']) ? $_POST['anio'] : '',
                'subtitulo' => isset($_POST['subtitulo']) ? $_POST['subtitulo'] : '',
                'contenido' => isset($_POST['contenido']) ? $_POST['contenido'] : '',
                'url_pdf' => isset($url_pdf) ? $url_pdf : '',
                'idioma' => $_POST['idioma'],
                'lugar_documento' => $_POST['lugardocu'],
                'status' => $_POST['status'],
                'orden' => $orden,
                'grupo_traduccion' => $grupo_traduccion
            ];

            $total = $this->inversionistaModel->registrar($data);
            $msj = true;
        }

        View::render('header-admin.php');
        View::render('Dashboard/inversionista/docu-inversionista-agregar.php', compact('msj'));
        View::render('footer-admin.php');
    }


    public function documentInversionistaUpdateAction()
    {
        $id = $this->route_params['id'];
        $msj = false;

        // Obtener los datos actuales del documento
        $documento = $this->inversionistaModel->getById($id);

        if (!$documento) {
            header('Location: /al-control/document-inversionista', TRUE, 301);
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $selected_option = $_POST['lugardocu'] ?? 'otros';

            $directory_map = [
                "kits" => "investor_kit",
                "presentaciones" => "presentations",
                "acuerdos" => "agreements",
                "convocatoria" => "calls",
                "directorio" => "investor_directory",
                "estados" => "financial_statements",
                "conferencia" => "conference_calls",
                "documento" => "documents",
                "politicas" => "documents",
                "procedimientos" => "documents",
                "reglamentos" => "documents",
                "otros" => "documents",
                "ejecutivo" => "management"
            ];

            $upload_dir = isset($directory_map[$selected_option])
                ? $directory_map[$selected_option]
                : 'documents';

            $base_dir = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . "/media/";
            $full_path = $base_dir . trim($upload_dir, '/');

            if (!is_dir($full_path)) {
                mkdir($full_path, 0777, true);
            }

            // Mantener el archivo anterior si no se cambia nada
            $url_pdf = $documento['url_pdf'] ?? '';

            // Archivo subido
            if (
                isset($_FILES['urlpdf']) &&
                isset($_FILES['urlpdf']['error']) &&
                $_FILES['urlpdf']['error'] === UPLOAD_ERR_OK &&
                !empty($_FILES['urlpdf']['name'])
            ) {
                $file_name = time() . '_' . preg_replace(
                        '/[^A-Za-z0-9\.\-_]/',
                        '',
                        basename($_FILES['urlpdf']['name'])
                    );

                $tmp_file = $_FILES['urlpdf']['tmp_name'];
                $file_path = $full_path . '/' . $file_name;

                if (move_uploaded_file($tmp_file, $file_path)) {
                    $url_pdf = "media/" . trim($upload_dir, '/') . '/' . $file_name;
                }
            } else {
                // URL externa
                $external_url = trim($_POST['urlpdf'] ?? '');

                if ($external_url !== '') {
                    if (!preg_match('/^https?:\/\//i', $external_url)) {
                        $external_url = 'https://' . $external_url;
                    }

                    if (filter_var($external_url, FILTER_VALIDATE_URL)) {
                        $url_pdf = $external_url;
                    }
                }
            }

            $data = [
                'id' => $id,
                'titulo' => $_POST['titulo'] ?? '',
                'anio' => $_POST['anio'] ?? '',
                'subtitulo' => $_POST['subtitulo'] ?? '',
                'contenido' => $_POST['contenido'] ?? '',
                'url_pdf' => $url_pdf,
                'idioma' => $_POST['idioma'] ?? '',
                'lugar_documento' => $_POST['lugardocu'] ?? 'otros',
                'status' => $_POST['status'] ?? 2
            ];

            // Ejecutar update sin depender del retorno del modelo
            $this->inversionistaModel->update($id, $data);

            // Marcar éxito aunque el modelo retorne 0/false cuando no haya cambios reales
            $msj = true;

            // Refrescar documento actualizado
            $documento = $this->inversionistaModel->getById($id);
        }

        View::render('header-admin.php');
        View::render('Dashboard/inversionista/docu-inversionista-update.php', compact('msj', 'documento'));
        View::render('footer-admin.php');
    }



    public function documentInversionistaDeleteAction()
    {
        $id = $this->route_params['id'];
        $this->inversionistaModel->delete($id);

        $redirect = '/al-control/document-inversionista';

        if (!empty($_SERVER['HTTP_REFERER'])) {
            $referer = parse_url($_SERVER['HTTP_REFERER']);

            $path  = $referer['path'] ?? '';
            $query = isset($referer['query']) ? '?' . $referer['query'] : '';

            if ($path !== '') {
                $redirect = $path . $query;
            }
        }

        header('Location: ' . $redirect, true, 302);
        exit();
    }


    public function ubicacioninversionistaAction()
    {
        $id = $this->route_params['id'];

        $categorias = [
            '1' => 'kits',
            '2' => 'acuerdos',
            '3' => 'convocatoria',
            '4' => 'directorio',
            '5' => 'estados',
            '6' => 'conferencia',
            '7' => 'ejecutivo',
            '8' => 'presentaciones',
        ];

        $categoria = $categorias[$id] ?? 'directorio';

        $items = $this->inversionistaModel->getDocumentosAgrupadosPorCategoria($categoria);

        View::render('header-admin.php');
        View::render('Dashboard/inversionista/docu-detalles-ubicaciones.php', compact('items', 'categoria', 'id'));
        View::render('footer-admin.php');
    }

    public function documentacionAction()
    {
        View::render('header-admin.php');
        View::render('Dashboard/documentacion/docu-inversionista.php');
        View::render('footer-admin.php');
    }


    public function ubicaciondocumentacionAction()
    {
        $id = $this->route_params['id'];

        $categorias = [
            '1' => 'documento',
            '2' => 'politicas',
            '3' => 'procedimientos',
            '4' => 'reglamentos',
            '5' => 'otros',
        ];

        $categoria = isset($categorias[$id]) ? $categorias[$id] : 'Categoría no encontrada';

        $total = $this->inversionistaModel->getAllDocument($categoria);

        View::render('header-admin.php');
        View::render('Dashboard/documentacion/docu-detalles-ubicaciones.php', compact('total'));
        View::render('footer-admin.php');
    }

    private function dispatchDeployWorkflow($workflowFile, $ref, $defaultReason)
    {
        $OWNER = getenv('BO_GITHUB_OWNER') ?: '';
        $REPO = getenv('BO_GITHUB_REPO') ?: '';
        $TOKEN = getenv('BO_GITHUB_TOKEN') ?: '';
        if (!$OWNER || !$REPO || !$TOKEN || !preg_match('/^[A-Za-z0-9_.-]+$/', $OWNER) || !preg_match('/^[A-Za-z0-9_.-]+$/', $REPO) || strcasecmp($REPO, 'AlicorpWeb') === 0 || preg_match('/(?:ecuador|[-_]ec)$/i', $REPO)) {
            http_response_code(503);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => false, 'message' => 'Configura el repositorio y token exclusivos de Bolivia.']);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $reason = isset($input['reason']) && trim((string) $input['reason']) !== ''
            ? trim((string) $input['reason'])
            : $defaultReason;

        $ch = curl_init("https://api.github.com/repos/$OWNER/$REPO/actions/workflows/$workflowFile/dispatches");
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer $TOKEN",
                "Accept: application/vnd.github+json",
                "X-GitHub-Api-Version: 2022-11-28",
                "User-Agent: huako-tech"
            ],
            CURLOPT_POSTFIELDS => json_encode([
                'ref' => $ref,
                'inputs' => ['reason' => $reason]
            ]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20
        ]);

        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $ok = $code === 204;
        http_response_code($ok ? 200 : 500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'ok' => $ok,
            'code' => $code,
            'message' => $ok ? 'Workflow iniciado correctamente.' : 'No se pudo iniciar el workflow.',
            'error' => $curlError ?: null,
            'body' => $response
        ]);
        exit;
    }

    public function ajaxStagingAction()
    {
        $this->dispatchDeployWorkflow(
            'merge-dev-into-staging.yml',
            'dev',
            'Deploy solicitado desde Alicorp Control: dev -> staging'
        );
    }

    public function ajaxProductionAction()
    {
        $this->dispatchDeployWorkflow(
            'merge-staging-into-pro.yml',
            'dev',
            'Deploy solicitado desde Alicorp Control: staging -> pro'
        );
    }

    public function deploysAction()
    {
        View::render('header-admin.php');
        View::render('Deploys/deploys.php');
        View::render('footer-admin.php');
    }

    public function guardarOrdenEjecutivoAction()
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
            exit;
        }
        // Token de sesión, no permite que un sitio externo cambie el orden.
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (empty($_SESSION['csrf_orden_ejecutivo']) || !hash_equals($_SESSION['csrf_orden_ejecutivo'], $token)) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Sesión inválida. Recarga la página.']);
            exit;
        }
        $payload = json_decode(file_get_contents('php://input'), true);
        $idioma = $payload['idioma'] ?? '';
        $ids = $payload['ids'] ?? null;
        if (!in_array($idioma, ['espaniol', 'ingles'], true) || !is_array($ids) || !$ids || count($ids) > 1000) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Datos de orden inválidos.']);
            exit;
        }
        $validados = [];
        foreach ($ids as $id) {
            if (!is_int($id) || $id <= 0 || in_array($id, $validados, true)) {
                http_response_code(422);
                echo json_encode(['success' => false, 'message' => 'IDs repetidos o inválidos.']);
                exit;
            }
            $validados[] = $id;
        }
        try {
            $this->inversionistaModel->guardarOrdenPorIdioma('ejecutivo', $idioma, $validados);
            echo json_encode(['success' => true, 'message' => 'Orden guardado. Ya se aplica a la web pública.']);
        } catch (\InvalidArgumentException $e) {
            http_response_code(409);
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        } catch (\Throwable $e) {
            error_log('Error al ordenar ejecutivos: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'No se pudo guardar el orden.']);
        }
        exit;
    }

    public function guardarOrdenInversionistaAction()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $input = json_decode(file_get_contents('php://input'), true);

            if (!$input || empty($input['items']) || !is_array($input['items'])) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Datos inválidos para guardar el orden.'
                ]);
                exit;
            }

            $categoria = trim($input['categoria'] ?? '');
            $items = $input['items'];

            if ($categoria === '') {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Categoría no enviada.'
                ]);
                exit;
            }

            foreach ($items as $item) {
                $orden = isset($item['orden']) ? (int)$item['orden'] : 0;
                $idsString = trim($item['ids'] ?? '');

                if ($orden <= 0 || $idsString === '') {
                    continue;
                }

                $ids = array_filter(array_map('intval', explode(',', $idsString)));

                foreach ($ids as $idDoc) {
                    $this->inversionistaModel->actualizarOrdenDocumento($idDoc, $orden);
                }
            }

            echo json_encode([
                'success' => true,
                'message' => 'Orden guardado correctamente.'
            ]);
            exit;

        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error interno al guardar el orden.',
                'error' => $e->getMessage()
            ]);
            exit;
        }
    }

}
