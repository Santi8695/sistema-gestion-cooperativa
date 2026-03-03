validarSesion();//Validar Cookie

//Se usa en los botones de Realizar Pago, redirige a la ventana de adjuntar pagos y envia por la URL la id del pago
function realizarPago(pagoId) {
    location.href = `adjuntarPagos.php?pago_id=${pagoId}`;
}

//Metodo (GET) pagos atrasados y no realizados
fetch(`../../Back/API_Cooperativa/api.php/pagos/atrasados?uni_id=${idUnidadSocioActual}`, {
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
        loadPagos(data);
    })
    .catch(error => {
        console.error('Error:', error);
    });

function loadPagos(data) {
    const contenedorPago = document.getElementById("contenedoresPago");
    contenedorPago.innerHTML = "";

    if (data.length == 0) {
        const msj = document.createElement("h3");
        msj.textContent = "No tienes ningun pago pendiente actualmente, cuando lo tengas lo podras ver aqui";
        contenedorPago.appendChild(msj)
    } else {
        data.forEach(pago => {
            const tarjeta = document.createElement("div");
            tarjeta.classList.add("tarjetaPago");

            tarjeta.innerHTML = `
            <h2>COVISAB ${pago.pago_tipo} N${pago.pago_id}</h2>
            <h3>Monto del Pago: ${pago.pago_cuota ?? '—'} UR</h3>
            <h4>Descripcion: ${pago.pago_desc ?? '—'}</h3>
            <h4>Fecha de Inicio: ${formatoFecha(pago.pago_fechaInicial)} </h4>
            <h4>Fecha de Finalizacion: ${formatoFecha(pago.pago_fechaFinal)}</h4>
            <h5>Estado: ${pago.pago_estado ?? 'No Realizado'}</h5>
            <button onclick="realizarPago(${pago.pago_id})">Realizar Pago</button>
        `;

            contenedorPago.appendChild(tarjeta);
        });
    }
}

//Metodo (GET) pagos realizados
fetch(`${baseCoop}api.php/pagos/realizados?uni_id=${idUnidadSocioActual}`, {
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
        console.log("Historial:", data);
        loadHistorialPagos(data);
    })
    .catch(error => {
        console.error('Error:', error);
    });

function loadHistorialPagos(data) {
    const tbody = document.getElementById("pagosBody");
    tbody.innerHTML = "";

    if (data.length == 0) {
        const msj = document.createElement("h3");
        msj.textContent = "Aun no has realizado ningun pago, cuando lo hagas lo veras aqui";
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