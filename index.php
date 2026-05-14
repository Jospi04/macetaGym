<?php
// =============================================
//  ROUTER PRINCIPAL — Front Controller
//  Todas las peticiones pasan por aquí
// =============================================

session_start();

// Definir la raíz del proyecto
define('BASE_PATH', __DIR__);

// Leer la página solicitada (por defecto: home pública)
$page = $_GET['page'] ?? 'home';

// Rutas disponibles
$routes = [
    'home'       => 'views/public/home.php',
    'inscribir'  => 'views/public/inscripcion.php',
    'login'      => 'views/auth/login.php',
    'dashboard'  => 'views/admin/dashboard.php',
];

// Verificar si la ruta existe
if (array_key_exists($page, $routes)) {
    require_once $routes[$page];
} else {
    http_response_code(404);
    echo "<h1>404 - Página no encontrada</h1>";
}
