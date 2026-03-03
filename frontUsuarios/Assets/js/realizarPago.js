validarSesion();//Validar Cookie

// GET pago por ID
const pagoId = document.getElementById("pago_id").value;

fetch(`${baseCoop}api.php/pagos/${pagoId}`)
    .then(res => res.json())
    .then(pago => {
        document.getElementById("detallePago").innerHTML = `
                    <p><strong>Pago #${pago.pago_id}</strong></p>
                    <p>Tipo: ${pago.pago_tipo}</p>
                    <p>Monto: $${pago.pago_cuota}</p>
                    <p>Validez: ${formatoFecha(pago.pago_fechaInicial)} - ${formatoFecha(pago.pago_fechaFinal)}</p>
                `;
    });

//Metodo POST para subri comprobantes
document.getElementById('formPagos').addEventListener('submit', function (e) {
    e.preventDefault();
    const form = e.target;
    const fileInput = form.pago_comprobante;
    const file = fileInput.files[0];

    const reader = new FileReader();
    reader.onload = function (event) {
        const data = {
            pago_id: form.pago_id.value,
            pago_comprobante: event.target.result,
            uni_id: idUnidadSocioActual
        };

        console.log(JSON.stringify(data));

        fetch(`${baseCoop}api.php/pagos`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
            .then(response => response.json())
            .then(data => {
                alertaCustomizable("El pago fue registrado correctamente", "success");
                setTimeout(() => {
                    location.href = 'pagos.php';
                }, 2000);
            })
            .catch(error => {
                alertaCustomizable("Hubo un error al registrar el pago, intente nuevamente o contacte al servicio tecnico", "error");
                console.error(error);
            });
    };
    reader.readAsDataURL(file);
});

