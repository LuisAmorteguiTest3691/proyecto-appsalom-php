<?php 

require_once __DIR__ . '/../includes/app.php';

use Controllers\LoginController;
use MVC\Router;

$router = new Router();

// Inicio de sesion
$router->get('/', [LoginController::class, 'login']);
$router->post('/', [LoginController::class, 'login']);
$router->get('/logout', [LoginController::class, 'logout']);

// Recuperar password
$router->get('/restore-password', [LoginController::class, 'restorePassword']);
$router->post('/restore-password', [LoginController::class, 'restorePassword']);
$router->get('/restore-password-validation', [LoginController::class, 'restorePasswordValidation']);
$router->post('/restore-password-validation', [LoginController::class], 'restorePasswordValidation');

// Crer cuenta
$router->get('/register', [LoginController::class, 'register']);
$router->post('/register', [LoginController::class, 'register']);

// Comprueba y valida las rutas, que existan y les asigna las funciones del Controlador
$router->comprobarRutas();