validarSesionAdmin();//Validar Cookie

//Metodo (POST) generacion de pagos y recargos
document.getElementById('formCrearAsamblea').addEventListener('submit', function (e) {
    e.preventDefault();
    const form = e.target;

    const data = {
        asamblea_fecha: form.asamblea_fecha.value,
        asamblea_tema: form.asamblea_tema.value,
        asamblea_descripcion: form.asamblea_descripcion.value
    };

    console.log(JSON.stringify(data));

    fetch(`${baseBc}api.php/asambleas/crear`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
        .then(response => response.json())
        .then(data => {
            alertaCustomizable('Asamblea creada correctamente', 'success');
            setTimeout(() => {
                location.reload();
            }, 2000);
        })
        .catch(error => {
            alertaCustomizable('Error al crear asamblea', 'error');
            console.error(error);
        });
});


//Metodo (GET) levanta todos los pagos (que estan en estado de revision)
fetch(`${baseBc}api.php/asambleasPendientes`)
    .then(response => {
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return response.json();
    })
    .then(data => {
        console.log("Asambleas:", data);
        loadAsambleasSinActa(data);
    })
    .catch(error => {
        console.error('Error:', error);
    });

function loadAsambleasSinActa(data) {
    const tbody = document.getElementById("asambleaActaBody");
    tbody.innerHTML = "";
    if (data.length == 0) {
        const msj = document.createElement("h3");
        msj.textContent = "Actualmente no hay asambleas sin acta";
        tbody.appendChild(msj)
    } else {
        data.forEach(asActa => {
            const row = document.createElement("tr");

            let cell = document.createElement("td");
            cell.textContent = asActa.asamblea_id ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = formatoFecha(asActa.asamblea_fecha) ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = asActa.asamblea_tema ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = asActa.asamblea_descripcion ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            const inputFile = document.createElement("input");
            inputFile.type = "file";
            inputFile.accept = ".pdf";
            inputFile.id = `inputActa_${asActa.asamblea_id}`;
            inputFile.dataset.asambleaId = asActa.asamblea_id;
            cell.appendChild(inputFile);
            row.appendChild(cell);

            cell = document.createElement("td");
            const btnEnviar = document.createElement("button");
            btnEnviar.textContent = "Cargar Acta";
            btnEnviar.addEventListener("click", () => {
                const file = inputFile.files[0];
                if (!file) {
                    alertaCustomizable("Debe seleccionar un archivo PDF antes de continuar", "error");
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (event) {
                    const base64PDF = event.target.result;

                    const data = {
                        actaArchivo: base64PDF
                    };

                    fetch(`${baseBc}api.php/actaCarga/${asActa.asamblea_id}`, {
                        method: "PUT",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json"
                        },
                        body: JSON.stringify(data)
                    })
                        .then(async response => {
                            const text = await response.text();
                            try {
                                return JSON.parse(text);
                            } catch {
                                console.error("Respuesta no JSON del servidor:", text);
                                throw new Error("Respuesta no válida del servidor");
                            }
                        })
                        .then(result => {
                            if (result.success) {
                                alertaCustomizable("Acta cargada correctamente", "success");
                                setTimeout(() => location.reload(), 1500);
                            } else {
                                alertaCustomizable("No se pudo adjuntar el acta", "error");
                            }
                        })
                        .catch(err => {
                            console.error("Error al enviar el acta:", err);
                            alertaCustomizable("Error al enviar el acta", "error");
                        });
                };

                reader.readAsDataURL(file);
            });
            cell.appendChild(btnEnviar);
            row.appendChild(cell);

            tbody.appendChild(row);
        });
    }
}


//Metodo (GET) levanta todos los pagos (que estan en estado de revision)
fetch(`${baseBc}api.php/asambleas`)
    .then(response => {
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return response.json();
    })
    .then(data => {
        console.log("Asambleas:", data);
        loadAsambleas(data);
    })
    .catch(error => {
        console.error('Error:', error);
    });

function loadAsambleas(data) {
    const tbody = document.getElementById("seguimientoAsamblea");
    tbody.innerHTML = "";
    if (data.length == 0) {
        const msj = document.createElement("h3");
        msj.textContent = "Aun no se ha realizado ninguna asamblea";
        tbody.appendChild(msj)
    } else {
        data.forEach(asActa => {
            const row = document.createElement("tr");

            let cell = document.createElement("td");
            cell.textContent = asActa.asamblea_id ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = formatoFecha(asActa.asamblea_fecha) ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = asActa.asamblea_tema ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = asActa.asamblea_descripcion ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            if (asActa.asamblea_acta) {
                const enlace = document.createElement("a");
                enlace.href = `../../../frontUsuarios/Back/API_Cooperativa/actas/${asActa.asamblea_acta}`;
                enlace.textContent = "Ver Acta de Reunion";
                enlace.target = "_blank";
                cell.appendChild(enlace);
            } else {
                cell.textContent = "—";
            } row.appendChild(cell);

            tbody.appendChild(row);
        });
    }
}