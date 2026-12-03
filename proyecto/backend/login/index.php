<?php
    header('Access-Control-Allow-Origin: *');
    header('Content-Type: application/json; charset=utf-8');
    include_once('LoginController.php');
    include_once('../SessionManager.php');
    try{
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $_POST = json_decode(file_get_contents('php://input'), true);
            if(!empty($_POST['correo']) && !empty($_POST['clave'])){
                //Validación de credenciales

                $loginController = new LoginController();
                if(!$loginController->validarCredenciales($_POST['correo'], $_POST['clave'])){
                    http_response_code(400);
                    echo json_encode(['code' => 400, 'msg' => 'Las credenciales no tienen un formato válido']);
                    exit;
                }
                
                $resultado = $loginController->autenticarUsuario();              
                if(count($resultado) > 0){
                    //Generar token
                    $sesion = new SessionManager();
                    $token = $sesion->obtenerToken($resultado[0]['NOMBRES']." ".$resultado[0]['APELLIDOS'], $resultado[0]['ID']);
                    http_response_code(200);
                    echo json_encode(['code' => 200, 'msg' => 'Inicio de sesión exitoso', 'token' => $token, 'data' => $resultado]);
                }else{
                    http_response_code(401);
                    echo json_encode(['code' => 401, 'msg' => 'Las credenciales son inválidas']);
                }
            }else{
                http_response_code(400);
                echo json_encode(['code' => 400, 'msg' => 'Faltan parámetros requeridos']);
                exit;
            }
        } else {
            http_response_code(405);
            echo json_encode(['code' => 405, 'msg' => 'Método no permitido']);

        }
    }catch(Exception $e){
        http_response_code(500);
        echo json_encode(['code' => 500, 'msg' => $e->getMessage()]);
    }
?>