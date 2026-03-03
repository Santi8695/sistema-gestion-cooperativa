validarSesion();//Validar Cookie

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

// Ejecuta la solicitud GET a la API para obtener las horas trabajadas
fetch(`${baseCoop}api.php/horasTrabajadas?usr_id=${idSocioActual}`, {
    method: 'GET',
    credentials: 'include'
})
    .then(response => {
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return response.json();
    })
    .then(data => {
        console.log(data);
        cargarHorasTrabajadas(data);
    })
    .catch(error => {
        console.error('Error:', error);
    });

function cargarHorasTrabajadas(data) {
    const barraProgreso = document.getElementById('progresoBarra');
    const mensajeProgreso = document.getElementById('mensajeProgreso');
    const porcentajeProgreso = ((data.totalHoras * 100) / 21).toFixed(2);

    data.totalHoras === null ? data.totalHoras = 0 : data.totalHoras;

    barraProgreso.innerText = `${data.totalHoras}/21 (${porcentajeProgreso}%)`;
    if (porcentajeProgreso >= 0 && porcentajeProgreso <= 20)
        mensajeProgreso.innerText = "Cada ladrillo cuenta. ¡El trabajo en equipo recién comienza!"
    else if (porcentajeProgreso >= 21 && porcentajeProgreso <= 40)
        mensajeProgreso.innerText = "Se siente el avance — paso a paso, vamos construyendo nuestro hogar."
    else if (porcentajeProgreso >= 41 && porcentajeProgreso <= 60)
        mensajeProgreso.innerText = "¡Mitad del camino! La fuerza de la cooperativa está en la constancia."
    else if (porcentajeProgreso >= 61 && porcentajeProgreso <= 80)
        mensajeProgreso.innerText = "¡Ya se ve el fruto del esfuerzo! Sigamos sumando horas y solidaridad."
    else if (porcentajeProgreso >= 81 && porcentajeProgreso <= 99)
        mensajeProgreso.innerText = "¡Casi llegamos! Cada aporte acerca el sueño común de tener casa propia."
    else
        mensajeProgreso.innerText = "¡Meta cumplida! Este logro es de todas y todos. ¡Sigamos construyendo comunidad!"
}

document.getElementById('formTareas').addEventListener('submit', function (e) {
    e.preventDefault();
    const form = e.target;

    const horaInicio = form.tarea_horaInicio.value;
    const horaFin = form.tarea_horaFin.value;
    const totalHoras = calcularHoras(horaInicio, horaFin);

    const data = {
        tarea_fecha: form.tarea_fecha.value,
        tra_tipo: form.tra_tipo.value,
        tarea_cantidadHorasTrabajadas: totalHoras,
        tarea_desc: form.tarea_desc.value,
        usr_id: idSocioActual
    };

    fetch(`${baseCoop}api.php/tareas`, {
        method: 'POST',
        credentials: 'include',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
        .then(response => response.json())
        .then(data => {
            alertaCustomizable("La tarea fue registrada correctamente", "success");
            setTimeout(() => {
                location.reload();
            }, 2000);
        })
        .catch(error => {
            alertaCustomizable("Hubo un error al registrar la tarea, intente nuevamente o contacte al servicio tecnico", "error");
            console.error(error);
        });
});

// Ejecuta la solicitud GET a la API para obtener las tareas del usuario
fetch(`${baseCoop}api.php/tareas?usr_id=${idSocioActual}`, {
    method: 'GET',
    credentials: 'include'
})
    .then(response => {
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return response.json();
    })
    .then(data => {
        loadTareas(data);
    })
    .catch(error => {
        console.error('Error:', error);
    });

function loadTareas(data) {
    const tbody = document.getElementById("tareasBody");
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