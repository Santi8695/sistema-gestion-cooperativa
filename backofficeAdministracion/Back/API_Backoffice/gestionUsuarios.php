<?php
session_start();

// Configuracion del reporte de errores
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', 0);

class UsuariosAdmin
{
    private $conn;

    // Constructor que recibe la conexión a la base de datos
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Métodos para manejar usuarios
    // Obtener todos los usuarios
    public function getPeticionesUsuarios()
    {
        $stmt = $this->conn->prepare("SELECT usr_id, usr_ci, usr_nombre, usr_apellido, usr_email, usr_tel, usr_fechaSolicitud, usr_estado, imagen, usr_comprobanteHabitacion FROM usuario WHERE usr_estado='pendiente';");
        $stmt->execute();
        $result = $stmt->get_result();
        $usuarios = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $usuarios[] = $row;
        }
        $stmt->close();
        return $usuarios;
    }

    public function aceptarUsuario($idUsuario, $estado, $unidad)
    {
        $stmt = $this->conn->prepare("UPDATE usuario SET usr_estado = ?, usr_fechaRegistro=NOW() WHERE usr_id = ?");
        $stmt->bind_param("si", $estado, $idUsuario);

        $result = $stmt->execute();

        if ($result) {
            $stmtUni = $this->conn->prepare("INSERT INTO asigna (usr_id, uni_id, fechaAsignacion) VALUES (?, ?, NOW()) ON DUPLICATE KEY UPDATE fechaAsignacion = VALUES(fechaAsignacion)");
            $stmtUni->bind_param("ii", $idUsuario, $unidad);

            $resultUnidad = $stmtUni->execute();
            if ($resultUnidad) {
                return true;
            } else {
                return false;
            }
        }
    }

    public function rechazarUsuario($idUsuario, $estado)
    {
        $stmt = $this->conn->prepare("UPDATE usuario SET usr_estado = ? WHERE usr_id = ?;");
        $stmt->bind_param("si", $estado, $idUsuario);

        $result = $stmt->execute();
        if ($result) {
            return true;
        } else {
            return false;
        }
    }

    public function getSocios()
    {
        $stmt = $this->conn->prepare("SELECT u.usr_id, u.usr_ci, u.usr_nombre, u.usr_apellido, u.usr_email, u.usr_tel, u.usr_fechaRegistro, u.usr_estado, u.imagen, a.uni_id FROM usuario u INNER JOIN asigna a ON u.usr_id=a.usr_id WHERE usr_estado='aceptado' AND usr_rol='socio';");
        $stmt->execute();

        $result = $stmt->get_result();
        $usuarios = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $usuarios[] = $row;
        }
        $stmt->close();
        return $usuarios;
    }

    public function getSocioById($id)
    {
        $stmt = $this->conn->prepare("SELECT u.usr_nombre, u.usr_apellido, u.usr_email, u.usr_ci, u.usr_tel, u.imagen, a.uni_id FROM usuario u INNER JOIN asigna a ON u.usr_id=a.usr_id WHERE u.usr_id=?;");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $tareas = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $tareas[] = $row;
        }
        $stmt->close();
        return $tareas;
    }
}