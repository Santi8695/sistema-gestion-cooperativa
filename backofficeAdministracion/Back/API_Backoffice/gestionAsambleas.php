<?php

//Configuracion del reporte de errores
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', 0);

class Asamblea
{
    private $conn;

    // Constructor que recibe la conexión a la base de datos
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    //Funcion para crear asambleas
    public function crearAsamblea($data)
    {
        if (!isset($data['asamblea_fecha']) || 
            !isset($data['asamblea_tema']) || 
            !isset($data['asamblea_descripcion'])) 
        {
            http_response_code(400);
            echo json_encode(["error" => "Datos incompletos"]);
            return false;
        }

        $asambleaFecha = $data['asamblea_fecha'];
        $asambleaTema = $data['asamblea_tema'];
        $asambleaDescripcion = $data['asamblea_descripcion'];
        $usr_id = 1;

        $stmt = $this->conn->prepare(
            "INSERT INTO asamblea (asamblea_fecha, asamblea_descripcion, asamblea_tema, usr_id)
             VALUES (?, ?, ?, ?)"
        );

        if (!$stmt) {
            error_log("Error en prepare: " . $this->conn->error);
            return false;
        }

        $stmt->bind_param("sssi", $asambleaFecha, $asambleaDescripcion, $asambleaTema, $usr_id);

        return $stmt->execute();
    }

    //Obitne las asambleas sin acta (por adjuntar)
    public function getAsambleasSinActa()
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM asamblea WHERE asamblea_acta IS NULL ORDER BY asamblea_fecha ASC"
        );

        $stmt->execute();
        $result = $stmt->get_result();

        $asambleas = [];
        while ($row = $result->fetch_assoc()) {
            $asambleas[] = $row;
        }

        return $asambleas;
    }

    //Trae las asambleas
    public function getAsambleas()
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM asamblea WHERE asamblea_acta IS NOT NULL ORDER BY asamblea_fecha ASC"
        );

        $stmt->execute();
        $result = $stmt->get_result();

        $asambleas = [];
        while ($row = $result->fetch_assoc()) {
            $asambleas[] = $row;
        }

        return $asambleas;
    }

    //Agrega acta en las asambleas sin acta
    public function updateActaArchivo($idAsamblea, $archivoBase64)
    {
        $archivoBase64 = preg_replace('/^data:.*;base64,/', '', $archivoBase64);

        $pdfData = base64_decode($archivoBase64, true);

        if ($pdfData === false) {
            error_log("ERROR: Base64 inválido");
            return false;
        }

        $uploadDir = "../../../frontUsuarios/Back/API_Cooperativa/actas/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = 'acta_' . $idAsamblea . '_' . time() . '.pdf';
        $filePath = $uploadDir . $fileName;

        if (!file_put_contents($filePath, $pdfData)) {
            error_log("ERROR: No se pudo escribir el PDF");
            return false;
        }

        // Actualizar la BD
        $stmt = $this->conn->prepare(
            "UPDATE asamblea SET asamblea_acta = ? WHERE asamblea_id = ?"
        );

        if (!$stmt) {
            error_log("Error prepare(): " . $this->conn->error);
            return false;
        }

        $stmt->bind_param("si", $fileName, $idAsamblea);

        return $stmt->execute();
    }
}