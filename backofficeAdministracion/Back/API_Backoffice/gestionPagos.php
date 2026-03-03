<?php

// Configuracion del reporte de errores
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', 0);

class Pago
{
    private $conn;

    // Constructor que recibe la conexión a la base de datos
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Métodos para manejar tareas
    public function crearPago($data)
    {
        if (
            !isset($data['pago_cuota']) || !isset($data['pago_tipo']) ||
            !isset($data['pago_fechaInicial']) || !isset($data['pago_fechaFinal'])
        ) {
            http_response_code(400);
            echo json_encode(["error" => "Datos incompletos"]);
            return false;
        }

        $pago_cuota = $data['pago_cuota'];
        $pago_tipo = $data['pago_tipo'];
        $pago_desc = $data['pago_desc'];
        $pago_fechaInicial = $data['pago_fechaInicial'];
        $pago_fechaFinal = $data['pago_fechaFinal'];

        $stmt = $this->conn->prepare("INSERT INTO pago (pago_cuota, pago_desc, pago_fechaInicial, pago_fechaFinal, pago_tipo) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("dssss", $pago_cuota, $pago_desc, $pago_fechaInicial, $pago_fechaFinal, $pago_tipo);
        $result = $stmt->execute();

        if (!$result) {
            http_response_code(500);
            echo json_encode(["error" => "Error al insertar el pago"]);
            return false;
        }

        $pago_id = $this->conn->insert_id;

        $queryUnidades = "SELECT uni_id FROM unidadHabitacional";
        $resultUnidades = $this->conn->query($queryUnidades);

        while ($row = $resultUnidades->fetch_assoc()) {
            $uni_id = $row['uni_id'];
            $stmtRealiza = $this->conn->prepare("INSERT INTO realiza (uni_id, pago_id, pago_fechaRealizacion, pago_comprobante, pago_estado) VALUES (?, ?, NULL, NULL, 'No Realizado')");
            $stmtRealiza->bind_param("ii", $uni_id, $pago_id);
            $stmtRealiza->execute();
        }
        return true;
    }

    public function crearPagoUnidadEspecifica($data)
    {
        if (
            !isset($data['pago_cuota']) || !isset($data['pago_tipo']) ||
            !isset($data['pago_fechaInicial']) || !isset($data['pago_fechaFinal']) ||
            !isset($data['uni_id'])
        ) {
            return false;
        }

        $pago_cuota = $data['pago_cuota'];
        $pago_tipo = $data['pago_tipo'];
        $pago_desc = $data['pago_desc'];
        $pago_fechaInicial = $data['pago_fechaInicial'];
        $pago_fechaFinal = $data['pago_fechaFinal'];
        $uni_id = $data['uni_id'];

        $stmt = $this->conn->prepare("INSERT INTO pago (pago_cuota, pago_desc, pago_fechaInicial, pago_fechaFinal, pago_tipo) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("dssss", $pago_cuota, $pago_desc, $pago_fechaInicial, $pago_fechaFinal, $pago_tipo);
        $result = $stmt->execute();

        if (!$result) {
            return false;
        }

        $pago_id = $this->conn->insert_id;

        $stmtRealiza = $this->conn->prepare("INSERT INTO realiza (uni_id, pago_id, pago_fechaRealizacion, pago_comprobante, pago_estado) VALUES (?, ?, NULL, NULL, 'No Realizado')");
        $stmtRealiza->bind_param("ii", $uni_id, $pago_id);
        $resultRealiza = $stmtRealiza->execute();

        if (!$resultRealiza) {
            return false;
        }

        return true;
    }

    //Obtener pagos por revisar
    public function getRevisionPagos()
    {
        $stmt = $this->conn->prepare(
            "SELECT r.pago_id, r.uni_id, p.pago_cuota, p.pago_tipo, p.pago_desc, r.pago_estado, r.pago_fechaRealizacion, r.pago_comprobante
         FROM pago p
         LEFT JOIN realiza r ON p.pago_id = r.pago_id
         WHERE r.pago_estado = ?
         ORDER BY r.pago_fechaRealizacion ASC"
        );
        $estado = 'Revision';
        $stmt->bind_param("s", $estado);
        $stmt->execute();
        $result = $stmt->get_result();

        $pagos = [];
        while ($row = $result->fetch_assoc()) {
            $pagos[] = $row;
        }
        return $pagos;
    }

    public function updateEstadoPago($idPago, $idUnidad, $estado)
    {
        $stmt = $this->conn->prepare(
            "UPDATE realiza SET pago_estado = ? WHERE uni_id = ? AND pago_id = ?"
        );
        $stmt->bind_param("sii", $estado, $idUnidad, $idPago);
        $result = $stmt->execute();

        return $result;
    }

    public function getPagoByUsuarioId($uni_id)
    {
        $stmt = $this->conn->prepare("SELECT r.pago_id, r.uni_id, p.pago_cuota, p.pago_tipo, p.pago_desc, r.pago_fechaRealizacion, r.pago_comprobante FROM pago p LEFT JOIN realiza r ON p.pago_id = r.pago_id 
        WHERE r.pago_estado='Realizado' AND r.uni_id=? ORDER BY r.pago_fechaRealizacion ASC;");

        $stmt->bind_param("i", $uni_id);
        $stmt->execute();

        $result = $stmt->get_result();
        $tareas = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $tareas[] = $row;
        }
        $stmt->close();
        return $tareas;
    }

    public function getEstadisticasPagos()
    {
        $query = "SELECT 
                    
                    sum(CASE WHEN r.pago_estado = 'Realizado' 
                    AND MONTH(r.pago_fechaRealizacion) = MONTH(CURDATE()) 
                    AND YEAR(r.pago_fechaRealizacion) = YEAR(CURDATE()) 
                    THEN p.pago_cuota ELSE 0 END) AS recMen,

                    sum(CASE WHEN r.pago_estado = 'Realizado' 
                    AND MONTH(r.pago_fechaRealizacion) = MONTH(CURDATE()-INTERVAL 1 MONTH) 
                    AND YEAR(r.pago_fechaRealizacion) = YEAR(CURDATE()) 
                    THEN p.pago_cuota ELSE 0 END) AS recMenAnt,

                    sum(CASE WHEN r.pago_estado = 'Realizado'
                    AND YEAR(r.pago_fechaRealizacion) = YEAR(CURDATE())
                    THEN p.pago_cuota ELSE 0 END) AS recAn,

                    sum(CASE WHEN r.pago_estado = 'Realizado' 
                    AND MONTH(r.pago_fechaRealizacion) = MONTH(CURDATE()) 
                    AND YEAR(r.pago_fechaRealizacion) = YEAR(CURDATE()-INTERVAL 1 YEAR) 
                    THEN p.pago_cuota ELSE 0 END) AS recAnAnt,

                    sum(CASE 
                    WHEN r.pago_estado = 'Atrasado' 
                    AND month(p.pago_fechaFinal) = month(CURDATE()) 
                    AND year(p.pago_fechaFinal) = year(CURDATE()) 
                    THEN 1 ELSE 0 END) AS pagAtrMen,

		            sum(CASE 
                    WHEN r.pago_estado = 'Atrasado' 
                    AND month(p.pago_fechaFinal) = month(CURDATE() -INTERVAL 1 MONTH) 
                    AND year(p.pago_fechaFinal) = year(CURDATE())
                    THEN 1 ELSE 0 END) AS pagAtrMenAnt

                    FROM pago p INNER JOIN realiza r ON p.pago_id = r.pago_id;";

        /*Como va todo en una unica consulta y solo generaria 1 linea en el arreglo (el objeto pero en un unico espacio del arreglo), devuelvo la unica fila directamente*/
        $result = mysqli_query($this->conn, $query);
        $row = mysqli_fetch_assoc($result);
        return $row;
    }

    public function revisarIncumplimientos()
    {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS incumplimientos FROM (
            SELECT u.usr_id, SUM(t.tarea_cantidadHorasTrabajadas) AS horasJornadaAnterior
            FROM usuario u
            LEFT JOIN tarea t ON u.usr_id = t.usr_id AND YEARWEEK(t.tarea_fecha, 1) = YEARWEEK(CURDATE() - INTERVAL 1 WEEK, 1)
            WHERE u.usr_rol = 'Socio' AND u.usr_estado = 'Aceptado'
            GROUP BY u.usr_id
            HAVING horasJornadaAnterior < 21 OR horasJornadaAnterior IS NULL
        ) AS sub"
        );

        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row['incumplimientos'];
    }

    public function insertarCompensacionJornada()
    {
        $incumplimientosContados = $this->revisarIncumplimientos();

        $desc = 'Recargo por incumplimiento de jornada laboral semanal';
        $stmtVerificar = $this->conn->prepare(
            "SELECT COUNT(*) AS insertado 
         FROM pago 
         WHERE YEARWEEK(pago_fechaInicial, 1) = YEARWEEK(CURDATE(), 1)
         AND pago_desc = ?"
        );
        $stmtVerificar->bind_param("s", $desc);
        $stmtVerificar->execute();
        $resultVerificar = $stmtVerificar->get_result();
        $row = $resultVerificar->fetch_assoc();
        $existencia = $row['insertado'];

        if ($existencia == 0 && $incumplimientosContados > 0) {

            $cuota = 10;
            $tipo = 'Recargo';
            $stmtInsert = $this->conn->prepare(
                "INSERT INTO pago (pago_cuota, pago_desc, pago_fechaInicial, pago_fechaFinal, pago_tipo)
             VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 WEEK), ?)"
            );
            $stmtInsert->bind_param("iss", $cuota, $desc, $tipo);
            $stmtInsert->execute();
            $pago_id = $this->conn->insert_id;

            $stmtUnidades = $this->conn->prepare(
                "SELECT a.uni_id, SUM(t.tarea_cantidadHorasTrabajadas) AS totalHoras
             FROM usuario u
             INNER JOIN asigna a ON u.usr_id = a.usr_id
             LEFT JOIN tarea t ON u.usr_id = t.usr_id
                 AND YEARWEEK(t.tarea_fecha, 1) = YEARWEEK(CURDATE() - INTERVAL 1 WEEK, 1)
             WHERE u.usr_rol = 'Socio' AND u.usr_estado = 'Aceptado'
             GROUP BY a.uni_id"
            );
            $stmtUnidades->execute();
            $resultUnidades = $stmtUnidades->get_result();

            $stmtRealiza = $this->conn->prepare(
                "INSERT INTO realiza (uni_id, pago_id, pago_estado)
             VALUES (?, ?, 'No Realizado')
             ON DUPLICATE KEY UPDATE pago_estado = VALUES(pago_estado)"
            );

            while ($row = $resultUnidades->fetch_assoc()) {
                $uni_id = $row['uni_id'];
                $totalHoras = $row['totalHoras'] ?? 0;

                if ($totalHoras < 21) {
                    $stmtRealiza->bind_param("ii", $uni_id, $pago_id);
                    $stmtRealiza->execute();
                }
            }

            return ['success' => true, 'mensaje' => 'Pago y compensaciones generadas correctamente'];
        }

        return ['success' => true, 'mensaje' => 'No hay incumplimientos o ya existe el pago'];
    }
}

?>