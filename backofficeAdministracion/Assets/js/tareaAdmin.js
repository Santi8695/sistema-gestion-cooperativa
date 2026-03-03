validarSesionAdmin();//Validar Cookie

//Metodo (GET) levanta todas las tareas (que estan en estado de revision)
fetch(`${baseBc}api.php/tareas`)
    .then(response => {
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return response.json();
    })
    .then(data => {
        console.log("Tareas:", data);
        loadTareas(data);
    })
    .catch(error => {
        console.error('Error:', error);
    });

function loadTareas(data) {
    const tbody = document.getElementById("tareasBody");
    tbody.innerHTML = "";

    console.log(data.length)

    if (data.length == 0) {
        const msj = document.createElement("h3");
        msj.textContent = "Actualmente no hay tareas para revisar";
        tbody.appendChild(msj)
    } else {
        data.forEach(tarea => {
            const row = document.createElement("tr");

            cell = document.createElement("td");
            cell.textContent = tarea.tarea_id ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = tarea.usr_nombre + " " + tarea.usr_apellido ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = tarea.tarea_desc ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = tarea.tarea_cantidadHorasTrabajadas ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = formatoFecha(tarea.tarea_fecha) ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = tarea.tarea_estado ?? "—";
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
                const data = {
                    tarea_id: tarea.tarea_id,
                    estado: 'Aceptado'
                };

                fetch(`${baseBc}api.php/tareas/${tarea.tarea_id}`, {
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
                            alert('Tarea validada correctamente');
                            location.reload();
                        } else {
                            alert('No se pudo validar la tarea');
                        }
                    })
                    .catch(error => {
                        console.error('Error al validar la tarea:', error);
                        alert('Error al validar la tarea');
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
                    tarea_id: tarea.tarea_id,
                    estado: 'Rechazado'
                };

                fetch(`${baseBc}api.php/tareas/${tarea.tarea_id}`, {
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
                            alert('Tarae rechazada correctamente');
                            location.reload();
                        } else {
                            alert('No se pudo rechazar la tarea');
                        }
                    })
                    .catch(error => {
                        console.error('Error al rechazar la tarea:', error);
                        alert('Error al rechazar la tarea');
                    });
            });


            div.appendChild(botonAceptar);
            div.appendChild(botonRechazar);
            cell.appendChild(div);
            row.appendChild(cell);

            tbody.appendChild(row);
        });
    }
}

function cargarEstadisticas(data) {
    let totHorCump = data.totHorCump;
    let totHorCumpAnt = data.totHorCumpAnt;
    let totHorIncump = data.totHorIncump;
    let totHorIncumpAnt = data.totHorIncumpAnt;
    let totHorTrab = data.totHorTrab;
    let totHorTrabAnt = data.totHorTrabAnt;



    const horSemTrab = document.getElementById('horasSemanalesTrabajadas');
    horSemTrab.textContent = `${totHorTrab} horas trabajadas en la ultima semana`;

    const crecimientoMensual = document.getElementById('campoCrecimientoMensual');
    crecimientoMensual.textContent = '';

    let crecMes = calcularPorcentajeCrecimiento(totHorTrab, totHorTrabAnt);
    if (totHorTrab > totHorTrabAnt) {
        crecimientoMensual.textContent = `Las horas de trabajo en la cooperativa crecieron un ${crecMes}% en la ultima semana (Semana anterior: ${totHorTrabAnt}h)`;
    } else if (totHorTrab < totHorTrabAnt) {
        crecimientoMensual.textContent = `Las horas de trabajo en la cooperativa decrecieron un ${crecMes}% en la ultima semana (Semana anterior: ${totHorTrabAnt}h)`;
    } else {
        crecimientoMensual.textContent = `Las horas de trabajo en la cooperativa se mantuvieron iguales durante la ultima semana (Semana anterior: ${totHorTrabAnt}h)`;
    }

    const cumpSocHorTrab = document.getElementById('cumplimientoSociosHorasTrabajo');
    cumpSocHorTrab.textContent = `${totHorCump} socios cumplieron con sus horas de trabajo`;

    const crecimientoCumpSocHorTrab = document.getElementById('campoCrecimientoSemanalCumplmiento');
    crecimientoCumpSocHorTrab.textContent = '';

    let crecTrabSoc = calcularPorcentajeCrecimiento(totHorCump, totHorCumpAnt);
    if (totHorCump > totHorCumpAnt) {
        crecimientoCumpSocHorTrab.textContent = `El cumplimiento de los socios crecio un ${crecTrabSoc}% en la ultima semana (Semana anterior: ${totHorCumpAnt})`;
    } else if (totHorCump < totHorCumpAnt) {
        crecimientoCumpSocHorTrab.textContent = `El cumplimiento de los socios decrecio un ${crecTrabSoc}% en la ultima semana (Semana anterior: ${totHorCumpAnt})`;
    } else {
        crecimientoCumpSocHorTrab.textContent = `El cumplimiento de los socios se mantuvo igual durante la ultima semana (Semana anterior: ${totHorCumpAnt})`;
    }


    const incumpSocHorTrab = document.getElementById('incumplimientoSociosHorasTrabajo')
    incumpSocHorTrab.textContent = `${totHorIncump} socios no cumplieron con sus horas de trabajo`;

    const campoPagoAtrasadoMensual = document.getElementById('campoCrecimientoSemanalIncumplmiento')
    let totHorInc = calcularPorcentajeCrecimiento(totHorIncump, totHorIncumpAnt);
    if (totHorIncump > totHorIncumpAnt) {
        campoPagoAtrasadoMensual.textContent = `El incumplimiento de los socios crecio un ${totHorInc}% en la ultima semana (Semana anterior: ${totHorIncumpAnt})`;
    } else if (totHorIncump < totHorIncumpAnt) {
        campoPagoAtrasadoMensual.textContent = `El incumplimiento de los socios decrecio un ${totHorInc}% en la ultima semana (Semana anterior: ${totHorIncumpAnt})`;
    } else {
        campoPagoAtrasadoMensual.textContent = `El incumplimiento de los socios se mantuvo igual durante la ultima semana (Semana anterior: ${totHorIncumpAnt})`;
    }

}

fetch(`${baseBc}api.php/estadisticasTrabajo`)
    .then(response => {
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return response.json();
    })
    .then(data => {
        console.log(data);
        cargarEstadisticas(data);
    })
    .catch(error => {
        console.error('Error:', error);
    });