<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COVISAB | Adjuntar Pagos</title>
    <link rel="stylesheet" href="../../Assets/css/cooperativa.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css">
</head>

<?php
//El pago lo consigue por la url
$pagoId = $_GET['pago_id'];
?>

<body>
    <div class="loader">
        <div class="home">
            <div class="spinner"></div>
            <div class="home-body">
                <div class="door"></div>
                <div class="window"></div>
            </div>
        </div>
    </div>

    <aside>
        <div class="contenidoAside">
            <a href="./cooperativa.php"><img src="../../Assets/img/cooperativas-vector-logo.png"
                    alt="Logo de COVISAB"></a>
            <ul>
                <li> <i class="fa-solid fa-chart-line" style="color: #ffffffff;"></i><a
                        href="./cooperativa.php">Dashboard</a></li>
                <li> <i class="fa-solid fa-house" style="color: #ffffff;"></i> <a
                        href="./unidadHabitacional.php">Unidad Habitacional</a></li>
                <li><i class="fa-solid fa-hammer" style="color: #ffffff;"></i><a href="./tareas.php">Tareas</a></li>
                <li><i class="fa-solid fa-dollar-sign" style="color: #ffffff;"></i><a href="./pagos.php">Pagos</a></li>
                <li><i class="fa-solid fa-file-medical" style="color: #ffffff;"></i><a
                        href="./justificantes.php">Justificantes</a></li>
                <li><i class="fa-solid fa-handshake" style="color: #ffffff;"></i><a href="./asamblea.php">Asamblea</a>
                </li>

                <li><i class="fa-solid fa-user" style="color: #ffffff;"></i><a href="./perfil.php">Perfil</a></li>
                <li><i class="fa-solid fa-question" style="color: #ffffff;"></i><a href="#">Asistencia Tecnica</a></li>
                <li><i class="fa-solid fa-right-from-bracket" style="color: #ffffff;"></i><a id="logout" href="#">Cerrar
                        Sesion</a></li>
            </ul>
        </div>
    </aside>

    <div>
        <header>
            <nav>
                <h1>Panel de Gestion</h1>
                <div class="perfil">
                    <p id="nombreCompleto"></p>
                    <img id="imagenSocio" foto.src="../../Back/API_Usuarios/uploads/default.jpg" alt="Foto de perfil">
                </div>
            </nav>
        </header>

        <div class="gestionPerfil">
            <h2>Informacion del Pago</h2>
            <div id="detallePago"></div>

            <form id="formPagos">
                <label for="pago_comprobante">Comprobante de Pago:</label>
                <input type="file" id="pago_comprobante" name="pago_comprobante" accept=".pdf" required>

                <input type="hidden" id="pago_id" value="<?php echo $pagoId ?>">

                <button type="submit">Registrar Pago</button>
            </form>
        </div>

        <!-- Footer -->
        <footer id="footer">

            <div class="seccionesFooter">
                <div class="informacionYRedes">
                    <img src="../../Assets/img/cooperativas-vector-logo.png" alt="logoCooperativa" height="60px"
                        width="60px">
                    <p>Más que una cooperativa, una comunidad<span class="espacio">comprometida con el
                            desarrollo de
                            nuestros</span>socios y el bienestar colectivo.</p>
                    <ul>
                        <li><a href="https://facebook.com" target="_blank"><img src="../../Assets/img/logoFacebook.svg"
                                    alt="Facebook" width="30px" height="30px"></a></li>
                        <li><a href="https://instagram.com" target="_blank"><img
                                    src="../../Assets/img/logoInstagram.svg" alt="Instagram" width="30px"
                                    height="30px"></a></li>
                        <li><a href="https://x.com" target="_blank"><img src="../../Assets/img/logoX.svg" alt="X"
                                    width="30px" height="30px"></a></li>
                    </ul>

                </div>
                <div class="enlacesRapidos">
                    <h2>Enlaces</h2>
                    <ul>
                        <li><a href="./cooperativa.php">Dashboard</a></li>
                        <li><a href="#">Unidad Habitacional</a></li>
                        <li><a href="./tareas.php">Tareas</a></li>
                        <li><a href="./pagos.php">Pagos</a></li>
                        <li><a href="#">Justificantes</a></li>
                        <li><a href="./perfil.php">Perfil</a></li>
                        <li><a href="#">Asistencia Tecnica</a></li>
                        <li><a href="./logout.php">Cerrar Sesion</a></li>
                    </ul>
                </div>

                <div class="contactoFooter">
                    <h2>Contacto</h2>
                    <ul>
                        <li><span><img src="../../Assets/img/correo.svg" alt="Correo" width="25px"
                                    height="25px"></span>E-Mail:correo@correo.com</li>
                        <li><span><img src="../../Assets/img/telefono.svg" alt="Telefono" width="25px"
                                    height="25px"></span>Telefono: +598 99 123 456</li>
                        <li><span><img src="../../Assets/img/casa.svg" alt="Local" width="25px"
                                    height="25px"></span>Sucursal:
                            Calle ficticia S86 M95</li>
                    </ul>
                </div>
            </div>
            <div class="derechosReservados">
                <p>PLP Tech 2025 todos los derechos reservados</p>
            </div>

        </footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../../Assets/js/cooperativa.js"></script>
    <script src="../../Assets/js/realizarPago.js"></script>
</body>

</html>