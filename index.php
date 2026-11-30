<?php
define('ROOT_PATH', __DIR__);
define('BASE_URL', '/');

// cookie de session protégé : pas lisible en JavaScript, envoyé seulement depuis notre site
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']),
    'samesite' => 'Lax',
]);
session_start();

require_once ROOT_PATH . '/load_env.php';

spl_autoload_register();

use App\Controller\Controller;

$controller = new Controller();
$controller->route();
