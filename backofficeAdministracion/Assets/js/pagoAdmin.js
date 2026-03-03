validarSesionAdmin();//Validar Cookie

//Metodo (POST) generacion de pagos y recargos
document.getElementById('formCrearPagos').addEventListener('submit', function (e) {
    e.preventDefault();
    const form = e.target;

    var pago_fechaInicial = form.pago_fechaInicial.value;
    var pago_fechaFinal = form.pago_fechaFinal.value;

    if (!(pago_fechaFinal >= pago_fechaInicial)) {
        alertaCustomizable("La fecha final no puede ser mas chica que la inicial", 'error');
        return false;
    }

    const data = {
        pago_cuota: form.pago_cuota.value,
        pago_tipo: form.pago_tipo.value,
        pago_desc: form.pago_desc.value,
        pago_fechaInicial: form.pago_fechaInicial.value,
        pago_fechaFinal: form.pago_fechaFinal.value
    };

    console.log(JSON.stringify(data));

    fetch(`${baseBc}api.php/pagos/crear`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
        .then(response => response.json())
        .then(data => {
            alertaCustomizable('Pago creado correctamente', 'success');
            location.reload();
        })
        .catch(error => {
            alertaCustomizable('Error al crear pago', 'error');
            console.error(error);
        });
});

//Metodo (GET) levanta todos los pagos (que estan en estado de revision)
fetch(`${baseBc}api.php/pagos`)
    .then(response => {
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return response.json();
    })
    .then(data => {
        console.log("Pagos:", data);
        loadPagos(data);
    })
    .catch(error => {
        console.error('Error:', error);
    });

function loadPagos(data) {
    const tbody = document.getElementById("pagosBody");
    tbody.innerHTML = "";

    if (data.length == 0) {
        const msj = document.createElement("h3");
        msj.textContent = "Actualmente no hay pagos para validar";
        tbody.appendChild(msj)
    } else {
        data.forEach(pago => {
            const row = document.createElement("tr");

            cell = document.createElement("td");
            cell.textContent = pago.uni_id ?? "—";
            row.appendChild(cell);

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
            cell.textContent = "$" + pago.pago_cuota ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = formatoFecha(pago.pago_fechaRealizacion) ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            if (pago.pago_comprobante) {
                const enlace = document.createElement("a");
                enlace.href = `../../../frontUsuarios/Back/API_Cooperativa//comprobantes/${pago.pago_comprobante}`;
                enlace.textContent = "Ver comprobante";
                enlace.target = "_blank";
                cell.appendChild(enlace);
            } else {
                cell.textContent = "—";
            }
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
                    uni_id: pago.uni_id,
                    estado: 'Realizado'
                };

                fetch(`${baseBc}api.php/pagos/${pago.pago_id}`, {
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
                            alertaCustomizable('Pago validado correctamente', 'success');
                            location.reload();
                        } else {
                            alertaCustomizable('No se pudo validar el pago', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error al validar el pago:', error);
                        alertaCustomizable('Error al validar el pago', 'error');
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
                    uni_id: pago.uni_id,
                    estado: 'No Realizado'
                };

                fetch(`${baseBc}api.php/pagos/${pago.pago_id}`, {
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
                            alertaCustomizable('Pago rechazado correctamente', 'success');
                            location.reload();
                        } else {
                            alertaCustomizable('No se pudo rechazar el pago', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error al rechazar el pago:', error);
                        alertaCustomizable('Error al rechazar el pago', 'error');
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
    let recMen = data.recMen;
    let recMenAnt = data.recMenAnt;
    let recAn = data.recAn;
    let recAnAnt = data.recAnAnt;
    let pagAtrMen = data.pagAtrMen;
    let pagAtrMenAnt = data.pagAtrMenAnt;

    const recaudacionMensual = document.getElementById('campoPagoMensual');
    recaudacionMensual.textContent = `${recMen} UR recaudadas en el ultimo mes`;

    const crecimientoMensual = document.getElementById('campoCrecimientoMensual');
    crecimientoMensual.textContent = '';

    let crecMes = calcularPorcentajeCrecimiento(recMen, recMenAnt);
    if (recMen > recMenAnt) {
        crecimientoMensual.textContent = `Los ingresos de la cooperativa crecieron un ${crecMes}% en el ultimo mes (Mes anterior: $${recMenAnt})`;
    } else if (recMen < recMenAnt) {
        crecimientoMensual.textContent = `Los ingresos de la cooperativa decrecieron un ${crecMes}% en el ultimo mes (Mes anterior: $${recMenAnt})`;
    } else {
        crecimientoMensual.textContent = `Los ingresos de la cooperativa se mantuvieron iguales durante el ultimo mes (Mes anterior: $${recMenAnt})`;
    }

    const recaudacionAnual = document.getElementById('campoPagoAnual');
    recaudacionAnual.textContent = `${recAn} UR recaudadas en el ultimo año`;

    const crecimientoAnual = document.getElementById('campoCrecimientoAnual');
    crecimientoAnual.textContent = '';

    let crecAnu = calcularPorcentajeCrecimiento(recAn, recAnAnt);
    if (recAn > recAnAnt) {
        crecimientoAnual.textContent = `Los ingresos de la cooperativa crecieron un ${crecAnu}% en el ultimo año (Año anterior: $${recAnAnt})`;
    } else if (recAn < recAnAnt) {
        crecimientoAnual.textContent = `Los ingresos de la cooperativa decrecieron un ${crecAnu}% en el ultimo año (Año anterior: $${recAnAnt})`;
    } else {
        crecimientoAnual.textContent = `Los ingresos de la cooperativa se mantuvieron iguales durante el ultimo año (Año anterior: $${recAnAnt})`;
    }


    const pagoAtrasado = document.getElementById('campoPagoAtrasado')
    pagoAtrasado.textContent = `${pagAtrMen} Pagos Atrasados`;

    const campoPagoAtrasadoMensual = document.getElementById('campoPagoAtrasadoMensual')
    let atrMen = calcularPorcentajeCrecimiento(pagAtrMen, pagAtrMenAnt);
    if (pagAtrMen > pagAtrMenAnt) {
        campoPagoAtrasadoMensual.textContent = `El retraso en los pagos crecio un ${atrMen}% en el ultimo mes (Mes anterior: ${pagAtrMenAnt} pagos atrasados)`;
    } else if (pagAtrMen < pagAtrMenAnt) {
        campoPagoAtrasadoMensual.textContent = `El retraso en los pagos decrecio un ${atrMen}% en el ultimo mes (Mes anterior: ${pagAtrMenAnt} pagos atrasados)`;
    } else {
        campoPagoAtrasadoMensual.textContent = `El retraso en los pagos se mantuvo igual en el ultimo mes (Mes anterior: ${pagAtrMenAnt} pagos atrasados)`;
    }

}

fetch(`${baseBc}api.php/estadisticasTesoreria`)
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