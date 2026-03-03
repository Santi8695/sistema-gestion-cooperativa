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

    // Métodos para manejar pagos

    //Actualizar pagos (que se atrasen)
    public function actualizarPagosAtrasados()
    {
        $query = "UPDATE realiza r INNER JOIN pago p ON r.pago_id = p.pago_id SET r.pago_estado = 'Atrasado' WHERE r.pago_estado = 'No Realizado' AND p.pago_fechaFinal < curdate()";
        mysqli_query($this->conn, $query);
    }

    // Obtener todos los pagos pendientes
    public function getAllPagosPendientes($uni_id)
    {
        $this->actualizarPagosAtrasados();
        $stmt = $this->conn->prepare("SELECT p.pago_id, p.pago_cuota, p.pago_fechaInicial, p.pago_fechaFinal, p.pago_tipo, p.pago_desc, r.pago_estado FROM pago p LEFT JOIN realiza r ON p.pago_id = r.pago_id AND r.uni_id = ? WHERE r.pago_estado='No Realizado' OR r.pago_estado='Atrasado';");
        $stmt->bind_param("i", $uni_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $pagos = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $pagos[] = $row;
        }
        $stmt->close();
        return $pagos;
    }

    public function getAllPagosRealizados($uni_id)
    {
        $this->actualizarPagosAtrasados();
        $stmt = $this->conn->prepare("SELECT p.pago_id, p.pago_cuota, p.pago_tipo, p.pago_desc, r.pago_estado, r.pago_fechaRealizacion FROM pago p LEFT JOIN realiza r ON p.pago_id = r.pago_id AND r.uni_id = ? WHERE r.pago_estado='Realizado' OR r.pago_estado='Revision' ORDER BY r.pago_fechaRealizacion DESC LIMIT 5;");
        $stmt->bind_param("i", $uni_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $historial = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $historial[] = $row;
        }
        $stmt->close();
        return $historial;
    }

    // Obtener un usuario por ID
    public function getPagoById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM pago WHERE pago_id = ? ");
        $stmt->bind_param(
            "i",
            $id
        );
        $stmt->execute();
        $result = $stmt->get_result();
        $pago = mysqli_fetch_assoc($result);
        $stmt->close();
        return $pago;
    }

    // Agregar una nuevo pago
    public function addPago($data)
    {
        if (!isset($data['pago_comprobante'])) {
            http_response_code(400);
            echo json_encode(["error" => "Datos incompletos"]);
            exit;
        } else {
            $pago_id = $data['pago_id'];
            $pago_data = $data['pago_comprobante'];
            $uni_id = $data['uni_id'];

            if (preg_match('/^data:(application\/pdf|image\/\w+);base64,/', $pago_data, $type)) {
                $pago_data = substr($pago_data, strpos($pago_data, ',') + 1);
                $pago_data = base64_decode($pago_data);

                $ext = 'pdf';

                $pago_nombre = uniqid() . "." . $ext;
                $pago_path = __DIR__ . "/comprobantes/" . $pago_nombre;

                if (!is_dir(__DIR__ . "/comprobantes/")) {
                    mkdir(__DIR__ . "/comprobantes/", 0777, true);
                }
                if (file_put_contents($pago_path, $pago_data) === false) {
                    http_response_code(500);
                    echo json_encode(["error" => "No se pudo guardar el comprobante"]);
                    exit;
                }
            } else {
                http_response_code(400);
                echo json_encode(["error" => "Formato de archivo inválido (solo PDF o imagen)"]);
                exit;
            }

            $stmt = $this->conn->prepare(
                "INSERT INTO realiza (uni_id, pago_id, pago_comprobante, pago_fechaRealizacion, pago_estado)
            VALUES (?, ?, ?, NOW(), 'Revision')
            ON DUPLICATE KEY UPDATE 
                pago_comprobante = VALUES(pago_comprobante),
                pago_fechaRealizacion = VALUES(pago_fechaRealizacion),
                pago_estado = 'Revision';"
            );

            $stmt->bind_param("iis", $uni_id, $pago_id, $pago_nombre);

            return $stmt->execute();
        }
    }
}