<?php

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

    // Métodos para manejar unidades

    //Conseguir informacion de la unidad
    public function getInfoUni($uni_id)
    {
        $stmt = $this->conn->prepare("SELECT COUNT(a.usr_id) AS integrantes, uni_tipo, uni_estado, uni_bloque, uni_numero, uni_aceptaIntegrantes, uni_capacidad FROM unidadHabitacional uh INNER JOIN asigna a ON uh.uni_id = a.uni_id WHERE uh.uni_id = ?;");
        $stmt->bind_param("i", $uni_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        if ($row) {
            $integrantes = (int) $row['integrantes'];
            $capacidad = (int) $row['uni_capacidad'];

            if ($integrantes >= $capacidad && $row['uni_estado'] !== 'Ocupada') {

                $update = $this->conn->prepare("UPDATE unidadHabitacional SET uni_estado = 'Ocupada', uni_aceptaIntegrantes = 0 WHERE uni_id = ?");
                $update->bind_param("i", $uni_id);
                $update->execute();
                $update->close();

                $row['uni_estado'] = 'Ocupada';
                $row['uni_aceptaIntegrantes'] = 0;
            }
        }
        return $row;
    }


    public function alternarAceptacionMiembros($idUnidad, $estado, $unidadAcepta)
    {
        $stmt = $this->conn->prepare("UPDATE unidadHabitacional SET uni_estado= ?, uni_aceptaIntegrantes=? WHERE uni_id = ?;");
        $stmt->bind_param("sii", $estado, $unidadAcepta, $idUnidad);
        $stmt->execute();
        $result = $stmt->execute();
        if ($result) {
            return true;
        } else {
            return false;
        }
    }

    // Obtener los integrantes de una unidad habitacional respectiva
    public function getIntegrantesUnidadById($uni_id)
    {
        $stmt = $this->conn->prepare("SELECT imagen, usr_ci, usr_nombre, usr_apellido, usr_email, usr_tel FROM usuario u INNER JOIN asigna a ON u.usr_id=a.usr_id INNER JOIN unidadhabitacional uh ON a.uni_id=uh.uni_id WHERE uh.uni_id=?;");
        $stmt->bind_param("i", $uni_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $habitantes = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $habitantes[] = $row;
        }
        $stmt->close();
        return $habitantes;
    }
}