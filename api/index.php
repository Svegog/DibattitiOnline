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