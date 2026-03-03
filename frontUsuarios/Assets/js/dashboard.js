validarSesion();//Validar Cookie

// Ejecuta la solicitud GET a la API para obtener los usuarios
fetch(`../../Back/API_Cooperativa/api.php/tareas?usr_id=${idSocioActual}`)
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
    const tbody = document.getElementById("tareasRecientesDash");
    tbody.innerHTML = "";

    if (data.length == 0) {
        const msj = document.createElement("h3");
        msj.textContent = "No has cargado ninguna tarea aun, cuando lo hagas la veras aqui";
        tbody.appendChild(msj)
    } else {
        data.forEach(tarea => {
            const row = document.createElement("tr");

            //columnas de la tabla
            let cell = document.createElement("td");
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

            cell = document.createElement("td");
            cell.textContent = tarea.tarea_estado ?? "—";
            row.appendChild(cell);

            tbody.appendChild(row);
        });
    }
}

//Metodo (GET) pagos realizados
fetch(`../../Back/API_Cooperativa/api.php/pagos/realizados?uni_id=${idUnidadSocioActual}`)
    .then(response => {
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return response.json();
    })
    .then(data => {
        console.log("Historial:", data);
        loadHistorialPagos(data);
    })
    .catch(error => {
        console.error('Error:', error);
    });

function loadHistorialPagos(data) {
    const tbody = document.getElementById("pagosRecientesDash");
    tbody.innerHTML = "";

    if (data.length == 0) {
        const msj = document.createElement("h3");
        msj.textContent = "Aun no has adjuntado ningun pago, cuando lo hagas lo veras aqui";
        tbody.appendChild(msj)
    } else {
        data.forEach(pago => {
            const row = document.createElement("tr");

            let cell = document.createElement("td");
            cell.textContent = pago.pago_id ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = pago.pago_tipo ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = "$" + pago.pago_cuota ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = formatoFecha(pago.pago_fechaRealizacion) ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = pago.pago_estado ?? "—";
            row.appendChild(cell);

            tbody.appendChild(row);
        });
    }
}

//GET estadisticas usuario
fetch(`${baseUs}api.php/estadisticasUsuarios?usr_id=${idSocioActual}&uni_id=${idUnidadSocioActual}`, {
    method: 'GET',
    credentials: 'include',
})
    .then(response => {
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return response.json();
    })
    .then(data => {
        console.log(data);
        document.getElementById('unidadUsuario').innerText = data.bloqueUni + data.bloqueNum;
        document.getElementById('horasUsuario').innerText = data.horasTrabajadas == null ? 0 : data.horasTrabajadas;
        document.getElementById('pagosPendientesUsuario').innerText = data.pagosPendientes;
        document.getElementById('asambleaUsuario').innerText = formatoFecha(data.asambleaMasNueva);
    })
    .catch(error => {
        console.error('Error:', error);
    });