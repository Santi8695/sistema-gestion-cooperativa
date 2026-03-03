//Funcion para mostrar la contrasenia que se esta escribiendo
function mostrarPassLogin(idBoton, idCampo, idIcono) {
    const boton = document.getElementById(idBoton);
    const campo = document.getElementById(idCampo);
    const icono = document.getElementById(idIcono);

    boton.addEventListener('click', function () {
        campo.type = campo.type === 'password' ? 'text' : 'password';
        icono.src = campo.type === 'password' ? '../../Assets/img/ojoCerrado.svg' : '../../Assets/img/ojoAbiertoo.svg';
    });
}

mostrarPassLogin('mostrarPassLogin', 'usr_pass_login', 'iconoOjoPass');

//Login
document.getElementById('formLogin').addEventListener('submit', function (e) {
    e.preventDefault();
    const form = e.target;
    const data = {
        usr_email: form.usr_email_login.value,
        usr_pass: form.usr_pass_login.value
    };
    fetch('../../Back/API_Usuarios/api.php/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
        .then(async response => {
            const resJson = await response.json();
            if (!response.ok) {
                throw new Error(resJson.error || 'Error desconocido');
            }
            return resJson;
        })
        .then(success => {
            alertaCustomizable("Inicio de sesion exitoso", "success")
            //Guarda el token de inicio de sesión en una cookie
            document.cookie = "token=" + success.usuario[8] + "; path=/";

            //Objeto con la informacion del usuario
            const infoUsuario = {
                usr_id: success.usuario[0],
                usr_ci: success.usuario[1],
                usr_nombre: success.usuario[2],
                usr_apellido: success.usuario[3],
                usr_email: success.usuario[4],
                imagen: success.usuario[5],
                uni_id: success.usuario[6],
                usr_rol: success.usuario[7]
            }

            //Guardar en el almacenamiento de la sesion
            sessionStorage.setItem('infoUsuario', JSON.stringify(infoUsuario));

            location.href = 'cooperativa.php';
        })
        .catch(error => {
            alertaCustomizable(error, "error")
            console.error(error);
        });
});

//Sweet Alert
function alertaCustomizable(titulo, icono) {
    Swal.fire({
        title: titulo,
        icon: icono,
        draggable: false
    });
}

window.onload = () =>{
    let loader = document.querySelector('.loader');
    loader.classList.add('loader-hidden');
}