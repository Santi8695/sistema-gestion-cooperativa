<?php
session_start();

// Configuracion del reporte de errores
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', 0);

class Unidad
{
    private $conn;

    // Constructor que recibe la conexión a la base de datos
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Métodos para manejar tareas
    public function crearUnidad($data)
    {
        if (!isset($data['uni_bloque'], $data['uni_numero'], $data['uni_capacidad'], $data['uni_tipo'])) {
            http_response_code(400);
            echo json_encode(["error" => "Datos incompletos"]);
            return false;
        }

        $uni_bloque = $data['uni_bloque'];
        $uni_numero = $data['uni_numero'];
        $uni_capacidad = $data['uni_capacidad'];
        $uni_tipo = $data['uni_tipo'];

        $stmtExisteUni = $this->conn->prepare("SELECT COUNT(*) AS existe FROM unidadHabitacional WHERE uni_bloque = ? AND uni_numero = ?");
        $stmtExisteUni->bind_param("si", $uni_bloque, $uni_numero);
        $stmtExisteUni->execute();
        $resultExisteUni = $stmtExisteUni->get_result();
        $rowExisteUni = $resultExisteUni->fetch_assoc();

        if ($rowExisteUni['existe'] > 0) {
            http_response_code(400);
            echo json_encode(["error" => "Ya existe una unidad con ese bloque y número"]);
            return false;
        }

        $stmt = $this->conn->prepare("INSERT INTO unidadHabitacional (uni_estado, uni_tipo, uni_bloque, uni_numero, uni_aceptaIntegrantes, uni_capacidad) VALUES (?, ?, ?, ?, ?, ?)");
        $estado = 'Libre';
        $aceptaIntegrantes = 1;
        $stmt->bind_param("sssiii", $estado, $uni_tipo, $uni_bloque, $uni_numero, $aceptaIntegrantes, $uni_capacidad);

        $result = $stmt->execute();

        if ($result) {
            return true;
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Error al crear la unidad habitacional"]);
            return false;
        }
    }

    //Obtener unidades habitacionales disponibles
    public function getUnidadesDisponibles()
    {
        $stmt = $this->conn->prepare("SELECT uni_id, uni_tipo, uni_bloque, uni_numero FROM unidadHabitacional WHERE uni_estado='Libre' OR uni_aceptaIntegrantes=1;");
        $stmt->execute();
        $result = $stmt->get_result();
        $unidades = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $unidades[] = $row;
        }
        $stmt->close();
        return $unidades;
    }
}