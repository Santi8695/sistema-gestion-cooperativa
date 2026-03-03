<?php

// Importa las dependencias necesarias
require_once 'config.php';
require_once '../API_Test/test.php';
require_once 'tarea.php';
require_once 'pago.php';
require_once 'unidad.php';
require_once 'asamblea.php';
require_once 'justificante.php';


// Crea la instance de la clase a utilizar
$testObj = new Test($conn);
$tareaObj = new Tarea($conn);
$pagoObj = new Pago($conn);
$unidadObj = new Unidad($conn);
$justificanteObj = new Justificante($conn);
$asambleaObj = new Asamblea($conn);

// Obtiene el método de la solicitud HTTP
$method = $_SERVER['REQUEST_METHOD'];
// Obtiene el endpoint de la solicitud
$endpoint = $_SERVER['PATH_INFO'];
// Establece el tipo de contenido de la respuesta (json)
header('Content-Type: application/json');

// Procesa la solicitud según el método HTTP
switch ($method) {
    case 'GET':
        //Levanta todas las tareas
        if ($endpoint === '/tareas') {
            $usr_id = $_GET['usr_id'] ?? null;
            $tareas = $tareaObj->getTareasByUsrId($usr_id);
            echo json_encode($tareas);
        }
        //Levanta las horas semanales trabajadas
        elseif ($endpoint === '/horasTrabajadas') {
            $usr_id = $_GET['usr_id'] ?? null;
            $tareas = $tareaObj->getHorasSemanalesByUsrId($usr_id);
            echo json_encode($tareas);
        }
        //Levanta las justificaciones
        elseif ($endpoint === '/justificantes') {
            $usr_id = $_GET['usr_id'] ?? null;
            $justificantes = $justificanteObj->getJustificaciones($usr_id);
            echo json_encode($justificantes);
        }
        //Levanta los pagos atrasados/no realizados
        elseif ($endpoint === '/pagos/atrasados') {
            $uni_id = $_GET['uni_id'] ?? null;
            $pagos = $pagoObj->getAllPagosPendientes($uni_id);
            echo json_encode($pagos);
        }
        //Levanta los pagos realizados
        elseif ($endpoint === '/pagos/realizados') {
            $uni_id = $_GET['uni_id'] ?? null;
            $historial = $pagoObj->getAllPagosRealizados($uni_id);
            echo json_encode($historial);
        }
        //Levanta un pago por id 
        elseif (preg_match('/^\/pagos\/(\d+)$/', $endpoint, $matches)) {
            $pagoId = $matches[1];
            $pago = $pagoObj->getPagoById($pagoId);
            echo json_encode($pago);
        }
        //Levanta los integrantes de una uh por la id de la unidad
        elseif ($endpoint === '/integrantesUnidad') {
            $uni_id = $_GET['uni_id'] ?? null;
            $integrantesUnidad = $unidadObj->getIntegrantesUnidadById($uni_id);
            echo json_encode($integrantesUnidad);
        }
        //Informacion sobre la unidad
        elseif ($endpoint === '/informacionUnidad') {
            $uni_id = $_GET['uni_id'] ?? null;
            $informacionUnidad = $unidadObj->getInfoUni($uni_id);
            echo json_encode($informacionUnidad);
        }
        //Levanta todas las asambleas
        elseif ($endpoint === '/asambleas') {
            $asambleas = $asambleaObj->getAsambleas();
            echo json_encode($asambleas);
        }
        break;

    case 'POST':
        //Validar token
        if ($endpoint === '/validarKey') {
            if (!isset($_COOKIE['token'])) {
                http_response_code(401);
                echo json_encode(['error' => 'No se encontró token']);
                exit;
            }

            $token = $_COOKIE['token'];

            $result = $testObj->testKey($token);

            if ($result) {
                http_response_code(200);
                echo json_encode(['success' => true]);
            } else {
                http_response_code(401);
                echo json_encode(['error' => 'Token inválido o expirado']);
            }
        }

        //Subir Tareas Endpoint
        elseif ($endpoint === '/tareas') {
            // Añade una nueva tarea
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $tareaObj->addTarea($data);
            if ($result === true) {
                http_response_code(response_code: 201);
                echo json_encode(['success' => $result]);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Datos incompletos o error al registrar tarea']);
            }
        }
        //Subir justificantes
        else if ($endpoint === '/justificante') {
            // Añade justificante
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $justificanteObj->addJustificante($data);
            if ($result === true) {
                http_response_code(201);
                echo json_encode(['success' => $result]);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Datos incompletos o error al registrar justificante']);
            }
        }
        //Subir Comprobantes Endpoint
        else if ($endpoint === '/pagos') {
            // Añade una nueva tarea
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $pagoObj->addPago($data);
            if ($result === true) {
                http_response_code(201);
                echo json_encode(['success' => $result]);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Datos incompletos o error al registrar pago']);
            }
        }

        break;

    case 'PUT':
        //Abrir o Cerrar la aceptacion de nuevos miembros en la unidad
        if ($endpoint === '/aleternarAceptacion') {
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);

            if ($data === null || !isset($data['uni_id']) || !isset($data['uni_estado']) || !isset($data['uni_aceptaIntegrantes'])) {
                echo json_encode(['success' => false, 'error' => 'Datos inválidos']);
                exit;
            }

            $unidadId = $data['uni_id'];
            $estado = $data['uni_estado'];
            $nuevosMiembros = $data['uni_aceptaIntegrantes'];

            $result = $unidadObj->alternarAceptacionMiembros($unidadId, $estado, $nuevosMiembros);
            echo json_encode(['success' => $result]);
        }
        break;

    default:
        // Maneja métodos no permitidos
        header('Allow: GET, POST, PUT, DELETE');
        http_response_code(405);
        echo json_encode(['error' => 'Método no permitido']);
        break;
}
?>