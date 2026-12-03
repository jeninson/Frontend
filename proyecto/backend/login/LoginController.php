<?php 
    include_once('../config.php');

    class LoginController {
        private $Usuario;
        private $Clave;

        public function __construct() {
            // Constructor vacío
        }

        public function validarCredenciales($correo, $clave){
            // Validación de credenciales
            $correo = htmlspecialchars(trim($correo));
            $clave = htmlspecialchars(trim($clave));
            $EmailRegex = '/^[a-zA-Z0-9_.+-]+@[a-zA-Z0-9-]+\.[a-zA-Z0-9-.]+$/';
            $ClaveRegex = '/^[a-zA-Z0-9]+$/';

            if(!preg_match($EmailRegex, $correo) || !preg_match($ClaveRegex, $clave)){
                return false;
            }else{
                $this->Usuario = $correo;
                $this->Clave = $clave;
                return true;
            }
        }

        public function autenticarUsuario(){
            $correo = $this->Usuario;
            $clave = $this->Clave;
            
            // Hacer petición a la base de datos para validar las credenciales
            $conn = Conexion::obtenerConexion();
            // Consulta SQL para verificar las credenciales
            $sql = "SELECT ID, NOMBRES, APELLIDOS, USER, EMAIL FROM `usuarios` WHERE (EMAIL=:usuario OR USER=:usuario) AND PASSWORD=:clave";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':usuario', $correo);
            $stmt->bindParam(':clave', $clave);
            $stmt->execute();
            //  Obtener los resultados
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
?>