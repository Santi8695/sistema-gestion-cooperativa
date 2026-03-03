<?php

// Configuracion del reporte de errores
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', 0);

class Justificante
{
    private $conn;

    // Constructor que recibe la conexión a la base de datos
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Métodos para manejar tareas
    // Obtener todas las tareas
    public function getRevisionJustificantes()
    {
        $stmt = $this->conn->prepare("SELECT j.jus_validoHasta, j.jus_certificado, t.tarea_id, t.tarea_desc, t.tarea_cantidadHorasTrabajadas, t.tarea_fecha, t.tarea_estado, u.usr_nombre, u.usr_apellido FROM justificadas j INNER JOIN tarea t ON j.tarea_id=t.tarea_id INNER JOIN usuario u ON t.usr_id=u.usr_id WHERE t.tarea_estado='Revision' ORDER BY t.tarea_fecha ASC;");
        $stmt->execute();
        $result = $stmt->get_result();
        $justificantes = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $justificantes[] = $row;
        }
        $stmt->close();
        return $justificantes;
    }

    public function updateEstadoJustificante($idTarea, $estado)
    {
        $stmt = $this->conn->prepare("UPDATE tarea SET tarea_estado='?' WHERE tarea_id=?");
        $stmt->bind_param("is", $idTarea, $estado);
        $result = $stmt->execute();
        if ($result) {
            return true;
        } else {
            return false;
        }
    }
}