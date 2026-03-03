<?php

// Configuracion del reporte de errores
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

    //Métodos para manejar asambleas

    // Obtener todas las asambleas
    public function getAsambleas()
    {
        $stmt = $this->conn->prepare("SELECT * FROM asamblea WHERE asamblea_acta IS NOT NULL ORDER BY asamblea_fecha ASC;");
        $stmt->execute();
        $result = $stmt->get_result();
        $asambleas = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $asambleas[] = $row;
        }
        $stmt->close();
        return $asambleas;
    }
}