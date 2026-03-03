validarSesion();//Validar Cookie

//Metodo GET para obtener informacion sobre unidad habitacional
fetch(`${baseCoop}api.php/informacionUnidad?uni_id=${idUnidadSocioActual}`, {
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
        cargarInformacionUnidad(data);
    })
    .catch(error => {
        console.error('Error:', error);
    });

function cargarInformacionUnidad(data) {
    const infoUnidad = document.getElementById('campoInfoUni');
    const capacidadUnidad = document.getElementById('campoCapacidadUni');
    const nuevosMiembros = document.getElementById('campoAceptaNuevosMiembros');
    const integrarSocios = document.getElementById('tarjetaIntegraciones');
    const candado = document.getElementById('candadoLogo');

    const botonMiembrosNuevos = document.createElement('button');
    botonMiembrosNuevos.id = 'botonCambiarMiembros';
    integrarSocios.appendChild(botonMiembrosNuevos);

    infoUnidad.innerText = `Usted vive en ${data.uni_tipo} ${data.uni_bloque}${data.uni_numero}`
    capacidadUnidad.innerText = `Actualmente hay ${data.integrantes}/${data.uni_capacidad} socios habitando la unidad`

    if (data.integrantes == data.uni_capacidad) {
        botonMiembrosNuevos.remove();
        nuevosMiembros.innerText = 'La unidad esta llena, no se permiten nuevos integrantes';
    } else if (data.uni_aceptaIntegrantes == 1) {
        nuevosMiembros.innerText = 'Se aceptan integrantes nuevos';
        botonMiembrosNuevos.innerText = 'Cerrar Unidad';
        candado.className = 'fa-solid fa-lock-open fa-5x logos';


        botonMiembrosNuevos.addEventListener("click", () => {
            const data = {
                uni_id: idUnidadSocioActual,
                uni_estado: 'Ocupado',
                uni_aceptaIntegrantes: 0
            };

            fetch(`${baseCoop}api.php/aleternarAceptacion`, {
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
                        alertaCustomizable("La unidad ahora acepta nuevos miembros", "success");
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else {
                        alertaCustomizable("Lo sentimos, no se pudo abrir la unidad", "error");
                    }
                })
                .catch(error => {
                    console.error('Error al alterar la unidad:', error);
                    alertaCustomizable("Error al alterar la unidad", "error");
                });
        });
    } else {
        nuevosMiembros.innerText = 'No se aceptan integrantes nuevos';
        botonMiembrosNuevos.innerText = 'Abrir Unidad';
        botonMiembrosNuevos.addEventListener("click", () => {
            const data = {
                uni_id: idUnidadSocioActual,
                uni_estado: 'Libre',
                uni_aceptaIntegrantes: 1
            };

            fetch(`${baseCoop}api.php/aleternarAceptacion`, {
                method: 'PUT',
                credentials: 'include',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        alertaCustomizable("La unidad ya no acepta nuevos miembros", "success");
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else {
                        alertaCustomizable("Lo sentimos, no se pudo cerrar la unidad", "error");
                    }
                })
                .catch(error => {
                    console.error('Error al alterar la unidad:', error);
                    alertaCustomizable("Error al alterar la unidad", "error");
                });
        });
    }
}

//Metodo GET para obtener a los integrantes de una determinada unidad habitacional
fetch(`${baseCoop}api.php/integrantesUnidad?uni_id=${idUnidadSocioActual}`, {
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
        loadHabitantes(data);
        console.log(data);
    })
    .catch(error => {
        console.error('Error:', error);
    });

function loadHabitantes(data) {
    const tbody = document.getElementById("tablaIntegrantes");
    tbody.innerHTML = "";

    if (data.length == 0) {
        const msj = document.createElement("h3");
        msj.textContent = "No se han podido cargar los habitantes de la unidad, lo sentimos";
        tbody.appendChild(msj)
    } else {
        data.forEach(integrante => {
            const row = document.createElement("tr");

            //columnas de la tabla
            let cell = document.createElement("td");
            if (integrante.imagen) {
                foto = document.createElement("img");
                foto.src = `${baseUs}/uploads/${integrante.imagen}`;
                foto.classList.add('imagenTabla');
                cell.appendChild(foto);
            } else {
                cell.textContent = "—";
            }
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = integrante.usr_ci ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = `${integrante.usr_nombre} ${integrante.usr_apellido}` ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = integrante.usr_email ?? "—";
            row.appendChild(cell);

            cell = document.createElement("td");
            cell.textContent = integrante.usr_tel ?? "—";
            row.appendChild(cell);

            tbody.appendChild(row);
        });
    }
}