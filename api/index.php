<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../config/chat.php';
foreach (["helpers", "repositories", "controllers"] as $direc) {
    foreach (glob(__DIR__ . "/../" . $direc . "/*.php") as $file) {
        require_once $file;
    }
}

try {
    require_once __DIR__ . '/../config/database.php';

} catch (mysqli_sql_exception $e) {
    // Gli errori di vincolo sono tipicamente dovuti a ID autore/categoria inesistenti.
    if (in_array($e->getCode(), array(1452, 1062), true)) {
        ResponseHelper::error('Riferimento a una sede, un corso o un dibattito non valido', 400);
    } else {
        ResponseHelper::error('Errore del database: ' . $e->getMessage(), 500);  // errore specifico da togliere in produzione
    }
} catch (Throwable $e) {
    ResponseHelper::error('Errore interno del server: ' . $e->getMessage(), 500);
}
