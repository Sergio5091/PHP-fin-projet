<?php
session_start();

// Autoload manuel pour les namespaces
spl_autoload_register(function ($class) {
    $file = str_replace('\\', '/', $class) . '.php';
    if (file_exists(__DIR__ . '/../' . $file)) {
        require_once __DIR__ . '/../' . $file;
    }
});

require __DIR__ . '/../vendor/autoload.php';
// Chargement des variables d'environnement à partir du fichier .env
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

// Charge les modèles principaux
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/FruitsModel.php';

$method = $_SERVER["REQUEST_METHOD"];
$path= parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH); 
$router = new \core\Router();
$router->dispatch($method, $path);

?>