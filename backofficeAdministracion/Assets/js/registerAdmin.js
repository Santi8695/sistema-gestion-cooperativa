//Funcion para mostrar la contrasenia que se esta escribiendo
function mostrarPass(idBoton, idCampo, idIcono) {
    const boton = document.getElementById(idBoton);
    const campo = document.getElementById(idCampo);
    const icono = document.getElementById(idIcono);

    boton.addEventListener('click', function () {
        campo.type = campo.type === 'password' ? 'text' : 'password';
        icono.src = campo.type === 'password' ? '../../Assets/img/ojoCerrado.svg' : '../../Assets/img/ojoAbiertoo.svg';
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
document.getElementById('formRegAdm').addEventListener('submit', function (e) {
    e.preventDefault();
    const form = e.target;
    const fileImagen = form.imagen.files[0]

    if (!fileImagen) {
        alertaCustomizable("Debe adjuntar una foto de perfil", "error")
        return;
    }

    if (form.usr_pass.value != form.usr_passVer.value) {
        alertaCustomizable("Las contraseñas no coinciden", "error")
        return;
    }

    const readerImagen = new FileReader();

    let imagenBase64 = "";

    readerImagen.onload = function (event) {
        imagenBase64 = event.target.result;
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
            key: form.keyRegAdm.value
        };
        console.log(data);
        console.log(JSON.stringify(data));

        fetch('../../Back/API_Backoffice/api.php/usuariosAdm', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
            .then(response => response.json())
            .then(data => {
                alertaCustomizable("El administrativo fue registrado exitosamente", "success")
                setTimeout(() => {
                    location.reload();
                }, 3000);
            })
            .catch(error => {
                alertaCustomizable("Hubo un error al registrar al administrativo, intente nuevamente o contacte al servicio tecnico", "error")
                console.error(error);
            });
    };
    readerImagen.readAsDataURL(fileImagen);
});