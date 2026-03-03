validarSesion();//Validar Cookie

//Funcion para calcular dias justificados
function calcularDias(fechaInicio, fechaFin) {
    const fechaInicioJus = new Date(fechaInicio);
    const fechaFinJus = new Date(fechaFin);

    const diffEnMilisegundos = fechaFinJus - fechaInicioJus;
    const diferenciaDeDias = Math.floor(diffEnMilisegundos / (1000 * 60 * 60 * 24));

    return diferenciaDeDias;
}

document.getElementById('formJustificantes').addEventListener('submit', function (e) {
    e.preventDefault();
    const form = e.target;
    const fileInput = form.jus_certificado;
    const file = fileInput.files[0];

    const reader = new FileReader();
    reader.onload = function (event) {
        const data = {
            fechaInicio: form.tarea_fecha.value,
            fechaFin: form.jus_validoHasta.value,
            horasCompensadas: calcularDias(form.tarea_fecha.value, form.jus_validoHasta.value) * 3,
            tarea_desc: form.tarea_desc.value,
            jus_certificado: event.target.result,
            usr_id: idSocioActual
        };


        fetch(`${baseCoop}api.php/justificante`, {
            method: 'POST',
            credentials: 'include',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
            .then(response => response.json())
            .then(data => {
                alertaCustomizable("El justificante fue registrado correctamente", "success");
                setTimeout(() => {
                    location.reload();
                }, 2000);
            })
            .catch(error => {
                alertaCustomizable("Hubo un error al registrar el justificante, intente nuevamente o contacte al servicio tecnico", "error");
                console.error(error);
            });
    };
    reader.readAsDataURL(file);
});

// Ejecuta la solicitud GET a la API para obtener los justificantes
fetch(`${baseCoop}api.php/justificantes?usr_id=${idSocioActual}`, {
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
        loadJustificante(data);
    })
    .catch(error => {
        console.error('Error:', error);
    });

function loadJustificante(data) {
    const tbody = document.getElementById("justificantesBody");
    tbody.innerHTML = "";

    if (data.length == 0) {
        const msj = document.createElement("h3");
        msj.textContent = "Aun no has adjuntado ningun justificante, cuando lo hagas lo veras aqui";
        tbody.appendChild(msj)
    } else {
        data.forEach(jus => {
            const row = document.createElement("tr");

            cell = document.createElement("td");
            cell.textContent = jus.tarea_desc ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = formatoFecha(jus.tarea_fecha) ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = formatoFecha(jus.jus_validoHasta) ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = jus.tarea_cantidadHorasTrabajadas ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = jus.tarea_estado ?? "—";
            row.appendChild(cell);

            tbody.appendChild(row);
        });
    }
}