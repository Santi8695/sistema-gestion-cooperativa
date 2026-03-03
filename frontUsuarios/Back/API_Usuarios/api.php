<?php
/* API RESTful para gestionar usuarios
 * Permite operaciones CRUD (Crear, Leer, Actualizar, Eliminar)
 * Requiere conexión a una base de datos MySQL
 */

// Importa las dependencias necesarias
require_once 'config.php';
require_once 'usuario.php';

// Crea la instance de la clase Usuario
$usuarioObj = new Usuario($conn);
// Obtiene el método de la solicitud HTTP
$method = $_SERVER['REQUEST_METHOD'];
// Obtiene el endpoint de la solicitud
$endpoint = $_SERVER['PATH_INFO'];
// Establece el tipo de contenido de la respuesta (json)
header('Content-Type: application/json');

// Procesa la solicitud según el método HTTP
switch ($method) {
	case 'GET':
		if ($endpoint === '/usuarios') {
			// Obtiene todos los usuarios
			$usuarios = $usuarioObj->getAllUsuarios();
			echo json_encode($usuarios);
		} elseif (preg_match('/^\/usuarios\/(\d+)$/', $endpoint, $matches)) {
			// Obtiene un usuario por ID
			$usuarioId = $matches[1];
			$usuario = $usuarioObj->getUsuarioById($usuarioId);
			echo json_encode($usuario);
		} elseif ($endpoint === '/estadisticasUsuarios') {
			$usr_id = $_GET['usr_id'] ?? null;
			$uni_id = $_GET['uni_id'] ?? null;
			$statsUsuarios = $usuarioObj->estadisticasUsuario($usr_id, $uni_id);
			echo json_encode($statsUsuarios);
		}
		break;
	case 'POST':
		if ($endpoint === '/usuarios') {
			// Añade un nuevo usuario
			$data = json_decode(file_get_contents('php://input'), true);
			$result = $usuarioObj->addUsuario($data);
			if ($result === true) {
				http_response_code(201);
				echo json_encode(['success' => $result]);
			} else {
				http_response_code(400);
				echo json_encode(['error' => 'Datos incompletos o error al registrar usuario']);
			}
		} elseif ($endpoint === '/login') {
			$data = json_decode(file_get_contents('php://input'), true);
			$result = $usuarioObj->loginUsuario($data);
			echo $result;
		} elseif ($endpoint === '/logout') {
			// Cierra sesión del usuario
			$data = json_decode(file_get_contents('php://input'), true);
			$result = $usuarioObj->logoutUsuario($data);
			echo $result;
		}
		break;
	case 'PUT':
		if ($endpoint === '/actualizarPerfil') {
			$info = json_decode(file_get_contents('php://input'), true);

			if ($info === null) {
				echo json_encode(['success' => false, 'error' => 'Datos JSON inválidos']);
				exit;
			}

			$result = $usuarioObj->updateUsuario($info);
			echo json_encode(['success' => $result]);
		}
		break;
	case 'DELETE':
		break;
	default:
		// Maneja métodos no permitidos
		header('Allow: GET, POST, PUT, DELETE');
		http_response_code(405);
		echo json_encode(['error' => 'Método no permitido']);
		break;
}
?>