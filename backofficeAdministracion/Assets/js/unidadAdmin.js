validarSesionAdmin();//Validar Cookie

//Metodo (POST) generacion de pagos y recargos
document.getElementById('formCrearUnidades').addEventListener('submit', function (e) {
    e.preventDefault();
    const form = e.target;

    const uni_bloque = (form.uni_bloque.value).toUpperCase();
    const uni_numero = form.uni_numero.value;


    if (uni_numero <= 0 || uni_numero > 99) {
        alert("Ese numero esta fuera de rango, recuerda, las unidades van desde el 0 hasta el 99");
        console.log((uni_bloque).toUpperCase());
        return false;
    }

    if (!(uni_bloque.length == 1) || !(isNaN(uni_bloque))) {
        alert("Los bloques se componen unicamente de 1 letra de la A-Z, no use numeros ni mas de 1 letra");
        return false;
    }

    const data = {
        uni_bloque: ((form.uni_bloque.value).toUpperCase()),
        uni_numero: uni_numero,
        uni_capacidad: form.uni_capacidad.value,
        uni_tipo: form.uni_tipo.value
    };

    fetch(`${baseBc}api.php/unidades/crear`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
        .then(response => response.json())
        .then(data => {
            alert('Unidad habitacional creada correctamente');
            location.reload();
        })
        .catch(error => {
            alert('Error al crear unidad habitacional');
            console.error(error);
        });
});