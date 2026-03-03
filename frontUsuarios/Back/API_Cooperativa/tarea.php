<?php
session_start();

// Configuracion del reporte de errores
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', 0);

class Tarea
{
    private $conn;

    // Constructor que recibe la conexión a la base de datos
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Métodos para manejar tareas
    // Obtener todas las tareas
    public function getTareasByUsrId($usr_id)
    {
        $stmt = $this->conn->prepare("SELECT tarea_desc, tarea_cantidadHorasTrabajadas, tarea_fecha, tarea_estado, tra_tipo FROM tarea t INNER JOIN trabajo tr ON t.tarea_id = tr.tarea_id where usr_id=? ORDER BY t.tarea_fecha DESC LIMIT 5;");
        $stmt->bind_param("i", $usr_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $tareas = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $tareas[] = $row;
        }
        $stmt->close();
        return $tareas;
    }

    // Agregar una nueva tarea
    public function addTarea($data)
    {
        if (!isset($data['tarea_fecha']) || !isset($data['tra_tipo']) || !isset($data['tarea_cantidadHorasTrabajadas']) || !isset($data['tarea_desc']) || !isset($data['usr_id'])) {
            http_response_code(400);
            echo json_encode(["error" => "Datos incompletos"]);
        } else {
            $tarea_fecha = $data['tarea_fecha'];
            $tra_tipo = $data['tra_tipo'];
            $tarea_cantidadHorasTrabajadas = $data['tarea_cantidadHorasTrabajadas'];
            $tarea_desc = $data['tarea_desc'];
            $usr_id = $data['usr_id'];

            $stmt = $this->conn->prepare("INSERT INTO tarea (tarea_desc, tarea_cantidadHorasTrabajadas, tarea_fecha, usr_id)
                  VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sisi", $tarea_desc, $tarea_cantidadHorasTrabajadas, $tarea_fecha, $usr_id);
            $result = $stmt->execute();

            if ($result) {
                $tarea_id = mysqli_insert_id($this->conn); //levanta la id de la tarea que se inserto recien

                $stmt = $this->conn->prepare("INSERT INTO trabajo (tarea_id, tra_tipo)
                             VALUES (?,?)");
                $stmt->bind_param("is", $tarea_id, $tra_tipo);
                $resultTrabajo = $stmt->execute();

                if ($resultTrabajo) {
                    return true;
                } else {
                    http_response_code(500);
                    echo json_encode(["error" => "Error al registrar tipo de tarea"]);
                    return false;
                }
            } else {
                http_response_code(500);
                echo json_encode(["error" => "Error al registrar tarea"]);
                return false;
            }
        }
    }

    //Funcion para conseguir las horas semanales trabajadas por un usuario
    public function getHorasSemanalesByUsrId($usr_id)
    {
        $stmt = $this->conn->prepare("SELECT SUM(tarea_cantidadHorasTrabajadas) AS totalHoras FROM tarea WHERE usr_id = ? AND tarea_estado='Aceptado' AND YEARWEEK(tarea_fecha, 1) = YEARWEEK(CURDATE(), 1);");
        $stmt->bind_param("i", $usr_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = mysqli_fetch_assoc($result);
        $stmt->close();
        return $row;
    }
}