validarSesionAdmin();//Validar Cookie

//Dependiendo de que boton se toca (pago, trabajo o sancion) carga una seccion distinta lo cual renderiza una pagina distinta
function revisarDetalleInformacion(usuarioId, seccion, unidadId) {
    window.location.href = `detalleSocio.php?usr_id=${usuarioId}&seccion=${seccion}&uni_id=${unidadId}`;
}

//Arreglo donde se cargan las unidades disponibles para luego trabajarlas mejor
let unidadesDisponibles = [];

//Metodo (GET) levanta las unidades disponibles, si sale bien, hace otro GET para levantar  los usuarios disponibles
fetch(`${baseBc}api.php/unidadesDisponibles`)
    .then(response => {
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return response.json();
    })
    .then(data => {
        console.log("Unidades:", data);
        unidadesDisponibles = data;

        return fetch(`${baseBc}api.php/peticionesPendientes`);
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Error al obtener usuarios');
        }
        return response.json();
    })
    .then(dataUsuarios => {
        loadSolicitudesPendientes(dataUsuarios, unidadesDisponibles);
    })
    .catch(error => {
        console.error('Error:', error);
    });

function loadSolicitudesPendientes(data, unidades) {
    const tbody = document.getElementById("solicitudesBody");
    tbody.innerHTML = "";
    if (data.length == 0) {
        const msj = document.createElement("h3");
        msj.textContent = "Actualmente no hay solicitudes de nuevos socios";
        tbody.appendChild(msj)
    } else {
        data.forEach(usuario => {
            const row = document.createElement("tr");

            cell = document.createElement("td");
            cell.textContent = formatoFecha(usuario.usr_fechaSolicitud) ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            if (usuario.imagen) {
                foto = document.createElement("img");
                foto.src = `../../../frontUsuarios/Back/API_Usuarios/uploads/${usuario.imagen}`;
                foto.classList.add('imagenTabla');
                cell.appendChild(foto);
            } else {
                cell.textContent = "—";
            }
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = usuario.usr_ci ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = usuario.usr_nombre + " " + usuario.usr_apellido ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = usuario.usr_tel ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            if (usuario.usr_comprobanteHabitacion) {
                const enlace = document.createElement("a");
                enlace.href = `../../../frontUsuarios/Back/API_Usuarios/comprobantes/${usuario.usr_comprobanteHabitacion}`;
                enlace.textContent = "Ver comprobante";
                enlace.target = "_blank";
                cell.appendChild(enlace);
            } else {
                cell.textContent = "—";
            }
            row.appendChild(cell);

            cell = document.createElement("td");
            const combo = document.createElement("select");
            combo.required = true;
            combo.name = `uni_id_${usuario.usr_id}`;
            combo.id = `uni_id_${usuario.usr_id}`;
            combo.tittle = 'Ingrese la unidad habitacional que le corresponde al usuario';

            opcionInicial = document.createElement("option");
            opcionInicial.value = "";
            opcionInicial.textContent = "Selecciona una opción...";
            opcionInicial.disabled = true;
            opcionInicial.selected = true;
            combo.appendChild(opcionInicial);

            unidades.forEach(unidad => {
                const opcion = document.createElement("option");
                opcion.value = unidad.uni_id;
                opcion.textContent = `${unidad.uni_tipo}, ${unidad.uni_bloque}${unidad.uni_numero}`;
                combo.appendChild(opcion);
            });

            cell.appendChild(combo);
            row.appendChild(cell);

            cell = document.createElement("td");
            const div = document.createElement("div");
            div.classList.add('botonesAcciones');

            const botonAceptar = document.createElement("button");
            botonAceptar.classList.add('btnAceptar');
            const imgAceptar = document.createElement("img");
            imgAceptar.src = "../../Assets/img/tick.svg";
            imgAceptar.alt = "Aceptar";
            imgAceptar.width = "20";
            imgAceptar.height = "20";
            botonAceptar.appendChild(imgAceptar);

            botonAceptar.addEventListener("click", () => {
                if (combo.value === "") {
                    alertaCustomizable("Debe seleccionar una unidad habitacional antes de aceptar.", 'error');
                    return;
                }

                const data = {
                    usr_id: usuario.usr_id,
                    estado: 'Aceptado',
                    uni_id: combo.value
                };

                fetch(`${baseBc}api.php/peticiones/${usuario.usr_id} `, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            alertaCustomizable('usuario validado correctamente', 'success');
                            location.reload();
                        } else {
                            alertaCustomizable('No se pudo validar el usuario', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error al validar el usuario:', error);
                        alertaCustomizable('Error al validar el usuario', 'error');
                    });
            });

            const botonRechazar = document.createElement("button");
            botonRechazar.classList.add('btnRechazar');
            const imgRechazar = document.createElement("img");
            imgRechazar.src = "../../Assets/img/cruz.svg";
            imgRechazar.alt = "Rechazar";
            imgRechazar.width = "20";
            imgRechazar.height = "20";
            botonRechazar.appendChild(imgRechazar);

            botonRechazar.addEventListener("click", () => {
                const data = {
                    usr_id: usuario.usr_id,
                    estado: 'Rechazado',
                    uni_id: null
                };

                fetch(`${baseBc}api.php/peticiones/${usuario.usr_id} `, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            alertaCustomizable('usuario rechazado correctamente', 'success');
                            location.reload();
                        } else {
                            alertaCustomizable('No se pudo rechazar el usuario', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error al rechazar el usuario:', error);
                        alertaCustomizable('Error al rechazar el usuario', 'error');
                    });
            });

            div.appendChild(botonAceptar);
            div.appendChild(botonRechazar);
            cell.appendChild(div);
            row.appendChild(cell);

            tbody.appendChild(row);
        });
    }

    //Metodo (GET) levanta todos los socios
    fetch(`${baseBc}api.php/socios`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Error en la respuesta del servidor');
            }
            return response.json();
        })
        .then(data => {
            console.log("Usuarios:", data);
            loadSocios(data);
        })
        .catch(error => {
            console.error('Error:', error);
        });

    function loadSocios(data) {
        const tbody = document.getElementById("sociosBody");
        tbody.innerHTML = "";

        if (data.length == 0) {
            const msj = document.createElement("h3");
            msj.textContent = "Actualmente no hay socios en la cooperativa";
            tbody.appendChild(msj)
        } else {
            data.forEach(usuario => {
                const row = document.createElement("tr");

                cell = document.createElement("td");
                cell.textContent = formatoFecha(usuario.usr_fechaRegistro) ?? "—";
                row.appendChild(cell);

                cell = document.createElement("td");
                if (usuario.imagen) {
                    foto = document.createElement("img");
                    foto.src = `../../../frontUsuarios/Back/API_Usuarios/uploads/${usuario.imagen}`;
                    foto.classList.add('imagenTabla');
                    cell.appendChild(foto);
                } else {
                    cell.textContent = "—";
                }
                row.appendChild(cell);

                cell = document.createElement("td");
                cell.textContent = usuario.usr_ci ?? "—";
                row.appendChild(cell);

                cell = document.createElement("td");
                cell.textContent = usuario.usr_nombre + " " + usuario.usr_apellido ?? "—";
                row.appendChild(cell);

                cell = document.createElement("td");
                cell.textContent = usuario.usr_email ?? "—";
                row.appendChild(cell);

                cell = document.createElement("td");
                cell.textContent = usuario.usr_tel ?? "—";
                row.appendChild(cell);

                cell = document.createElement("td");
                const div = document.createElement("div");
                div.classList.add('botonesAcciones');

                const botonDolar = document.createElement("button");
                botonDolar.classList.add('btnAceptar');
                const imgDolar = document.createElement("img");
                imgDolar.src = "../../Assets/img/dolar.svg";
                imgDolar.alt = "Pagos";
                imgDolar.width = "20";
                imgDolar.height = "20";
                botonDolar.appendChild(imgDolar);

                botonDolar.addEventListener("click", () => {
                    revisarDetalleInformacion(usuario.usr_id, "Pagos", usuario.uni_id);
                });

                const botonTrabajo = document.createElement("button");
                botonTrabajo.classList.add('btnTrabajo');
                const imgTrabajo = document.createElement("img");
                imgTrabajo.src = "../../Assets/img/trabajo.svg";
                imgTrabajo.alt = "Horas de Trabajo";
                imgTrabajo.width = "20";
                imgTrabajo.height = "20";
                botonTrabajo.appendChild(imgTrabajo);

                botonTrabajo.addEventListener("click", () => {
                    revisarDetalleInformacion(usuario.usr_id, "Trabajos", usuario.uni_id);
                });

                const botonSancionar = document.createElement("button");
                botonSancionar.classList.add('btnRechazar');
                const imgSancion = document.createElement("img");
                imgSancion.src = "../../Assets/img/alerta.svg";
                imgSancion.alt = "Sancionar";
                imgSancion.width = "20";
                imgSancion.height = "20";
                botonSancionar.appendChild(imgSancion);

                botonSancionar.addEventListener("click", () => {
                    revisarDetalleInformacion(usuario.usr_id, "Sanciones", usuario.uni_id);
                });

                div.appendChild(botonDolar);
                div.appendChild(botonTrabajo);
                div.appendChild(botonSancionar);
                cell.appendChild(div);
                row.appendChild(cell);

                tbody.appendChild(row);
            });
        }
    }
}
fetch(`${baseBc}api.php/conteoIncumplimientoJornada`)
    .then(response => {
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return response.json();
    })
    .then(data => {
        console.log("Incumplimiento:", data);
        if (data.success) {
            console.log(data.mensaje);
        } else {
            console.error("Error:", data.error || "Ocurrió un problema");
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });