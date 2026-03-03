<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COVISAB Admin | Detalles de Socio</title>
    <link rel="stylesheet" href="../../Assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css">
</head>

<?php
session_start();
//Levanto por URL el id del usuario y la seccion (pago, trabajo o sancion)
$usuarioId = $_GET['usr_id'];
$seccion = $_GET['seccion'];
$unidadId = $_GET['uni_id'];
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
            <a href="./backoffice.html"><img src="../../Assets/img/cooperativas-vector-logo.png"
                    alt="Logo de COVISAB"></a>
            <ul>
                <li> <i class="fa-solid fa-chart-line" style="color: #ffffffff;"></i><a
                        href="./backoffice.html">Dashboard</a></li>
                <li> <i class="fa-solid fa-house" style="color: #ffffff;"></i> <a
                        href="./unidadHabitacionalAdmin.html">Unidad Habitacional</a></li>
                <li><i class="fa-solid fa-hammer" style="color: #ffffff;"></i><a href="./tareasAdmin.html">Tareas</a>
                </li>
                <li><i class="fa-solid fa-dollar-sign" style="color: #ffffff;"></i><a href="./pagosAdmin.html">Pagos</a>
                </li>
                <li><i class="fa-solid fa-file-medical" style="color: #ffffff;"></i><a
                        href="./justificantesAdmin.html">Justificantes</a></li>
                <li><i class="fa-solid fa-handshake" style="color: #ffffff;"></i><a
                        href="./asambleasAdmin.html">Asamblea</a>
                </li>

                <li><i class="fa-solid fa-user" style="color: #ffffff;"></i><a href="./perfilAdmin.html">Perfil</a></li>
                <li><i class="fa-solid fa-question" style="color: #ffffff;"></i><a href="#">Asistencia Tecnica</a></li>
                <li><i class="fa-solid fa-right-from-bracket" style="color: #ffffff;"></i><a id="logout" href="#">Cerrar
                        Sesion</a></li>
            </ul>
        </div>
    </aside>

    <div>
        <header>
            <nav>
                <h1>Panel de Administracion Dashboard</h1>
                <div class="perfil">
                    <p id="nombreCompleto">Bienvenido, Admin</p>
                    <img id="imgAdmin" src="../../Back/API_Backoffice/uploads/default.jpg" alt="Foto de perfil">
                </div>
            </nav>
        </header>

        <div class="gestionTablas">
            <h2>Informacion Personal</h2>
            <div id="tarjetaPerfil"></div>
        </div>

        <div class="gestionTablas">
            <h2 id="tituloSeccion"></h2>
            <form id="formSeccion" class="formulariosAdmin"></form>
        </div>

        <div class="gestionTablas">
            <h2>Ver detalles de <?php echo $seccion ?> realizados</h2>
            <table class="tablaSolicitudes">
                <thead id="especificoHead"></thead>
                <tbody id="especificoBody"></tbody>
            </table>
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
                        <li><a href="./backoffice.html">Dashboard</a></li>
                        <li><a href="./unidadHabitacionalAdmin.html">Unidad Habitacional</a></li>
                        <li><a href="./tareasAdmin.html">Tareas</a></li>
                        <li><a href="./pagosAdmin.html">Pagos</a></li>
                        <li><a href="./justificantesAdmin.html">Justificantes</a></li>
                        <li><a href="./asambleasAdmin.html">Asambleas</a></li>
                        <li><a href="./perfilAdmin.html">Perfil</a></li>
                        <li><a href="#" id="logout">Cerrar Sesion</a></li>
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
                                    height="25px"></span>Sucursal: Calle ficticia S86 M95</li>
                    </ul>
                </div>
            </div>
            <div class="derechosReservados">
                <p>PLP Tech 2025 todos los derechos reservados</p>
            </div>

        </footer>
    </div>

    <script src="../../Assets/js/funcionesGenerales.js"></script>
    <script>
        let usuarioId = <?php echo $usuarioId ?>;
        let unidadId = <?php echo $unidadId ?>;
        let seccion = <?php echo json_encode($seccion) ?>;
        const formularioEspecifico = document.getElementById('formSeccion');
        const tituloEncabezadoEspecifico = document.getElementById('tituloSeccion')
        const tarjetaSocio = document.getElementById('tarjetaPerfil');
        const cabezaEspecifica = document.getElementById('especificoHead')
        const cuerpoEspecifico = document.getElementById('especificoBody')

        const encabezado = document.createElement("tr");
        let imagenSocio = document.createElement('img');
        let contenedorSocio = document.createElement('div');
        let listaSocio = document.createElement('ul');
        let nombreCompletoSocio = document.createElement('li');
        let ciSocio = document.createElement('li');
        let correoSocio = document.createElement('li');
        let telefonoSocio = document.createElement('li');

        tarjetaSocio.appendChild(imagenSocio);
        listaSocio.appendChild(nombreCompletoSocio);
        listaSocio.appendChild(ciSocio);
        listaSocio.appendChild(correoSocio);
        listaSocio.appendChild(telefonoSocio);
        contenedorSocio.appendChild(listaSocio);
        tarjetaSocio.appendChild(contenedorSocio);

        //Conseguir informacion del usuario a renderizar
        fetch(`../../Back/API_Backoffice/api.php/informacionSocio/${usuarioId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Error en la respuesta del servidor');
                }
                return response.json();
            })
            .then(data => {
                console.log("Usuario:", data);
                loadUsuario(data);
            })
            .catch(error => {
                console.error('Error:', error);
            });

        //If sobre que apartado debe renderizar (pagos, trabajos, sanciones)
        //Pide pagos realizados
        if (seccion == "Pagos") {
            fetch(`../../Back/API_Backoffice/api.php/pagosSocio/${unidadId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error en la respuesta del servidor');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log("Pago:", data);
                    cargarFormPago();
                    renderizarPagos(data);
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }
        //Pide tareas realizadas
        else if (seccion == "Trabajos") {
            fetch(`../../Back/API_Backoffice/api.php/tareasSocio/${usuarioId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error en la respuesta del servidor');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log("TareasUsuario:", data);
                    renderizarTareas(data);
                    cargarFormTarea();
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }

        function loadUsuario(data) {
            imagenSocio.src = `http://localhost/programacionFullStack/frontUsuarios/Back/API_Usuarios/uploads/${data[0].imagen}`;
            imagenSocio.alt = "Foto del socio"
            nombreCompletoSocio.textContent = `Nombre Completo: ${data[0].usr_nombre} ${data[0].usr_apellido}`;
            ciSocio.textContent = `Cedula de Identidad: ${data[0].usr_ci}`;
            correoSocio.textContent = `Correo: ${data[0].usr_email}`;
            telefonoSocio.textContent = `Telefono: ${data[0].usr_tel}`;
        }

        function renderizarTareas(data) {
            cuerpoEspecifico.innerHTML = "";
            if (data.length == 0) {
                const msj = document.createElement("h3");
                msj.textContent = "El socio no ha realizado ninguna tarea";
                cuerpoEspecifico.appendChild(msj)
            } else {
                cell = document.createElement("th");
                cell.textContent = "Tarea";
                encabezado.appendChild(cell);
                cabezaEspecifica.appendChild(encabezado)

                cell = document.createElement("th");
                cell.textContent = "Descripcion";
                encabezado.appendChild(cell);
                cabezaEspecifica.appendChild(encabezado)

                cell = document.createElement("th");
                cell.textContent = "Fecha";
                encabezado.appendChild(cell);
                cabezaEspecifica.appendChild(encabezado)

                cell = document.createElement("th");
                cell.textContent = "Horas Trabajadas";
                encabezado.appendChild(cell);
                cabezaEspecifica.appendChild(encabezado)

                data.forEach(tarea => {
                    const row = document.createElement("tr");

                    cell = document.createElement("td");
                    cell.textContent = tarea.tra_tipo ?? "—";
                    row.appendChild(cell);

                    cell = document.createElement("td");
                    cell.textContent = tarea.tarea_desc ?? "—";
                    row.appendChild(cell);

                    cell = document.createElement("td");
                    cell.textContent = formatoFecha(tarea.tarea_fecha) ?? "—";
                    row.appendChild(cell);

                    cell = document.createElement("td");
                    cell.textContent = tarea.tarea_cantidadHorasTrabajadas ?? "—";
                    row.appendChild(cell);

                    cuerpoEspecifico.appendChild(row);
                })
            }
        }

        function renderizarPagos(data) {
            cuerpoEspecifico.innerHTML = "";
            if (data.length == 0) {
                const msj = document.createElement("h3");
                msj.textContent = "El socio no ha realizado ningun pago";
                cuerpoEspecifico.appendChild(msj)
            } else {
                cell = document.createElement("th");
                cell.textContent = "ID Pago";
                encabezado.appendChild(cell);
                cabezaEspecifica.appendChild(encabezado)

                cell = document.createElement("th");
                cell.textContent = "Tipo de Pago";
                encabezado.appendChild(cell);
                cabezaEspecifica.appendChild(encabezado)

                cell = document.createElement("th");
                cell.textContent = "Descripcion";
                encabezado.appendChild(cell);
                cabezaEspecifica.appendChild(encabezado)

                cell = document.createElement("th");
                cell.textContent = "Cuota";
                encabezado.appendChild(cell);
                cabezaEspecifica.appendChild(encabezado)

                cell = document.createElement("th");
                cell.textContent = "Fecha de Realizacion";
                encabezado.appendChild(cell);
                cabezaEspecifica.appendChild(encabezado)

                cell = document.createElement("th");
                cell.textContent = "Comprobante";
                encabezado.appendChild(cell);
                cabezaEspecifica.appendChild(encabezado)

                data.forEach(pago => {
                    const row = document.createElement("tr");

                    cell = document.createElement("td");
                    cell.textContent = pago.pago_id ?? "—";
                    row.appendChild(cell);

                    cell = document.createElement("td");
                    cell.textContent = pago.pago_tipo ?? "—";
                    row.appendChild(cell);

                    cell = document.createElement("td");
                    cell.textContent = pago.pago_desc ?? "—";
                    row.appendChild(cell);

                    cell = document.createElement("td");
                    cell.textContent = pago.pago_cuota ?? "—";
                    row.appendChild(cell);

                    cell = document.createElement("td");
                    cell.textContent = formatoFecha(pago.pago_fechaRealizacion) ?? "—";
                    row.appendChild(cell);

                    cell = document.createElement("td");
                    if (pago.pago_comprobante) {
                        const enlace = document.createElement("a");
                        enlace.href = `http://localhost/programacionFullStack/frontUsuarios/Back/API_Cooperativa/comprobantes/${pago.pago_comprobante}`;
                        enlace.textContent = "Ver comprobante";
                        enlace.target = "_blank";
                        cell.appendChild(enlace);
                    } else {
                        cell.textContent = "—";
                    }
                    row.appendChild(cell);
                    cuerpoEspecifico.appendChild(row);
                })
            }
        }

        function cargarFormPago() {
            tituloEncabezadoEspecifico.innerText = 'Formulario de registro de pagos especificos';

            formularioEspecifico.id = 'formCrearPagos';
            formularioEspecifico.className = 'formulariosAdmin';

            const contenedorColumnasDobles = document.createElement('div');
            contenedorColumnasDobles.className = 'columnasDobles';

            const labelMonto = document.createElement('label');
            labelMonto.htmlFor = 'pago_cuota';
            labelMonto.innerText = 'Monto:';

            const inputCuota = document.createElement('input');
            inputCuota.required = true;
            inputCuota.name = 'pago_cuota';
            inputCuota.id = 'pago_cuota';
            inputCuota.type = 'text';
            inputCuota.title = 'Ingrese el valor de la cuota a ingresar';
            inputCuota.placeholder = '1500';

            const labelTipo = document.createElement('label');
            labelTipo.htmlFor = 'pago_tipo';
            labelTipo.innerText = 'Tipo:';

            const selectTipo = document.createElement('select');
            selectTipo.required = true;
            selectTipo.name = 'pago_tipo';
            selectTipo.id = 'pago_tipo';
            selectTipo.title = 'Ingrese el tipo de pago a ingresar';

            const opcionDefaultTipo = document.createElement('option');
            opcionDefaultTipo.value = "";
            opcionDefaultTipo.selected = true;
            opcionDefaultTipo.disabled = true;
            opcionDefaultTipo.textContent = "Selecciona una opción...";

            const opcionCuota = document.createElement('option');
            opcionCuota.value = "Cuota";
            opcionCuota.textContent = "Cuota";

            const opcionRecargo = document.createElement('option');
            opcionRecargo.value = "Recargo";
            opcionRecargo.textContent = "Recargo";

            selectTipo.appendChild(opcionDefaultTipo);
            selectTipo.appendChild(opcionCuota);
            selectTipo.appendChild(opcionRecargo);

            const labelFI = document.createElement('label');
            labelFI.htmlFor = 'pago_fechaInicial';
            labelFI.innerText = 'Fecha de Inicio:';

            const inputFI = document.createElement('input');
            inputFI.required = true;
            inputFI.name = 'pago_fechaInicial';
            inputFI.id = 'pago_fechaInicial';
            inputFI.type = 'date';
            inputFI.title = 'Ingrese la fecha de inicio del pago';

            const labelFF = document.createElement('label');
            labelFF.htmlFor = 'pago_fechaFinal';
            labelFF.innerText = 'Fecha de Finalizacion:';

            const inputFF = document.createElement('input');
            inputFF.required = true;
            inputFF.name = 'pago_fechaFinal';
            inputFF.id = 'pago_fechaFinal';
            inputFF.type = 'date';
            inputFF.title = 'Ingrese la fecha de finalización del pago';

            const textDescripcion = document.createElement('textarea');
            textDescripcion.name = 'pago_desc';
            textDescripcion.id = 'pago_desc';
            textDescripcion.required = true;
            textDescripcion.placeholder = 'Ingrese una breve descripcion del pago/recargo...';
            textDescripcion.title = 'Ingrese una breve descripcion del pago/recargo...';

            const botonPagos = document.createElement('button');
            botonPagos.type = 'submit';
            botonPagos.innerText = 'Generar Pago';

            formularioEspecifico.appendChild(contenedorColumnasDobles);
            contenedorColumnasDobles.appendChild(labelMonto);
            contenedorColumnasDobles.appendChild(labelTipo);
            contenedorColumnasDobles.appendChild(inputCuota);
            contenedorColumnasDobles.appendChild(selectTipo);
            contenedorColumnasDobles.appendChild(labelFI);
            contenedorColumnasDobles.appendChild(labelFF);
            contenedorColumnasDobles.appendChild(inputFI);
            contenedorColumnasDobles.appendChild(inputFF);

            formularioEspecifico.appendChild(textDescripcion);
            formularioEspecifico.appendChild(botonPagos);

            botonPagos.addEventListener('click', (e) => {
                e.preventDefault();
                const data = {
                    pago_cuota: inputCuota.value,
                    pago_tipo: selectTipo.value,
                    pago_fechaInicial: inputFI.value,
                    pago_fechaFinal: inputFF.value,
                    pago_desc: textDescripcion.value,
                    uni_id: unidadId
                };
                console.log(data);

                fetch('../../Back/API_Backoffice/api.php/pagoEspecifico/crear', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
                    .then(response => response.json())
                    .then(data => {
                        alert('Pago creado correctamente');
                        location.reload();
                    })
                    .catch(error => {
                        alert('Error al crear pago');
                        console.error(error);
                    });
            });
        }

        function cargarFormTarea() {
            tituloEncabezadoEspecifico.innerText = 'Formulario de registro de tareas específicas';

            formularioEspecifico.id = 'formTareas';
            formularioEspecifico.className = 'formulariosAdmin';

            const contenedorColumnasDobles = document.createElement('div');
            contenedorColumnasDobles.className = 'columnasDobles';

            const labelFecha = document.createElement('label');
            labelFecha.htmlFor = 'tarea_fecha';
            labelFecha.innerText = 'Fecha:';

            const inputFecha = document.createElement('input');
            inputFecha.required = true;
            inputFecha.name = 'tarea_fecha';
            inputFecha.id = 'tarea_fecha';
            inputFecha.type = 'date';
            inputFecha.title = 'Ingrese la fecha';
            inputFecha.pattern = '\\d{4}-\\d{2}-\\d{2}';

            const labelTipo = document.createElement('label');
            labelTipo.htmlFor = 'tra_tipo';
            labelTipo.innerText = 'Tarea:';

            const selectTipo = document.createElement('select');
            selectTipo.required = true;
            selectTipo.name = 'tra_tipo';
            selectTipo.id = 'tra_tipo';
            selectTipo.title = 'Ingrese la tarea realizada';
            selectTipo.placeholder = 'Seleccione el tipo de tarea que cumplió';

            const opcionDefaultTipo = document.createElement('option');
            opcionDefaultTipo.value = "";
            opcionDefaultTipo.selected = true;
            opcionDefaultTipo.disabled = true;
            opcionDefaultTipo.textContent = "Selecciona una opción...";

            const opcionMantenimiento = document.createElement('option');
            opcionMantenimiento.value = "Mantenimiento";
            opcionMantenimiento.textContent = "Mantenimiento";

            const opcionLimpieza = document.createElement('option');
            opcionLimpieza.value = "Limpieza";
            opcionLimpieza.textContent = "Limpieza";

            const opcionSeguridad = document.createElement('option');
            opcionSeguridad.value = "Seguridad";
            opcionSeguridad.textContent = "Seguridad";

            const opcionOtros = document.createElement('option');
            opcionOtros.value = "Otros";
            opcionOtros.textContent = "Otros";

            selectTipo.appendChild(opcionDefaultTipo);
            selectTipo.appendChild(opcionMantenimiento);
            selectTipo.appendChild(opcionLimpieza);
            selectTipo.appendChild(opcionSeguridad);
            selectTipo.appendChild(opcionOtros);

            const labelHoraInicio = document.createElement('label');
            labelHoraInicio.htmlFor = 'tarea_horaInicio';
            labelHoraInicio.innerText = 'Hora de Inicio:';

            const inputHoraInicio = document.createElement('input');
            inputHoraInicio.required = true;
            inputHoraInicio.name = 'tarea_horaInicio';
            inputHoraInicio.id = 'tarea_horaInicio';
            inputHoraInicio.type = 'time';
            inputHoraInicio.title = 'Ingrese la hora de inicio de la tarea';

            const labelHoraFin = document.createElement('label');
            labelHoraFin.htmlFor = 'tarea_horaFin';
            labelHoraFin.innerText = 'Hora de Fin:';

            const inputHoraFin = document.createElement('input');
            inputHoraFin.required = true;
            inputHoraFin.name = 'tarea_horaFin';
            inputHoraFin.id = 'tarea_horaFin';
            inputHoraFin.type = 'time';
            inputHoraFin.title = 'Ingrese la hora de finalización de la tarea';

            const labelDescripcion = document.createElement('label');
            labelDescripcion.htmlFor = 'tarea_desc';
            labelDescripcion.innerText = 'Descripción de la tarea realizada:';

            const textDescripcion = document.createElement('textarea');
            textDescripcion.name = 'tarea_desc';
            textDescripcion.id = 'tarea_desc';
            textDescripcion.minLength = 2;
            textDescripcion.required = true;
            textDescripcion.placeholder = 'Escriba una descripción de la tarea realizada (mínimo 2 palabras)';
            textDescripcion.title = 'Escriba una descripción de la tarea que realizó';

            const botonTareas = document.createElement('button');
            botonTareas.type = 'submit';
            botonTareas.innerText = 'Registrar Horas';

            formularioEspecifico.appendChild(contenedorColumnasDobles);

            contenedorColumnasDobles.appendChild(labelFecha);
            contenedorColumnasDobles.appendChild(labelTipo);
            contenedorColumnasDobles.appendChild(inputFecha);
            contenedorColumnasDobles.appendChild(selectTipo);

            contenedorColumnasDobles.appendChild(labelHoraInicio);
            contenedorColumnasDobles.appendChild(labelHoraFin);
            contenedorColumnasDobles.appendChild(inputHoraInicio);
            contenedorColumnasDobles.appendChild(inputHoraFin);

            formularioEspecifico.appendChild(labelDescripcion);
            formularioEspecifico.appendChild(textDescripcion);
            formularioEspecifico.appendChild(botonTareas);

            botonTareas.addEventListener('click', (e) => {
                e.preventDefault();

                const data = {
                    tarea_fecha: inputFecha.value,
                    tra_tipo: selectTipo.value,
                    tarea_cantidadHorasTrabajadas: calcularHoras(inputHoraInicio.value, inputHoraFin.value),
                    tarea_desc: textDescripcion.value,
                    usr_id: usuarioId
                };

                console.log("Datos enviados:", data);

                fetch('../../Back/API_Backoffice/api.php/tareaEspecifica/crear', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                })
                    .then(res => res.json())
                    .then(resData => {
                        if (resData.success) {
                            alert('Tarea registrada correctamente');
                            location.reload();
                        } else {
                            alert('Error al registrar tarea');
                            console.error(resData);
                        }
                    })
                    .catch(err => {
                        alert('Error al enviar los datos');
                        console.error(err);
                    });
            });
        }

        function convertirAMinutos(entradaHoras) {
            const [horas, minutos] = entradaHoras.split(":");
            if (horas < 0 || horas > 23 || minutos < 0 || minutos > 59) {
                alert("Horario fuera de rango, ingrese una hora valida");
            } else {
                let hora = parseInt(horas);
                let minuto = parseInt(minutos);
                return (hora * 60) + minuto;
            }
        }

        function calcularHoras(horaEntrada, horaSalida) {
            const entradaMinutos = convertirAMinutos(horaEntrada);
            const salidaMinutos = convertirAMinutos(horaSalida);
            let totalMinutos;

            if (salidaMinutos == entradaMinutos) {
                totalMinutos = 1440;
            } else if (salidaMinutos > entradaMinutos) {
                totalMinutos = salidaMinutos - entradaMinutos;
            } else {
                totalMinutos = (1440 - entradaMinutos + salidaMinutos);
            }
            const totalHoras = totalMinutos / 60;
            return totalHoras;
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>

</html>