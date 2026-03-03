<?php
/* Clase usuario para gestionar con API RESTful
 * Permite operaciones CRUD (Crear, Leer, Actualizar, Eliminar)
 * Requiere conexión a una base de datos MySQL
 */

// Configuracion del reporte de errores
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', 0);

class Admin
{
    private $conn;

    // Constructor que recibe la conexión a la base de datos
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Métodos para manejar usuarios
    // Agregar un nuevo usuario
    public function addUsuario($data)
    {
        $claveCorrecta = "Admin_PLP_Tech_2025_COVISAB_SFL";

        if (!isset($data['key']) || $data['key'] !== $claveCorrecta) {
            http_response_code(403);
            echo json_encode(["error" => "Clave de seguridad inválida"]);
            exit;
        }

        if (!isset($data['usr_nombre']) || !isset($data['imagen']) || !isset($data['usr_email']) || !isset($data['usr_pass'])) {
            http_response_code(400);
            echo json_encode(["error" => "Datos incompletos"]);
        } else {
            $usr_nombre = $data['usr_nombre'];
            $usr_apellido = $data['usr_apellido'];
            $usr_ci = $data['usr_ci'];
            $usr_nac = $data['usr_nac'];
            $usr_email = $data['usr_email'];
            $usr_pass = password_hash($data['usr_pass'], PASSWORD_DEFAULT);
            $usr_tel = $data['usr_tel'];
            $usr_estado = 'Aceptado';

            // Procesar imagen base64
            $img_data = $data['imagen'];
            if (preg_match('/^data:image\/(\w+);base64,/', $img_data, $type)) {
                $img_data = substr($img_data, strpos($img_data, ',') + 1);
                $img_data = base64_decode($img_data);
                $ext = strtolower($type[1]);
                $img_name = uniqid() . "." . $ext;
                $img_path = __DIR__ . "/uploads/" . $img_name;
                if (!is_dir(__DIR__ . "/uploads/")) {
                    mkdir(__DIR__ . "/uploads/", 0777, true);
                }
                if (file_put_contents($img_path, $img_data) === false) {
                    http_response_code(500);
                    echo json_encode(["error" => "No se pudo guardar la imagen"]);
                    exit;
                }
            } else {
                http_response_code(400);
                echo json_encode(["error" => "Formato de imagen inválido"]);
                exit;
            }

            $stmt = $this->conn->prepare("INSERT INTO usuario (usr_ci, usr_nombre, usr_apellido, usr_nac, usr_email, usr_pass, usr_estado, usr_tel, usr_rol, usr_fechaSolicitud, usr_fechaRegistro, imagen)
			VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Admin', NOW(), NOW(), ?);");

            $stmt->bind_param(
                "sssssssss",
                $usr_ci,
                $usr_nombre,
                $usr_apellido,
                $usr_nac,
                $usr_email,
                $usr_pass,
                $usr_estado,
                $usr_tel,
                $img_name
            );

            $result = $stmt->execute();
            return $result;
        }
    }

    //Iniciar sesión de usuario
    public function loginUsuario($data)
    {
        if (!isset($data['usr_email']) || !isset($data['usr_pass'])) {
            http_response_code(400);
            return json_encode(["error" => "Datos incompletos"]);
        } else {
            $usr_email = $data['usr_email'];
            $usr_pass = $data['usr_pass'];

            // Buscar usuario por email
            $stmt = $this->conn->prepare("SELECT * FROM usuario WHERE usr_email = ? AND usr_rol = 'Admin'");
            $stmt->bind_param("s", $usr_email);
            $stmt->execute();
            $result = $stmt->get_result();

            if (mysqli_num_rows($result) > 0) {

                $usuario = mysqli_fetch_assoc($result);

                if (password_verify($usr_pass, $usuario['usr_pass'])) {

                    //Generar token nueva
                    $usr_key = md5($usuario['usr_email'] . time());

                    //Verificar si ya existe un token previo
                    $stmt = $this->conn->prepare("SELECT * FROM access_token WHERE id_usuario = ?");
                    $stmt->bind_param("i", $usuario['usr_id']);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if (mysqli_num_rows($result) > 0) {
                        //Actualizar token existente
                        $stmt = $this->conn->prepare("
                        UPDATE access_token
                        SET token = ?, 
                            fecha_creado = NOW(), 
                            fecha_vencimiento = DATE_ADD(NOW(), INTERVAL 12 HOUR)
                        WHERE id_usuario = ?
                    ");
                        $stmt->bind_param("si", $usr_key, $usuario['usr_id']);
                    } else {
                        //Crear token nueva
                        $stmt = $this->conn->prepare("
                        INSERT INTO access_token(id_usuario, token)
                        VALUES(?, ?)
                    ");
                        $stmt->bind_param("is", $usuario['usr_id'], $usr_key);
                    }

                    $result = $stmt->execute();

                    if ($result) {
                        http_response_code(200);
                        return json_encode([
                            "usuario" => [
                                $usuario['usr_id'],
                                $usuario['usr_ci'],
                                $usuario['usr_nombre'],
                                $usuario['usr_apellido'],
                                $usuario['usr_email'],
                                $usuario['imagen'],
                                $usuario['uni_id'],
                                $usuario['usr_rol'],
                                $usr_key
                            ]
                        ]);
                    } else {
                        http_response_code(500);
                        return json_encode(["error" => "Error al generar el token"]);
                    }

                } else {
                    http_response_code(400);
                    return json_encode(["error" => "Contraseña incorrecta"]);
                }
            } else {
                http_response_code(400);
                return json_encode(["error" => "Usuario no encontrado"]);
            }
        }
    }

    //Logout
    public function logoutUsuario($data)
    {
        if (!isset($data['usr_key'])) {
            http_response_code(400);
            return json_encode(["error" => "Datos incompletos"]);
        } else {
            $key = $data['usr_key'];
            //eliminar el token de la base de datos
            $query = "DELETE FROM access_token WHERE token = '$key'";
            $result = mysqli_query($this->conn, $query);
            if ($result) {
                http_response_code(200);
                return json_encode(["success" => true]);
            } else {
                http_response_code(500);
                return json_encode(["error" => "Error al cerrar sesión"]);
            }
        }
    }


    // Obtener un usuario por ID
    public function getUsuarioById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM usuario WHERE usr_id = ? ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $usuario = mysqli_fetch_assoc($result);
        $stmt->close();
        return $usuario;
    }

    // Actualizar un usuario por ID
    public function updateUsuario($data)
    {
        $usr_id = $data['usr_id'];
        $usr_nombre = $data['usr_nombre'];
        $usr_apellido = $data['usr_apellido'];
        $usr_nac = $data['usr_nac'];
        $usr_email = $data['usr_email'];
        $usr_tel = $data['usr_tel'];

        $stmt = $this->conn->prepare("UPDATE usuario SET usr_nombre = ?, usr_apellido = ?, usr_nac = ?, usr_email = ?, usr_tel = ? WHERE usr_id = ?;");
        $stmt->bind_param(
            "sssssi",
            $usr_nombre,
            $usr_apellido,
            $usr_nac,
            $usr_email,
            $usr_tel,
            $usr_id
        );
        $result = $stmt->execute();
        if ($result) {
            return true;
        } else {
            return false;
        }
    }
}