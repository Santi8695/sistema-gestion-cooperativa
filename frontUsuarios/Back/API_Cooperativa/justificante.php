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

    // Métodos para manejar justificantes

    // Agregar un justificante
    public function addJustificante($data)
    {
        if (!isset($data['fechaInicio']) || !isset($data['fechaFin']) || !isset($data['tarea_desc']) || !isset($data['jus_certificado']) || !isset($data['usr_id']) || !isset($data['horasCompensadas'])) {
            http_response_code(400);
            echo json_encode(["error" => "Datos incompletos"]);
            return false;
        }

        $inicioJustificante = $data['fechaInicio'];
        $finJustificante = $data['fechaFin'];
        $tarea_cantidadHorasTrabajadas = (int) $data['horasCompensadas'];
        $tarea_desc = $data['tarea_desc'];
        $usr_id = $data['usr_id'];
        $certificado_data = $data['jus_certificado'];

        if (preg_match('/^data:(application\/pdf|image\/\w+);base64,/', $certificado_data, $type)) {
            $certificado_data = substr($certificado_data, strpos($certificado_data, ',') + 1);
            $certificado_data = base64_decode($certificado_data);

            $ext = ($type[1] === 'application/pdf') ? 'pdf' : strtolower($type[1]);
            $certificado_nombre = uniqid() . "." . $ext;
            $certificado_path = __DIR__ . "/certificados/" . $certificado_nombre;

            if (!is_dir(__DIR__ . "/certificados/")) {
                mkdir(__DIR__ . "/certificados/", 0777, true);
            }

            if (file_put_contents($certificado_path, $certificado_data) === false) {
                http_response_code(500);
                echo json_encode(["error" => "No se pudo guardar el certificado"]);
                return false;
            }
        } else {
            http_response_code(400);
            echo json_encode(["error" => "Formato de archivo inválido"]);
            return false;
        }

        $semanasCompletas = intdiv($tarea_cantidadHorasTrabajadas, 21);
        $horasRestantes = $tarea_cantidadHorasTrabajadas % 21;

        for ($i = 0; $i < $semanasCompletas; $i++) {

            $stmt = $this->conn->prepare(
                "INSERT INTO tarea (tarea_desc, tarea_cantidadHorasTrabajadas, tarea_fecha, usr_id)
             VALUES (?, 21, DATE_ADD(?, INTERVAL ? WEEK), ?)"
            );
            $stmt->bind_param("ssis", $tarea_desc, $inicioJustificante, $i, $usr_id);
            $stmt->execute();
            $tarea_id = $stmt->insert_id;

            $stmt2 = $this->conn->prepare(
                "INSERT INTO justificadas (tarea_id, jus_certificado, jus_validoHasta)
             VALUES (?, ?, DATE_ADD(?, INTERVAL ? WEEK))"
            );
            $next = $i + 1;
            $stmt2->bind_param("issi", $tarea_id, $certificado_nombre, $inicioJustificante, $next);
            $stmt2->execute();
        }

        if ($horasRestantes > 0) {

            $stmt = $this->conn->prepare(
                "INSERT INTO tarea (tarea_desc, tarea_cantidadHorasTrabajadas, tarea_fecha, usr_id)
             VALUES (?, ?, DATE_ADD(?, INTERVAL ? WEEK), ?)"
            );
            $stmt->bind_param("sissi", $tarea_desc, $horasRestantes, $inicioJustificante, $semanasCompletas, $usr_id);
            $stmt->execute();
            $tarea_id = $stmt->insert_id;

            $stmt2 = $this->conn->prepare(
                "INSERT INTO justificadas (tarea_id, jus_certificado, jus_validoHasta)
             VALUES (?, ?, ?)"
            );
            $stmt2->bind_param("iss", $tarea_id, $certificado_nombre, $finJustificante);
            $stmt2->execute();
        }

        return true;
    }


    //Funcion para conseguir las justificaciones
    public function getJustificaciones($usrId)
    {
        $stmt = $this->conn->prepare("SELECT j.jus_validoHasta, t.tarea_cantidadHorasTrabajadas, t.tarea_desc, t.tarea_fecha, t.tarea_estado FROM justificadas j INNER JOIN tarea t ON j.tarea_id=t.tarea_id WHERE t.usr_id=?;");
        $stmt->bind_param("i", $usrId);
        $stmt->execute();
        $result = $stmt->get_result();
        $justificante = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $justificante[] = $row;
        }
        $stmt->close();
        return $justificante;
    }
}