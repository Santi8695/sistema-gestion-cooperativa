<?php

// Importa las dependencias necesarias
require_once 'config.php';
require_once 'gestionAdmin.php';
require_once 'gestionPagos.php';
require_once 'gestionTareas.php';
require_once 'gestionJustificantes.php';
require_once 'gestionUsuarios.php';
require_once 'gestionAsambleas.php';
require_once 'gestionUnidades.php';

// Crea la instance de la clase a utilizar
$adminObj = new Admin($conn);
$pagoObj = new Pago($conn);
$tareaObj = new Tarea($conn);
$justificanteObj = new Justificante($conn);
$peticionUsuarioObj = new UsuariosAdmin($conn);
$asambleaObj = new Asamblea($conn);
$unidadObj = new Unidad($conn);

// Obtiene el método de la solicitud HTTP
$method = $_SERVER['REQUEST_METHOD'];
// Obtiene el endpoint de la solicitud
$endpoint = $_SERVER['PATH_INFO'];
// Establece el tipo de contenido de la respuesta (json)
header('Content-Type: application/json');

// Procesa la solicitud según el método HTTP
switch ($method) {
    case 'POST':
        if ($endpoint === '/usuariosAdm') {
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $adminObj->addUsuario($data);
            if ($result === true) {
                http_response_code(201);
                echo json_encode(['success' => true]);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Error al registrar usuario administrador']);
            }
        } elseif ($endpoint === '/loginAdm') {
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $adminObj->loginUsuario($data);
            echo $result;
        } elseif ($endpoint === '/logout') {
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $adminObj->logoutUsuario($data);
            echo $result;
        } elseif ($endpoint === '/pagos/crear') {
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $pagoObj->crearPago($data);
            echo json_encode(['success' => $result]);
        } elseif ($endpoint === '/pagoEspecifico/crear') {
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $pagoObj->crearPagoUnidadEspecifica($data);
            echo json_encode(['success' => $result]);
        } elseif ($endpoint === '/tareaEspecifica/crear') {
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $tareaObj->agregarTareaCustomizada($data);
            echo json_encode(['success' => $result]);
        } elseif ($endpoint === '/unidades/crear') {
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $unidadObj->crearUnidad($data);
            echo json_encode(['success' => $result]);
        } elseif ($endpoint === '/asambleas/crear') {
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $asambleaObj->crearAsamblea($data);
            echo json_encode(['success' => $result]);
        }
        break;

    case 'GET':
        //Levanta las peticiones por aceptar o rechazar
        if ($endpoint === '/peticionesPendientes') {
            $usuarios = $peticionUsuarioObj->getPeticionesUsuarios();
            echo json_encode($usuarios);
        }//Levanta las peticiones por aceptar o rechazar
        elseif ($endpoint === '/socios') {
            $usuarios = $peticionUsuarioObj->getSocios();
            echo json_encode($usuarios);
        }
        //Levanta todas las tareas de un determinado socio
        elseif (preg_match('/^\/informacionSocio\/(\d+)$/', $endpoint, $matches)) {
            $usrId = $matches[1];
            $usuario = $peticionUsuarioObj->getSocioById($usrId);
            echo json_encode($usuario);
        }
        //Levanta todas las unidades disponibles
        elseif ($endpoint === '/unidadesDisponibles') {
            $unidades = $unidadObj->getUnidadesDisponibles();
            echo json_encode($unidades);
        }
        //Levanta todos los pagos que estan en estado de revision
        elseif ($endpoint === '/pagos') {
            $pagos = $pagoObj->getRevisionPagos();
            echo json_encode($pagos);
        }//Si no se cumplieron las respectivas horas de trabajo semanales se inserta recargo

        //Levantar pago por id
        elseif (preg_match('/^\/pagosSocio\/(\d+)$/', $endpoint, $matches)) {
            $uniadId = $matches[1];
            $pagos = $pagoObj->getPagoByUsuarioId($uniadId);
            echo json_encode($pagos);
        }
        //Informar sobre recaudaciones mensuales
        elseif ($endpoint === '/estadisticasTesoreria') {
            $pagos = $pagoObj->getEstadisticasPagos();
            echo json_encode($pagos);
        }
        //Levanta todas las tareas en revision
        elseif ($endpoint === '/tareas') {
            $tareas = $tareaObj->getRevisionTareas();
            echo json_encode($tareas);
        }
        //Levanta todas las tareas de un determinado socio
        elseif (preg_match('/^\/tareasSocio\/(\d+)$/', $endpoint, $matches)) {
            $usrId = $matches[1];
            $tareas = $tareaObj->getTareaByUsuarioId($usrId);
            echo json_encode($tareas);
        }
        //Informar sobre las horas de trabajo
        elseif ($endpoint === '/estadisticasTrabajo') {
            $tareas = $tareaObj->getEstadisticasTareas();
            echo json_encode($tareas);
        }
        //Levanta todos los justificantes en revision
        elseif ($endpoint === '/justificantes') {
            $justificantes = $justificanteObj->getRevisionJustificantes();
            echo json_encode($justificantes);
        }
        //Levanta todas las asambleas pendientes de la carga de un acta
        elseif ($endpoint === '/asambleasPendientes') {
            $asambleas = $asambleaObj->getAsambleasSinActa();
            echo json_encode($asambleas);
        }
        //Levanta todas las asambleas
        elseif ($endpoint === '/asambleas') {
            $asambleas = $asambleaObj->getAsambleas();
            echo json_encode($asambleas);
        }
        //Admin por id        
        elseif (preg_match('/^\/administrativos\/(\d+)$/', $endpoint, $matches)) {
            // Obtiene un usuario por ID
            $usuarioId = $matches[1];
            $usuario = $adminObj->getUsuarioById($usuarioId);
            echo json_encode($usuario);
        } elseif ($endpoint === '/conteoIncumplimientoJornada') {
            header('Content-Type: application/json; charset=utf-8');
            $conteoInc = $pagoObj->insertarCompensacionJornada();
            echo json_encode($conteoInc);
            exit;
        }
        break;

    case 'PUT':
        //Actualizar estado de la validacion del pago
        if (preg_match('/^\/pagos\/(\d+)$/', $endpoint, $matches)) {
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);

            if ($data === null || !isset($data['uni_id']) || !isset($data['estado'])) {
                echo json_encode(['success' => false, 'error' => 'Datos inválidos']);
                exit;
            }
            $pagoId = $matches[1];
            $uniId = $data['uni_id'];
            $estado = $data['estado'];
            $result = $pagoObj->updateEstadoPago($pagoId, $uniId, $estado);
            echo json_encode(['success' => $result]);
        }
        //Actualizar estado de la validacion de la tarea
        elseif (preg_match('/^\/tareas\/(\d+)$/', $endpoint, $matches)) {
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);

            if ($data === null || !isset($data['tarea_id']) || !isset($data['estado'])) {
                echo json_encode(['success' => false, 'error' => 'Datos inválidos']);
                exit;
            }

            $tareaId = $data['tarea_id'];
            $estado = $data['estado'];
            $result = $tareaObj->updateEstadoTarea($tareaId, $estado);
            echo json_encode(['success' => $result]);
        }
        //Actualizar estado de la validacion del justificante
        elseif (preg_match('/^\/justificantes\/(\d+)$/', $endpoint, $matches)) {
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);

            if ($data === null || !isset($data['tarea_id']) || !isset($data['estado'])) {
                echo json_encode(['success' => false, 'error' => 'Datos inválidos']);
                exit;
            }
            $tareaId = $data['tarea_id'];
            $estado = $data['estado'];
            $result = $justificanteObj->updateEstadoJustificante($tareaId, $estado);
            echo json_encode(['success' => $result]);
        }
        //Actualizar estado de la peticion de usuario
        elseif (preg_match('/^\/peticiones\/(\d+)$/', $endpoint, $matches)) {
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);

            if ($data === null || !isset($data['usr_id']) || !isset($data['estado'])) {
                echo json_encode(['success' => false, 'error' => 'Datos inválidos']);
                exit;
            }

            $usuarioId = $data['usr_id'];
            $estado = $data['estado'];
            if (isset($data['uni_id'])) {
                $unidadId = $data['uni_id'];
            } else {
                $unidadId = null;
            }

            if ($estado == "Aceptado") {
                $result = $peticionUsuarioObj->aceptarUsuario($usuarioId, $estado, $unidadId);
                echo json_encode(['success' => $result]);
            } else {
                $result = $peticionUsuarioObj->rechazarUsuario($usuarioId, $estado);
                echo json_encode(['success' => $result]);
            }
        }
        //Cargar una acta de reunion al espcaio respectivo
        elseif (preg_match('/^\/actaCarga\/(\d+)$/', $endpoint, $matches)) {
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);

            if ($data === null || !isset($data['actaArchivo'])) {
                echo json_encode(['success' => false, 'error' => 'Datos inválidos']);
                exit;
            }
            $actaId = $matches[1];
            $archivoActa = $data['actaArchivo'];
            $result = $asambleaObj->updateActaArchivo($actaId, $archivoActa);
            echo json_encode(['success' => $result]);
        }
        //Actualizar info admin
        elseif ($endpoint === '/actualizarPerfilAdm') {
            $info = json_decode(file_get_contents('php://input'), true);

            if ($info === null) {
                echo json_encode(['success' => false, 'error' => 'Datos JSON inválidos']);
                exit;
            }
            $result = $adminObj->updateUsuario($info);
            echo json_encode(['success' => $result]);
        }
        break;
}

?>