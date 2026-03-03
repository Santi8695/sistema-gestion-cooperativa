//Base para los fetch
const baseUs = '../../Back/API_Usuarios/';
const baseCoop = '../../Back/API_Cooperativa/'
const baseTest = '../../Back/API_Test/api.php/';


//Funcion para levantar y cargar informacion
const socioInfo = JSON.parse(sessionStorage.getItem("infoUsuario"));
const idSocioActual = socioInfo.usr_id;
const idUnidadSocioActual = socioInfo.uni_id;


identidad = document.getElementById("nombreCompleto");
identidad.innerText = `Bienvenido, ${socioInfo.usr_nombre} ${socioInfo.usr_apellido}`;

foto = document.getElementById("imagenSocio");
foto.src = `${baseUs}uploads/${socioInfo.imagen}`;

function convertirAMinutos(entradaHoras) {
    const [horas, minutos] = entradaHoras.split(":");
    if (horas < 0 || horas > 23 || minutos < 0 || minutos > 59) {
        alertaCustomizable("Horario fuera de rango, ingrese una hora valida", 'error');
    } else {
        let hora = parseInt(horas);
        let minuto = parseInt(minutos);
        return (hora * 60) + minuto;
    }
}

//Funcion para acomodar los formatos a dia/mes/anio
function formatoFecha(entradaFecha) {
    const [anio, mes, dia] = entradaFecha.split("-");
    return dia + "/" + mes + "/" + anio
}

//Sweet alertaCustomizable
function alertaCustomizable(titulo, icono) {
    Swal.fire({
        title: titulo,
        icon: icono,
        draggable: false
    });
}

window.onload = () => {
    let loader = document.querySelector('.loader');
    loader.classList.add('loader-hidden');
}

//Funcion para cerrar sesion
document.getElementById('logout').addEventListener('click', function (e) {
    e.preventDefault();

    // Obtiene la cookie del token
    const tokenCookie = document.cookie
        .split('; ')
        .find(row => row.startsWith('token='));

    if (!tokenCookie) {
        alertaCustomizable('No hay sesión activa.', 'error');
        window.location.href = 'login.php';
    }

    const token = tokenCookie.split('=')[1];


    fetch(`${baseUs}api.php/logout`, {
        method: 'POST',
        credentials: 'include',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ usr_key: token })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.cookie = "token=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; SameSite=Strict;";
                sessionStorage.clear();
                alertaCustomizable('Sesión cerrada correctamente.', 'success');
                window.location.href = 'login.php';
            } else {
                alertaCustomizable('Error al cerrar sesión: ' + data.error, 'error');
            }
        })
        .catch(error => {
            alertaCustomizable('Error al cerrar sesión', 'error');
            console.error(error);
        });
});

//Validar existencia cookie
function getCookie(nombre) {
    const valor = `; ${document.cookie}`;
    const partes = valor.split(`; ${nombre}=`);
    if (partes.length === 2) return partes.pop().split(';').shift();
    return null;
}

async function validarSesion() {
    const token = getCookie('token');
    if (!token) {
        alertaCustomizable('Sesión expirada. Por favor, inicia sesión nuevamente.', 'error');
        window.location.href = '../../Front/index.php';
        return;
    }

    try {
        //Validar el token con la API de Test
        const response = await fetch(`${baseTest}validarKey`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ key: token }),
            credentials: 'include'
        });

        const text = await response.text();
        let data;
        try {
            data = JSON.parse(text);
        } catch {
            throw new Error('Respuesta no válida del servidor');
        }

        if (!data.success) {
            alertaCustomizable('Tu sesión no es válida o ha expirado', 'error');
            window.location.href = '../../Front/index.php';
        }
    } catch (error) {
        console.error('Error al validar token:', error);
        alertaCustomizable('No se pudo verificar tu sesión', 'error');
        window.location.href = '../../Front/index.php';
    }
}