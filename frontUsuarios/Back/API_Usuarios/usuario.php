<?php
/* Clase usuario para gestionar con API RESTful
 * Permite operaciones CRUD (Crear, Leer, Actualizar, Eliminar)
 * Requiere conexión a una base de datos MySQL
 */

// Configuracion del reporte de errores
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', 0);

class Usuario
{
	private $conn;

	// Constructor que recibe la conexión a la base de datos
	public function __construct($conn)
	{
		$this->conn = $conn;
	}

	// Métodos para manejar usuarios
	// Obtener todos los usuarios
	public function getAllUsuarios()
	{
		$query = "SELECT * FROM usuario";
		$result = mysqli_query($this->conn, $query);
		$usuarios = [];
		while ($row = mysqli_fetch_assoc($result)) {
			$usuarios[] = $row;
		}
		return $usuarios;
	}
	// Obtener un usuario por ID
	public function getUsuarioById($id)
	{
		$stmt = $this->conn->prepare("SELECT * FROM usuario WHERE usr_id = ?");
		$stmt->bind_param("i", $id);
		$stmt->execute();

		$result = $stmt->get_result();
		return $result->fetch_assoc();
	}
	// Agregar un nuevo usuario
	public function addUsuario($data)
	{
		if (!isset($data['usr_nombre']) || !isset($data['imagen']) || !isset($data['usr_email']) || !isset($data['usr_pass'])) {
			http_response_code(400);
			echo json_encode(["error" => "Datos incompletos"]);
		} else {
			$usr_nombre = $data['usr_nombre'];
			$usr_apellido = $data['usr_apellido'];
			$usr_ci = $data['usr_ci'];
			$usr_nac = $data['usr_nac'];
			$usr_email = $data['usr_email'];
			$usr_pass = password_hash($data['usr_pass'], PASSWORD_DEFAULT);
			$usr_tel = $data['usr_tel'];
			$usr_estado = 'pendiente';

			// Procesar imagen base64
			$img_data = $data['imagen'];
			if (preg_match('/^data:image\/(\w+);base64,/', $img_data, $type)) {
				$img_data = substr($img_data, strpos($img_data, ',') + 1);
				$img_data = base64_decode($img_data);
				$ext = strtolower($type[1]);
				$img_name = uniqid() . "." . $ext;
				$img_path = __DIR__ . "/uploads/" . $img_name;
				if (!is_dir(__DIR__ . "/uploads/")) {
					mkdir(__DIR__ . "/uploads/", 0777, true);
				}
				if (file_put_contents($img_path, $img_data) === false) {
					http_response_code(500);
					echo json_encode(["error" => "No se pudo guardar la imagen"]);
					exit;
				}
			} else {
				http_response_code(400);
				echo json_encode(["error" => "Formato de imagen inválido"]);
				exit;
			}

			$comprobante_data = $data['comprobanteUH'];
			if (preg_match('/^data:(application\/pdf|image\/\w+);base64,/', $comprobante_data, $type)) {
				$comprobante_data = substr($comprobante_data, strpos($comprobante_data, ',') + 1);
				$comprobante_data = base64_decode($comprobante_data);

				$ext = 'pdf';

				$comprobante_nombre = uniqid() . "." . $ext;
				$comprobante_path = __DIR__ . "/comprobantes/" . $comprobante_nombre;

				if (!is_dir(__DIR__ . "/comprobantes/")) {
					mkdir(__DIR__ . "/comprobantes/", 0777, true);
				}
				if (file_put_contents($comprobante_path, $comprobante_data) === false) {
					http_response_code(500);
					echo json_encode(["error" => "No se pudo guardar el comprobante"]);
					exit;
				}
			} else {
				http_response_code(400);
				echo json_encode(["error" => "Formato de archivo inválido (solo PDF)"]);
				exit;
			}

			$stmt = $this->conn->prepare("
    INSERT INTO usuario (usr_ci, usr_nombre, usr_apellido, usr_nac, usr_email, usr_pass, usr_estado, usr_tel, usr_rol, usr_fechaSolicitud, imagen, usr_comprobanteHabitacion)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Socio', NOW(), ?, ?)");

			$stmt->bind_param(
				"ssssssssss",
				$usr_ci,
				$usr_nombre,
				$usr_apellido,
				$usr_nac,
				$usr_email,
				$usr_pass,
				$usr_estado,
				$usr_tel,
				$img_name,
				$comprobante_nombre
			);

			$result = $stmt->execute();
			return $result;
		}
	}

	// Iniciar sesión de usuario
	public function loginUsuario($data)
	{
		if (!isset($data['usr_email']) || !isset($data['usr_pass'])) {
			http_response_code(400);
			return json_encode(["error" => "Datos incompletos"]);
		} else {
			$usr_email = $data['usr_email'];
			$usr_pass = $data['usr_pass'];

			// Buscar el usuario por email
			$stmt = $this->conn->prepare("SELECT *, a.uni_id FROM usuario u INNER JOIN asigna a ON u.usr_id = a.usr_id WHERE usr_email = ? AND usr_rol = 'Socio'");

			$stmt->bind_param("s", $usr_email);
			$stmt->execute();
			$result = $stmt->get_result();


			if (mysqli_num_rows($result) > 0) {
				$usuario = mysqli_fetch_assoc($result);

				// Verificar la contraseña
				if (password_verify($usr_pass, $usuario['usr_pass'])) {

					// Generar token nueva
					$usr_key = md5($usuario['usr_email'] . time());

					// Verificar si ya existe un token previo
					$query = "SELECT * FROM access_token WHERE id_usuario = " . $usuario['usr_id'];
					$result = mysqli_query($this->conn, $query);

					if (mysqli_num_rows($result) > 0) {
						// Actualizar token existente
						$query = "UPDATE access_token 
                              SET token = '$usr_key', 
                                  fecha_creado = NOW(), 
                                  fecha_vencimiento = DATE_ADD(NOW(), INTERVAL 12 HOUR) 
                              WHERE id_usuario = " . $usuario['usr_id'];
					} else {
						// Insertar nueva token
						$query = "INSERT INTO access_token(id_usuario, token) 
                              VALUES(" . $usuario['usr_id'] . ", '$usr_key')";
					}

					$result = mysqli_query($this->conn, $query);

					if ($result) {
						http_response_code(200);
						return json_encode([
							"usuario" => [
								$usuario['usr_id'],
								$usuario['usr_ci'],
								$usuario['usr_nombre'],
								$usuario['usr_apellido'],
								$usuario['usr_email'],
								$usuario['imagen'],
								$usuario['uni_id'],
								$usuario['usr_rol'],
								$usr_key
							]
						]);
					} else {
						http_response_code(500);
						return json_encode(["error" => "Error al generar el token"]);
					}
				} else {
					http_response_code(400);
					return json_encode(["error" => "Contraseña incorrecta"]);
				}
			} else {
				http_response_code(400);
				return json_encode(["error" => "Usuario no encontrado"]);
			}
		}
	}

	//Logout
	public function logoutUsuario($data)
	{
		if (!isset($data['usr_key'])) {
			http_response_code(400);
			return json_encode(["error" => "Datos incompletos"]);
		} else {
			$key = $data['usr_key'];
			//eliminar el token de la base de datos
			$query = "DELETE FROM access_token WHERE token = '$key'";
			$result = mysqli_query($this->conn, $query);
			if ($result) {
				http_response_code(200);
				return json_encode(["success" => true]);
			} else {
				http_response_code(500);
				return json_encode(["error" => "Error al cerrar sesión"]);
			}
		}
	}

	// Actualizar un usuario por ID
	public function updateUsuario($data)
	{
		$stmt = $this->conn->prepare("
        UPDATE usuario 
        SET usr_nombre = ?, usr_apellido = ?, usr_nac = ?, usr_email = ?, usr_tel = ? 
        WHERE usr_id = ?
    ");

		$stmt->bind_param(
			"sssssi",
			$data['usr_nombre'],
			$data['usr_apellido'],
			$data['usr_nac'],
			$data['usr_email'],
			$data['usr_tel'],
			$data['usr_id']
		);

		return $stmt->execute();
	}

	public function estadisticasUsuario($usr_id, $uni_id)
	{
		$query = "SELECT 
    (SELECT u.uni_bloque FROM unidadhabitacional u where u.uni_id='$uni_id') AS bloqueUni,
    (SELECT u.uni_numero FROM unidadhabitacional u where u.uni_id='$uni_id') AS bloqueNum,
	(SELECT SUM(t.tarea_cantidadHorasTrabajadas) FROM tarea t WHERE usr_id = '$usr_id' AND tarea_estado='Aceptado' AND YEARWEEK(tarea_fecha, 1) = YEARWEEK(CURDATE(), 1)) AS horasTrabajadas,
	(SELECT COUNT(*) FROM realiza r WHERE r.pago_estado = 'Atrasado' OR r.pago_estado = 'No Realizado' AND r.uni_id='$uni_id') AS pagosPendientes,
	(SELECT a.asamblea_fecha FROM asamblea a ORDER BY a.asamblea_fecha DESC LIMIT 1) AS asambleaMasNueva;";
		$result = mysqli_query($this->conn, $query);
		$row = mysqli_fetch_assoc($result);
		return $row;
	}
}