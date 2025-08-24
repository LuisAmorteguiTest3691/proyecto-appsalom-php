<?php

namespace Controllers;
use MVC\Router;

class LoginController {
    public static function login(Router $router) {
        $router->render('Auth/login');
    }

    public static function logout() {
        echo 'Desde Logout';
    }

    public static function restorePassword(Router $router) {
        $router->render('Auth/olvide-contrasenia');
    }

    public static function restorePasswordValidation() {
        echo 'Validar contraseña';
    }

    public static function register(Router $router) {
        $router->render('Auth/crear-cuenta');
    }
}