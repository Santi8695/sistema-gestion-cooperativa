//Funcion para mostrar la contrasenia que se esta escribiendo
function mostrarPass(idBoton, idCampo, idIcono) {
    const boton = document.getElementById(idBoton);
    const campo = document.getElementById(idCampo);
    const icono = document.getElementById(idIcono);

    boton.addEventListener('click', function () {
        campo.type = campo.type === 'password' ? 'text' : 'password';
        icono.src = campo.type === 'password' ? '../Assets/img/ojoCerrado.svg' : '../Assets/img/ojoAbiertoo.svg';
    });
}

mostrarPass('mostrarPass', 'usr_pass', 'iconoOjoPass');
mostrarPass('mostrarPassVer', 'usr_passVer', 'iconoOjoPassVer');

function alertaCustomizable(titulo, icono) {
    Swal.fire({
        title: titulo,
        icon: icono,
        draggable: false
    });
}

//Registro Landing
document.getElementById('formLanding').addEventListener('submit', function (e) {
    e.preventDefault();
    const form = e.target;
    const fileImagen = form.imagen.files[0]
    const fileComprobante = form.comprobanteUH.files[0];

    if (!fileImagen) {
        alertaCustomizable("Debe adjuntar una foto de perfil", "error")
        return;
    }

    if (!fileComprobante) {
        alertaCustomizable("Debe adjuntar el comprobante de pago de la unidad habitacional", "error")
        return;
    }

    if (form.usr_pass.value != form.usr_passVer.value) {
        alertaCustomizable("Las contraseñas no coinciden", "error")
        return;
    }

    const readerImagen = new FileReader();
    const readerComprobante = new FileReader();

    let imagenBase64 = "";
    let comprobanteBase64 = "";

    readerImagen.onload = function (event) {
        imagenBase64 = event.target.result;
        if (comprobanteBase64) registrarUsuario();
    };

    readerComprobante.onload = function (event) {
        comprobanteBase64 = event.target.result;
        if (imagenBase64) registrarUsuario();
    };

    function registrarUsuario() {
        const data = {
            usr_nombre: form.usr_nombre.value,
            usr_apellido: form.usr_apellido.value,
            usr_ci: form.usr_ci.value,
            usr_nac: form.usr_nac.value,
            usr_email: form.usr_email.value,
            usr_pass: form.usr_pass.value,
            usr_tel: form.usr_tel.value,
            imagen: imagenBase64,
            comprobanteUH: comprobanteBase64
        };

        console.log(JSON.stringify(data));

        fetch('../Back/API_Usuarios/api.php/usuarios', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
            .then(response => response.json())
            .then(data => {
                alertaCustomizable("Solicitud de registro enviada correctamente", "success")
                setTimeout(() => {
                    location.reload();
                }, 1500);
            })
            .catch(error => {
                alertaCustomizable("Hubo un error al enviar la solicitud, intente nuevamente o contacte al servicio tecnico", "error")
                console.error(error);
            });
    };
    readerImagen.readAsDataURL(fileImagen);
    readerComprobante.readAsDataURL(fileComprobante);
});