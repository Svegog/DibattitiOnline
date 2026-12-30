<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../config/chat.php';
require_once __DIR__ . '/../config/config.php';
foreach (["helpers", "repositories", "controllers"] as $direc) {
    foreach (glob(__DIR__ . "/../" . $direc . "/*.php") as $file) {
        require_once $file;
    }
}

$repositoriesForController = [
    'AuthController'       => 'UserRepository',
    'UserController'       => 'UserRepository',
    'CourseController'     => 'CourseRepository',
    'VenueController'      => 'VenueRepository',
    'DebateController'     => 'DebateRepository',
    'EnrollmentController' => 'EnrollmentRepository',
    'ChatController'       => 'DebateRepository',
];

$nomiId = ['dibattiti' => 'dibattito', 'utenti' => 'utente'];

try {
    require_once __DIR__ . '/../config/database.php';

    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    if (strpos($path, $base) !== 0) {
        ResponseHelper::error('Percorso non valido', 404);
        exit;
    }
    $resource = trim(substr($path, strlen($base)), '/');

    $routes = require __DIR__ . '/routes.php';
    $parametri = [];
    if (!isset($routes[$resource]) || strpos($resource, '{') !== false) {
        $parti = explode('/', $resource);
        $id = $parti[1] ?? '';
        $parti[1] = '{id}';
        $resource = implode('/', $parti);
        if ($id === '' || !isset($routes[$resource])) {
            ResponseHelper::error('Endpoint non trovato', 404);
            exit;
        }
        if (!ctype_digit($id) || (int)$id < 1) {
            ResponseHelper::error('ID ' . $nomiId[$parti[0]] . ' non valido', 400);
            exit;
        }
        $parametri[] = (int)$id;
    }

    $method = $_SERVER['REQUEST_METHOD'];
    $metodi = $routes[$resource];
    if (!isset($metodi[$method])) {
        header('Allow: ' . implode(', ', array_keys($metodi)));
        ResponseHelper::error('Metodo non consentito', 405);
        exit;
    }

    [$controller, $azione] = $metodi[$method];
    $repository = new $repositoriesForController[$controller]($db);
    (new $controller($repository))->$azione(...$parametri);

} catch (mysqli_sql_exception $e) {
    // Gli errori di vincolo sono tipicamente dovuti a ID autore/categoria inesistenti.
    if (in_array($e->getCode(), array(1452, 1062), true)) {
        ResponseHelper::error('Riferimento a una sede, un corso o un dibattito non valido', 400);
    } else {
        ResponseHelper::error('Errore del database: ' . $e->getMessage(), 500);  // errore specifico che sarebbe da togliere in produzione
    }
} catch (Throwable $e) {
    ResponseHelper::error('Errore interno del server: ' . $e->getMessage(), 500);
}
