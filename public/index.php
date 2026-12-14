<?php

/**
 * Punto de Entrada Principal - Router (Front Controller)
 *
 * Este archivo actúa como el SERVIDOR que recibe todas las peticiones HTTP del CLIENTE.
 *
 * Flujo Cliente-Servidor:
 * 1. CLIENTE (navegador) -> Envía petición HTTP a este archivo
 * 2. SERVIDOR (este archivo) -> Interpreta la URL y delega al controlador apropiado
 * 3. CONTROLADOR -> Procesa la petición, accede al MODELO
 * 4. MODELO -> Consulta/actualiza la base de datos
 * 5. CONTROLADOR -> Genera respuesta HTML usando la VISTA
 * 6. SERVIDOR -> Envía respuesta HTML al CLIENTE
 * 7. CLIENTE -> Renderiza la respuesta en el navegador
 */

// Configuración de rutas base
define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', __DIR__);

// Encabezado HTTP para identificar el Nodo Servidor en arquitectura distribuida (2 nodos)
$serverIp = $_SERVER['SERVER_ADDR'] ?? gethostbyname((string) gethostname());
if (!headers_sent()) {
    header('X-App-Server-IP: ' . str_replace(["\r", "\n"], '', (string) $serverIp));
}

// Autocarga de clases
spl_autoload_register(function (string $class): void {
    $paths = [
        BASE_PATH . '/models/' . $class . '.php',
        BASE_PATH . '/controllers/' . $class . '.php',
        BASE_PATH . '/config/' . $class . '.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            break;
        }
    }
});

// SERVIDOR: Obtiene parámetros de la petición HTTP del CLIENTE
$controllerName = isset($_GET['controller']) ? (string) $_GET['controller'] : 'member';
$action = isset($_GET['action']) ? (string) $_GET['action'] : 'index';

// SERVIDOR: Mapea nombres de controladores a clases (9 módulos)
$controllers = [
    'member' => 'MemberController',
    'class' => 'ClassController',
    'payment' => 'PaymentController',
    'service' => 'ServiceController',
    'locker' => 'LockerController',
    'routine' => 'RoutineController',
    'diet' => 'DietController',
    'access' => 'AccessController',
    'product' => 'ProductController',
];

// SERVIDOR: Valida que el controlador existe
if (!isset($controllers[$controllerName])) {
    http_response_code(404);
    exit('Controlador no encontrado');
}

$controllerClass = $controllers[$controllerName];

// SERVIDOR: Valida que la clase del controlador existe
if (!class_exists($controllerClass)) {
    http_response_code(500);
    exit('Clase del controlador no encontrada: ' . htmlspecialchars($controllerClass, ENT_QUOTES, 'UTF-8'));
}

// SERVIDOR: Crea instancia del controlador y ejecuta la acción
try {
    $controller = new $controllerClass();

    // SERVIDOR: Valida que el método existe
    if (!method_exists($controller, $action)) {
        http_response_code(404);
        exit('Acción no encontrada: ' . htmlspecialchars($action, ENT_QUOTES, 'UTF-8'));
    }

    // SERVIDOR: Ejecuta la acción del controlador
    $controller->$action();
} catch (Exception $e) {
    // SERVIDOR: Maneja errores y envía respuesta segura al CLIENTE
    http_response_code(500);
    exit('Error del servidor: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
