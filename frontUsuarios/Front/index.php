<?php
session_start();

// Definir los idiomas permitidos
$idiomas_permitidos = array('es', 'en');

// Determinar el idioma seleccionado o por defecto
// Si se ha seleccionado un idioma a través de la URL, lo guardamos en la sesión
if (isset($_GET['lang']) && in_array($_GET['lang'], $idiomas_permitidos)) {
    $_SESSION['lang'] = $_GET['lang']; // Guardamos el idioma seleccionado en la sesión
} elseif (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'es'; // Idioma por defecto
}

// Cargar el archivo de idioma correspondiente
$lang_file = $_SESSION['lang'] . '.php';
if (file_exists("../Back/langs/" . $lang_file)) {
    include("../Back/langs/" . $lang_file); // Incluimos el archivo de idioma
} else {
    echo "Error: Archivo de idioma no encontrado.";
    exit;
}

// Función para obtener la cadena traducida
function traducir($clave)
{
    global $lang; // Aseguramos que la variable $lang esté disponible
    return isset($lang[$clave]) ? $lang[$clave] : $clave; // Retorna la clave si no se encuentra la traducción
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> <?php echo traducir('tituloPagina'); ?> </title>
    <link rel="stylesheet" href="../Assets/css/styles.css">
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

    <!-- Header -->
    <header id="header">
        <img src="../Assets/img/cooperativas-vector-logo.png" alt="Logo de cooperativa">
        <nav>
            <ul>
                <li><a href="#header"> <?php echo traducir('navbar_link1'); ?> </a></li>
                <li><a href="#beneficios"> <?php echo traducir('navbar_link2'); ?> </a></li>
                <li><a href="#informacionYRegistro"> <?php echo traducir('navbar_link3'); ?> </a></li>
                <li><a href="#informacionYRegistro"> <?php echo traducir('navbar_link4'); ?> </a></li>
                <li><a href="./pages/login.php"> <?php echo traducir('navbar_link5'); ?> </a></li>
                <li><a href="#footer"> <?php echo traducir('navbar_link6'); ?> </a></li>

                <li class="idiomaSelector">
                    <select id="cambioIdioma">
                        <option value="es" <?php echo ($_SESSION['lang'] == 'es') ? 'selected' : ''; ?>>Español
                        </option>
                        <option value="en" <?php echo ($_SESSION['lang'] == 'en') ? 'selected' : ''; ?>>English
                        </option>
                    </select>
                </li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <div class="heroSection">
        <img src="../Assets/img/COOPERATIVA.jpg" alt="imagen hero">
        <div class="overlay"></div>
        <h1><span class="espacio"> <?php echo traducir('hero1'); ?> </span> <?php echo traducir('hero2'); ?></h1>
    </div>

    <div class="encabezadoLanding">
        <h2><?php echo traducir('encabezadoBeneficios'); ?></h2>
        <div class="separadorDeContenido"></div>
        <!-- Cooperativa de Viviendas Servicios Altruistas Basicos-->
    </div>

    <!-- Articulos sobre los Beneficios de la Cooperativa -->
    <section id="beneficios">

        <article class="beneficiosCooperativa">
            <span class="icono">
                <img src="../Assets/img/deposito.svg" alt="Asesoramiento con dinero" width="90px" height="90px">
            </span>
            <h2><?php echo traducir('beneficio1Titulo'); ?></h2>
            <p><?php echo traducir('beneficio1Descripcion'); ?></p>
            <div id="infoContenedorFinanciamiento"></div>

            <button id="btnInfoFinanciamiento"><?php echo traducir('btnVerMas'); ?></button>

        </article>

        <article class="beneficiosCooperativa">
            <span class="icono"><img src="../Assets/img/handshake.svg" alt="Apreton de manos" width="100px"
                    height="100px"></span>
            <h2><?php echo traducir('beneficio2Titulo'); ?></h2>
            <p><?php echo traducir('beneficio2Descripcion'); ?></p>
            <div id="infoContenedorAcompaniamiento"></div>

            <button id="btnInfoAcompanimiento"><?php echo traducir('btnVerMas'); ?></button>
        </article>

        <article class="beneficiosCooperativa">
            <span class="icono"><img src="../Assets/img/billetera.svg" alt="Billetera" width="90px"
                    height="90px"></span>
            <h2><?php echo traducir('beneficio3Titulo'); ?></h2>
            <p><?php echo traducir('beneficio3Descripcion'); ?></p>
            <div id="infoContenedorGanancias"></div>

            <button id="btnInfoGanancias"><?php echo traducir('btnVerMas'); ?></button>
        </article>
    </section>

    <div id="informacionYRegistro">
        <div class="informacionContacto">
            <h3><?php echo traducir('infoYReg1'); ?><span class="espacio"><?php echo traducir('infoYReg2'); ?></span>
                <h4><?php echo traducir('infoYReg3'); ?></h4>
            </h3>

            <ul>
                <li><span><img src="../Assets/img/correo.svg" alt="Correo" width="40px" height="40px"></span> E-Mail:
                    correo@correo.com</li>
                <li><span><img src="../Assets/img/telefono.svg" alt="Telefono" width="40px" height="40px"></span>
                    <?php echo traducir('contacto1'); ?>:
                    +598 99 123 456</li>
                <li><span><img src="../Assets/img/casa.svg" alt="Local" width="40px" height="40px"></span>
                    <?php echo traducir('contacto2'); ?>:
                    Calle ficticia S86 M95</li>
            </ul>
        </div>


        <!-- Formulario de Registro -->
        <form id="formLanding" enctype="multipart/form-data"
            action="http://localhost/API_restful_js/API/api.php/usuarios" method="POST">
            <div>
                <h2> <?php echo traducir('formTitulo1'); ?>
                    <span class="espacio"><?php echo traducir('formTitulo2'); ?></span>
                </h2>
            </div>
            <div class="nombreYApellido">
                <label for="usr_nombre" placeholder="Nombre"><?php echo traducir('formNombreReg'); ?>:</label>
                <label for="usr_apellido" placeholder="Apellido"><?php echo traducir('formApellidoReg'); ?>:</label>
                <input required name="usr_nombre" id="usr_nombre" type="text" placeholder="Ryan"
                    pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{2,40}$" title="Ingrese su nombre">
                <input required name="usr_apellido" id="usr_apellido" type="text" placeholder="Breaux"
                    pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{2,40}$" title="Ingrese su apellido">
            </div>

            <label for="usr_ci"><?php echo traducir('formCiReg'); ?>:</label>
            <input required name="usr_ci" id="usr_ci" type="text" placeholder="12345678" pattern="^\d{8}$"
                title="Ingrese su CI sin puntos ni guiones">

            <label for="usr_nac"><?php echo traducir('formNacReg'); ?>:</label>
            <input required name="usr_nac" id="usr_nac" type="date" title="Ingrese su fecha de nacimiento"
                pattern="\d{4}-\d{2}-\d{2}">

            <label for="usr_email"><?php echo traducir('formEmailReg'); ?>:</label>
            <input required name="usr_email" id="usr_email" type="email" placeholder="ejemplo@gmail.com"
                title="Ingrese su correo electronico">

            <label for="usr_pass"><?php echo traducir('formPassReg'); ?>:</label>
            <div class="passMostrar">
                <input required name="usr_pass" id="usr_pass" type="password" placeholder="SlFpLp25"
                    pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                    title="Debe contener al menos 8 caracteres, una letra mayúscula, una minúscula y un número">
                <button type="button" id="mostrarPass">
                    <span><img id="iconoOjoPass" src="../Assets/img/ojoCerrado.svg" alt="Ojo cerrado" width="20px"
                            height="20px"></span>
                </button>
            </div>

            <label for="usr_passVer"><?php echo traducir('formPassVerReg'); ?>:</label>
            <div class="passMostrar">
                <input required name="usr_passVer" id="usr_passVer" type="password" placeholder="SlFpLp25"
                    pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                    title="Debe contener al menos 8 caracteres, una letra mayúscula, una minúscula y un número">
                <button type="button" id="mostrarPassVer">
                    <span><img id="iconoOjoPassVer" src="../Assets/img/ojoCerrado.svg" alt="Ojo cerrado" width="20px"
                            height="20px"></span>
                </button>
            </div>

            <label for="usr_tel"><?php echo traducir('formTelReg'); ?>:</label>
            <input required name="usr_tel" id="usr_tel" type="tel" placeholder="092456789" pattern="^\d{9}$"
                title="Ingrese su numero de telefono, debe cumplir con el formato indicado en la plantilla de ejemplo">

            <label for="imagen"><?php echo traducir('formFotoReg'); ?></label>
            <input type="file" id="imagen" name="imagen" accept="image/*" required>

            <label for="comprobanteUH"><?php echo traducir('formCompReg'); ?></label>
            <input type="file" id="comprobanteUH" name="comprobanteUH" accept=".pdf" required>

            <div class="terminosCondiciones">
                <input required name="chkTerms" id="chkTerms" type="checkbox">
                <h2><?php echo traducir('formChkReg1'); ?> <a href="#"><?php echo traducir('formChkReg2'); ?></a>
                    <?php echo traducir('formChkReg3'); ?></h2>
            </div>

            <button type="submit"><?php echo traducir('formCbtnReg'); ?></button>
        </form>
    </div>

    <div class="encabezadoLanding">
        <h2><?php echo traducir('faqTitulo'); ?></h2>
        <div class="separadorDeContenido"></div>
        <!-- Cooperativa de Viviendas Servicios Altruistas Basicos-->
    </div>

    <div class="preguntas">
        <div class="pregunta">
            <div class="basePregunta">
                <button id="btnPregunta1">+</button>
                <h2><?php echo traducir('faq1'); ?></h2>
            </div>
            <div id="pregunta1Contenedor"></div>
        </div>

        <div class="pregunta">
            <div class="basePregunta">
                <button id="btnPregunta2">+</button>
                <h2>¿Quién puede formar parte de la cooperativa?</h2>
            </div>
            <div id="pregunta2Contenedor"></div>
        </div>

        <div class="pregunta">
            <div class="basePregunta">
                <button id="btnPregunta3">+</button>
                <h2>¿Cuáles son los aportes económicos que debo realizar?</h2>
            </div>
            <div id="pregunta3Contenedor"></div>

        </div>
    </div>

    <!-- Footer -->
    <footer id="footer">

        <div class="seccionesFooter">
            <div class="informacionYRedes">
                <img src="../Assets/img/cooperativas-vector-logo.png" alt="logoCooperativa" height="60px" width="60px">
                <p><?php echo traducir('footerTexto1'); ?><span
                        class="espacio"><?php echo traducir('footerTexto2'); ?></span><?php echo traducir('footerTexto3'); ?>
                </p>
                <ul>
                    <li><a href="https://facebook.com" target="_blank"><img src="../Assets/img/logoFacebook.svg"
                                alt="Facebook" width="30px" height="30px"></a></li>
                    <li><a href="https://instagram.com" target="_blank"><img src="../Assets/img/logoInstagram.svg"
                                alt="Instagram" width="30px" height="30px"></a></li>
                    <li><a href="https://x.com" target="_blank"><img src="../Assets/img/logoX.svg" alt="X" width="30px"
                                height="30px"></a></li>
                </ul>

            </div>
            <div class="enlacesRapidos">
                <h2><?php echo traducir('footerTittle1'); ?></h2>
                <ul>
                    <li><a href="#header"> <?php echo traducir('navbar_link1'); ?> </a></li>
                    <li><a href="#beneficios"> <?php echo traducir('navbar_link2'); ?> </a></li>
                    <li><a href="#informacionYRegistro"> <?php echo traducir('navbar_link3'); ?> </a></li>
                    <li><a href="#informacionYRegistro"> <?php echo traducir('navbar_link4'); ?> </a></li>
                    <li><a href="./pages/login.php"> <?php echo traducir('navbar_link5'); ?> </a></li>
                    <li><a href="#footer"> <?php echo traducir('navbar_link6'); ?> </a></li>
                </ul>
            </div>

            <div class="contactoFooter">
                <h2><?php echo traducir('footerTittle2'); ?></h2>
                <ul>
                    <li><span><img src="../Assets/img/correo.svg" alt="Correo" width="40px" height="40px"></span>
                        E-Mail:
                        correo@correo.com</li>
                    <li><span><img src="../Assets/img/telefono.svg" alt="Telefono" width="40px" height="40px"></span>
                        <?php echo traducir('contacto1'); ?>:
                        +598 99 123 456</li>
                    <li><span><img src="../Assets/img/casa.svg" alt="Local" width="40px" height="40px"></span>
                        <?php echo traducir('contacto2'); ?>:
                        Calle ficticia S86 M95</li>
                </ul>
            </div>
        </div>
        <div class="derechosReservados">
            <p><?php echo traducir('footerTexto4'); ?></p>
        </div>

    </footer>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../Assets/js/main.js"></script>
    <script src="../Assets/js/register.js"></script>

</body>

</html>