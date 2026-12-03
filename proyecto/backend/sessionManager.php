<?php
    class SessionManager {

        public function __construct() {
            // Constructor vacío
        }

        public function obtenerToken($usuario,$idUsuario) {
            // Generar un token único para el usuario
            $token = bin2hex(random_bytes(16));
            // Guardar el token en la sesión del usuario
            session_start();
            $_SESSION['Usuario'] = $usuario;
            $_SESSION['idUsuario'] = $idUsuario;
            $_SESSION['token'] = $token;
            return $token;
        }

        public static function iniciarSesion($usuario) {
            session_start();
            $_SESSION['usuario'] = $usuario;
        }

        public static function cerrarSesion() {
            session_start();
            session_unset();
            session_destroy();
        }

        public static function obtenerUsuario() {
            session_start();
            return isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
        }
    }
?>