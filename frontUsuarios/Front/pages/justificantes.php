<?php
require_once '../../Back/langs/langConfig.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo traducir('tituloPaginaPagos'); ?></title>
    <link rel="stylesheet" href="../../Assets/css/cooperativa.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css">
</head>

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
                <li> <i class="fa-solid fa-chart-line" style="color: #ffffff;"></i><a
                        href="./cooperativa.php"><?php echo traducir('coopAside1'); ?></a></li>
                <li> <i class="fa-solid fa-house" style="color: #ffffff;"></i> <a
                        href="./unidadHabitacional.php"><?php echo traducir('coopAside2'); ?></a></li>
                <li><i class="fa-solid fa-hammer" style="color: #ffffff;"></i><a
                        href="./tareas.php"><?php echo traducir('coopAside3'); ?></a></li>
                <li><i class="fa-solid fa-dollar-sign" style="color: #ffffff;"></i><a
                        href="./pagos.php"><?php echo traducir('coopAside4'); ?></a></li>
                <li><i class="fa-solid fa-file-medical" style="color: #e67e22;"></i><a class="activo"
                        href="./justificantes.php"><?php echo traducir('coopAside5'); ?></a></li>
                <li><i class="fa-solid fa-handshake" style="color: #ffffff;"></i><a
                        href="./asamblea.php"><?php echo traducir('coopAside6'); ?></a>
                </li>

                <li><i class="fa-solid fa-user" style="color: #ffffff;"></i><a
                        href="./perfil.php"><?php echo traducir('coopAside7'); ?></a></li>
                <li class="idiomaSelector">
                    <i class="fa-solid fa-language" style="color: #ffffff;"></i>
                    <select id="cambioIdioma">
                        <option value="es" <?php echo ($_SESSION['lang'] == 'es') ? 'selected' : ''; ?>>Español
                        </option>
                        <option value="en" <?php echo ($_SESSION['lang'] == 'en') ? 'selected' : ''; ?>>English
                        </option>
                    </select>
                </li>
                <li><i class="fa-solid fa-right-from-bracket" style="color: #ffffff;"></i><a id="logout"
                        href="#"><?php echo traducir('coopAside8'); ?></a></li>
            </ul>
        </div>
    </aside>

    <div>
        <header>
            <nav>
                <h1><?php echo traducir('coopBienvenidaJus'); ?></h1>
                <div class="perfil">
                    <p id="nombreCompleto"></p>
                    <img id="imagenSocio" foto.src="../../Back/API_Usuarios/uploads/default.jpg" alt="Foto de perfil">
                </div>
            </nav>
        </header>

        <tbody>
            <div class="gestionPerfil">
                <h2><?php echo traducir('jusS1Tit'); ?></h2>

                <form id="formJustificantes">
                    <div class="columnasDobles">
                        <label for="tarea_fecha"><?php echo traducir('jusS1FI'); ?>:</label>
                        <label for="jus_validoHasta"><?php echo traducir('jusS1FF'); ?>:</label>

                        <input required name="tarea_fecha" id="tarea_fecha" type="date" pattern="\d{4}-\d{2}-\d{2}"
                            title="Ingrese la fecha en la que inicio la justificacion de incumplimiento">

                        <input required name="jus_validoHasta" id="jus_validoHasta" type="date"
                            pattern="\d{4}-\d{2}-\d{2}"
                            title="Ingrese la fecha en la que finalizo la justificacion de incumplimiento">
                    </div>

                    <label for="tarea_desc"><?php echo traducir('jusS1Desc'); ?>:</label>
                    <textarea name="tarea_desc" id="tarea_desc" minlength="2"
                        placeholder="Escriba una descripcion del motivo por el cual se solicito la exoneracion de horas (minimo 2 palabras)"
                        title="Escriba una descripcion del motivo por el cual se solicito la exoneracion de horas"></textarea>

                    <label for="jus_certificado"><?php echo traducir('jusS1Jus'); ?>:</label>
                    <input type="file" id="jus_certificado" name="jus_certificado" accept=".pdf" required>

                    <button type="submit"><?php echo traducir('jusS1btn'); ?></button>
                </form>
            </div>

            <div class="gestionTablas">
                <h2><?php echo traducir('jusS2TabTit'); ?></h2>

                <table class="tablaInformacion">
                    <thead>
                        <tr>
                            <th><?php echo traducir('jusS2TabDesc'); ?></th>
                            <th><?php echo traducir('jusS2TabFI'); ?></th>
                            <th><?php echo traducir('jusS2TabFF'); ?></th>
                            <th><?php echo traducir('jusS2TabHorComp'); ?></th>
                            <th><?php echo traducir('jusS2TabEst'); ?></th>
                        </tr>
                    </thead>

                    <tbody id="justificantesBody"></tbody>
                </table>
            </div>

            <!-- Footer -->
            <footer id="footer">

                <div class="seccionesFooter">
                    <div class="informacionYRedes">
                        <img src="../../Assets/img/cooperativas-vector-logo.png" alt="logoCooperativa" height="60px"
                            width="60px">
                        <p><?php echo traducir('footerCoopDesc1'); ?><span class="espacio">
                                <?php echo traducir('footerCoopDesc2'); ?></span>
                            <?php echo traducir('footerCoopDesc3'); ?></p>
                        <ul>
                            <li><a href="https://facebook.com" target="_blank"><img
                                        src="../../Assets/img/logoFacebook.svg" alt="Facebook" width="30px"
                                        height="30px"></a></li>
                            <li><a href="https://instagram.com" target="_blank"><img
                                        src="../../Assets/img/logoInstagram.svg" alt="Instagram" width="30px"
                                        height="30px"></a></li>
                            <li><a href="https://x.com" target="_blank"><img src="../../Assets/img/logoX.svg" alt="X"
                                        width="30px" height="30px"></a></li>
                        </ul>

                    </div>
                    <div class="enlacesRapidos">
                        <h2><?php echo traducir('footerCoopSec1'); ?></h2>
                        <ul>
                            <li><a class="activo" href="./cooperativa.php"><?php echo traducir('coopAside1'); ?></a>
                            </li>
                            <li><a href="./unidadHabitacional.php"><?php echo traducir('coopAside2'); ?></a></li>
                            <li><a href="./tareas.php"><?php echo traducir('coopAside3'); ?></a></li>
                            <li><a href="./pagos.php"><?php echo traducir('coopAside4'); ?></a></li>
                            <li><a href="./justificantes.php"><?php echo traducir('coopAside5'); ?></a></li>
                            <li><a href="./asamblea.php"><?php echo traducir('coopAside6'); ?></a></li>
                            <li><a href="./perfil.php"><?php echo traducir('coopAside7'); ?></a></li>
                            <li><a id="logout" href="#"><?php echo traducir('coopAside8'); ?></a></li>
                        </ul>
                    </div>

                    <div class="contactoFooter">
                        <h2><?php echo traducir('footerCoopSec2'); ?></h2>
                        <ul>
                            <li><span><img src="../../Assets/img/correo.svg" alt="Correo" width="25px"
                                        height="25px"></span>E-Mail:correo@correo.com</li>
                            <li><span><img src="../../Assets/img/telefono.svg" alt="Telefono" width="25px"
                                        height="25px"></span><?php echo traducir('contacto1'); ?>: +598 99 123 456</li>
                            <li><span><img src="../../Assets/img/casa.svg" alt="Local" width="25px"
                                        height="25px"></span><?php echo traducir('contacto2'); ?>:
                                Calle ficticia S86 M95</li>
                        </ul>
                    </div>
                </div>
                <div class="derechosReservados">
                    <p><?php echo traducir('footerTexto4'); ?></p>
                </div>

            </footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../../Assets/js/cooperativa.js"></script>
    <script src="../../Assets/js/justificante.js"></script>
    <script>
        document.getElementById('cambioIdioma').addEventListener('change', function () {
            let selectedLang = this.value;
            window.location.href = "?lang=" + selectedLang;
        });
    </script>
</body>

</html>