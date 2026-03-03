<?php
require_once '../../Back/langs/langConfig.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo traducir('tituloPaginaLogin'); ?></title>
    <link rel="stylesheet" href="../../Assets/css/styles.css">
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
        <img src="../../Assets/img/cooperativas-vector-logo.png" alt="Logo de cooperativa">
        <nav>
            <ul>
                <li><a href="../index.php#header"> <?php echo traducir('navbar_link1'); ?> </a></li>
                <li><a href="../index.php#beneficios"> <?php echo traducir('navbar_link2'); ?> </a></li>
                <li><a href="../index.php#informacionYRegistro"> <?php echo traducir('navbar_link3'); ?> </a></li>
                <li><a href="../index.php#informacionYRegistro"> <?php echo traducir('navbar_link4'); ?> </a></li>
                <li><a href="./login.php"> <?php echo traducir('navbar_link5'); ?> </a></li>
                <li><a href="../index.php#footer"> <?php echo traducir('navbar_link6'); ?> </a></li>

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

    <main>
        <form id="formLogin" action="http://localhost/API_restful_js/API/api.php/login" method="POST">
            <label for="usr_email_login"><?php echo traducir('formEmailReg'); ?></label>
            <input required name="usr_email_login" id="usr_email_login" type="email" placeholder="ejemplo@gmail.com"
                title="Ingrese su correo electronico">

            <label for="usr_pass_login"><?php echo traducir('formPassReg'); ?>:</label>
            <div class="passMostrar">
                <input required name="usr_pass_login" id="usr_pass_login" type="password" placeholder="********"
                    pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                    title="Debe contener al menos 8 caracteres, una letra mayúscula, una minúscula y un número">
                <button type="button" id="mostrarPassLogin">
                    <span><img id="iconoOjoPass" src="../../Assets/img/ojoCerrado.svg" alt="Ojo cerrado" width="20px"
                            height="20px"></span>
                </button>
            </div>

            <button type="submit"><?php echo traducir('btnLogin'); ?></button>
        </form>
    </main>



    <!-- Footer -->
    <footer id="footer">

        <div class="seccionesFooter">
            <div class="informacionYRedes">
                <img src="../../Assets/img/cooperativas-vector-logo.png" alt="logoCooperativa" height="60px"
                    width="60px">
                <p><?php echo traducir('footerTexto1'); ?><span
                        class="espacio"><?php echo traducir('footerTexto2'); ?></span><?php echo traducir('footerTexto3'); ?>
                </p>
                <ul>
                    <li><a href="https://facebook.com" target="_blank"><img src="../../Assets/img/logoFacebook.svg"
                                alt="Facebook" width="30px" height="30px"></a></li>
                    <li><a href="https://instagram.com" target="_blank"><img src="../../Assets/img/logoInstagram.svg"
                                alt="Instagram" width="30px" height="30px"></a></li>
                    <li><a href="https://x.com" target="_blank"><img src="../../Assets/img/logoX.svg" alt="X"
                                width="30px" height="30px"></a></li>
                </ul>

            </div>
            <div class="enlacesRapidos">
                <h2><?php echo traducir('footerTittle1'); ?></h2>
                <ul>
                    <li><a href="../index.php#header"> <?php echo traducir('navbar_link1'); ?> </a></li>
                    <li><a href="../index.php#beneficios"> <?php echo traducir('navbar_link2'); ?> </a></li>
                    <li><a href="../index.php#informacionYRegistro"> <?php echo traducir('navbar_link3'); ?> </a></li>
                    <li><a href="../index.php#informacionYRegistro"> <?php echo traducir('navbar_link4'); ?> </a></li>
                    <li><a href="./login.php"> <?php echo traducir('navbar_link5'); ?> </a></li>
                    <li><a href="../index.php#footer"> <?php echo traducir('navbar_link6'); ?> </a></li>
                </ul>
            </div>

            <div class="contactoFooter">
                <h2><?php echo traducir('footerTittle2'); ?></h2>
                <ul>
                    <li><span><img src="../../Assets/img/correo.svg" alt="Correo" width="40px" height="40px"></span>
                        E-Mail:
                        correo@correo.com</li>
                    <li><span><img src="../../Assets/img/telefono.svg" alt="Telefono" width="40px" height="40px"></span>
                        <?php echo traducir('contacto1'); ?>:
                        +598 99 123 456</li>
                    <li><span><img src="../../Assets/img/casa.svg" alt="Local" width="40px" height="40px"></span>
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
    <script src="../../Assets/js/login.js"></script>
    <script>
        document.getElementById('cambioIdioma').addEventListener('change', function () {
            let selectedLang = this.value;
            window.location.href = "?lang=" + selectedLang;
        });
    </script>
</body>

</html>