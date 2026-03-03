<?php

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
    public function getRevisionTareas()
    {
        $stmt = $this->conn->prepare("SELECT tr.tra_tipo, t.tarea_id, t.tarea_desc, t.tarea_cantidadHorasTrabajadas, t.tarea_fecha, t.tarea_estado, u.usr_nombre, u.usr_apellido FROM trabajo tr INNER JOIN tarea t ON tr.tarea_id=t.tarea_id INNER JOIN usuario u ON t.usr_id=u.usr_id WHERE t.tarea_estado='Revision' ORDER BY t.tarea_fecha ASC;");
        $stmt->execute();
        $result = $stmt->get_result();
        $tareas = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $tareas[] = $row;
        }
        $stmt->close();
        return $tareas;
    }

    public function getTareaByUsuarioId($id)
    {
        $stmt = $this->conn->prepare("SELECT tr.tra_tipo, t.tarea_desc, t.tarea_fecha, t.tarea_cantidadHorasTrabajadas FROM trabajo tr INNER JOIN tarea t on tr.tarea_id=t.tarea_id INNER JOIN usuario u ON t.usr_id=u.usr_id WHERE u.usr_id=?;");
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

    public function agregarTareaCustomizada($data)
    {
        if (!isset($data['tarea_fecha'], $data['tra_tipo'], $data['tarea_cantidadHorasTrabajadas'], $data['tarea_desc'], $data['usr_id'])) {
            http_response_code(400);
            echo json_encode(["error" => "Datos incompletos"]);
            return false;
        }

        $tarea_fecha = $data['tarea_fecha'];
        $tra_tipo = $data['tra_tipo'];
        $tarea_cantidadHorasTrabajadas = $data['tarea_cantidadHorasTrabajadas'];
        $tarea_desc = $data['tarea_desc'];
        $usr_id = $data['usr_id'];

        //Insertar en tabla tarea
        $stmtTarea = $this->conn->prepare(
            "INSERT INTO tarea (tarea_desc, tarea_cantidadHorasTrabajadas, tarea_fecha, tarea_estado, usr_id)
         VALUES (?, ?, ?, 'Aceptado', ?)"
        );
        $stmtTarea->bind_param("sisi", $tarea_desc, $tarea_cantidadHorasTrabajadas, $tarea_fecha, $usr_id);

        if (!$stmtTarea->execute()) {
            http_response_code(500);
            echo json_encode(["error" => "Error al registrar tarea: " . $stmtTarea->error]);
            return false;
        }

        $tarea_id = $this->conn->insert_id;

        // Insertar en tabla trabajo
        $stmtTrabajo = $this->conn->prepare(
            "INSERT INTO trabajo (tarea_id, tra_tipo) VALUES (?, ?)"
        );
        $stmtTrabajo->bind_param("is", $tarea_id, $tra_tipo);

        if (!$stmtTrabajo->execute()) {
            http_response_code(500);
            echo json_encode(["error" => "Error al registrar tipo de tarea: " . $stmtTrabajo->error]);
            return false;
        }
        return true;
    }


    public function updateEstadoTarea($idTarea, $estado)
    {
        $stmt = $this->conn->prepare("UPDATE tarea SET tarea_estado=? WHERE tarea_id=?");
        $stmt->bind_param("si", $estado, $idTarea);
        $result = $stmt->execute();
        if ($result) {
            return true;
        } else {
            return false;
        }
    }

    public function getEstadisticasTareas()
    {
        $query = "SELECT 

		SUM(case 
		WHEN t.tarea_estado='Aceptado' AND YEAR(t.tarea_fecha)=YEAR(curdate()) AND MONTH(t.tarea_fecha)=MONTH(curdate()) AND WEEK(t.tarea_fecha)=WEEK(curdate())
        THEN t.tarea_cantidadHorasTrabajadas ELSE 0 
		END) AS totHorTrab,
        
        SUM(case 
		WHEN t.tarea_estado='Aceptado' AND YEAR(t.tarea_fecha)=YEAR(curdate()) AND MONTH(t.tarea_fecha)=MONTH(curdate()) AND WEEK(t.tarea_fecha)=WEEK(curdate() - interval 1 WEEK)
        THEN t.tarea_cantidadHorasTrabajadas ELSE 0
		END) AS totHorTrabAnt,
        
        SUM(case 
		WHEN t.tarea_estado='Aceptado' AND YEAR(t.tarea_fecha)=YEAR(curdate()) AND MONTH(t.tarea_fecha)=MONTH(curdate()) 
        AND WEEK(curdate()) AND t.tarea_cantidadHorasTrabajadas>=21
        THEN 1 ELSE 0
		END) AS totHorCump,
        
        SUM(case 
		WHEN t.tarea_estado='Aceptado' AND YEAR(t.tarea_fecha)=YEAR(curdate()) AND MONTH(t.tarea_fecha)=MONTH(curdate()) 
        AND WEEK(t.tarea_fecha)=WEEK(curdate() - interval 1 WEEK) AND t.tarea_cantidadHorasTrabajadas>=21
        THEN 1 ELSE 0
		END) AS totHorCumpAnt,
        
		SUM(case 
		WHEN t.tarea_estado='Revision' AND YEAR(t.tarea_fecha)=YEAR(curdate()) AND MONTH(t.tarea_fecha)=MONTH(curdate()) AND WEEK(t.tarea_fecha)=WEEK(curdate())
        AND WEEK(curdate()) AND t.tarea_cantidadHorasTrabajadas<21
        THEN 1 ELSE 0
		END) AS totHorIncump,
        
        SUM(case 
		WHEN t.tarea_estado='Revision' AND YEAR(t.tarea_fecha)=YEAR(curdate()) AND MONTH(t.tarea_fecha)=MONTH(curdate()) AND WEEK(t.tarea_fecha)=WEEK(curdate())
        AND WEEK(curdate() - interval 1 WEEK) AND t.tarea_cantidadHorasTrabajadas<21
        THEN 1 ELSE 0
		END) AS totHorIncumpAnt
        
FROM tarea t INNER JOIN usuario u ON t.usr_id=u.usr_id;";

        /*Como va todo en una unica consulta y solo generaria 1 linea en el arreglo (el objeto pero en un unico espacio del arreglo), devuelvo la unica fila directamente*/
        $result = mysqli_query($this->conn, $query);
        $row = mysqli_fetch_assoc($result);
        return $row;
    }
}