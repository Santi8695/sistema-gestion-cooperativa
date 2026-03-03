validarSesionAdmin();//Validar Cookie

//Metodo (GET) levanta todas las tareas (que estan en estado de revision)
fetch(`${baseBc}api.php/justificantes`)
    .then(response => {
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return response.json();
    })
    .then(data => {
        console.log(data);
        loadTareas(data);
    })
    .catch(error => {
        console.error('Error:', error);
    });

function loadTareas(data) {
    const tbody = document.getElementById("justificantesBody");
    tbody.innerHTML = "";

    console.log(data.length)

    if (data.length == 0) {
        const msj = document.createElement("h3");
        msj.textContent = "Actualmente no hay justificantes para revisar";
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
            cell.textContent = `${formatoFecha(tarea.tarea_fecha)} - ${formatoFecha(tarea.jus_validoHasta)}` ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            if (tarea.jus_certificado) {
                const enlace = document.createElement("a");
                enlace.href = `../../../frontUsuarios/Back/API_Cooperativa/certificados/${tarea.jus_certificado}`;
                enlace.textContent = "Ver comprobante";
                enlace.target = "_blank";
                cell.appendChild(enlace);
            } else {
                cell.textContent = "—";
            }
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

                fetch(`${baseBc}api.php/justificantes/${tarea.tarea_id}`, {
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
                            alertaCustomizable('Tarea validada correctamente', 'success');
                            location.reload();
                        } else {
                            alertaCustomizable('No se pudo validar la tarea', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error al validar la tarea:', error);
                        alertaCustomizable('Error al validar la tarea', 'error');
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

                fetch(`${baseBc}api.php/justificantes/${tarea.tarea_id}`, {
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
                            alertaCustomizable('Tarae rechazada correctamente', 'success');
                            location.reload();
                        } else {
                            alertaCustomizable('No se pudo rechazar la tarea', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error al rechazar la tarea:', error);
                        alertaCustomizable('Error al rechazar la tarea', 'error');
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