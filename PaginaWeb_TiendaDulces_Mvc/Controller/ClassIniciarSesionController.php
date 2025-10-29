<?php
ob_start(); // Inicia el buffer de salida
require_once BASE_PATH . DIRECTORY_SEPARATOR . 'Model' . DIRECTORY_SEPARATOR . 'ClassIniciarSesion.php';

// Verifica si la sesión no está iniciada antes de llamarla
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class ClassIniciarSesionController {
    private $auth;

    public function __construct() {
        $this->auth = new ClassIniciarSesion();
    }

    public function iniciarSesion($correo, $contrasena) {
        $usuario = $this->auth->validarCredenciales($correo, $contrasena);
        if ($usuario) {
            $_SESSION['usuario'] = $usuario;
            echo "<script>
            window.location.href = 'index.php';
        </script>";
            exit();
        } else {
            echo "<script>
            window.location.href = 'index.php?entity=Login&action=login&error=1';
        </script>";
            exit();
        }
    }

    public function cerrarSesion() {
        session_destroy();
            echo "<script>
            window.location.href = 'index.php';
        </script>";
        exit();
    

    }
}
?>