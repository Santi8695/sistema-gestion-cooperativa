validarSesion();//Validar Cookie

//Metodo (GET) levanta todos los pagos (que estan en estado de revision)
fetch(`${baseCoop}api.php/asambleas`)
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
        msj.innerHTML = "No se ha realizado ninguna asamblea aun, cuando esto suceda, podras ver aqui informacion respecto a ella";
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
                enlace.href = `../../Back/API_Cooperativa/actas/${asActa.asamblea_acta}`;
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
