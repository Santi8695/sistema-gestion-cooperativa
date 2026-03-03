//Base para fetch
const baseBc = '../../Back/API_Backoffice/';
const baseTest = '../../Back/API_Test/api.php/';


//Funcion para levantar y cargar informacion
const socioInfo = JSON.parse(sessionStorage.getItem("infoAdmin"));

idAdmin = socioInfo.usr_id;
identidad = document.getElementById("nombreCompleto");
identidad.innerText = `Bienvenido, ${socioInfo.usr_nombre} ${socioInfo.usr_apellido}`;

foto = document.getElementById("imgAdmin");
foto.src = "../../Back/API_Backoffice/uploads/" + socioInfo.imagen

//Sweet Alert
function alertaCustomizable(titulo, icono) {
    Swal.fire({
        title: titulo,
        icon: icono,
        draggable: false
    });
}

//Funcion para cerrar sesion
document.getElementById('logout').addEventListener('click', function (e) {
    e.preventDefault();

    // Obtiene la cookie del token
    const tokenCookie = document.cookie
        .split('; ')
        .find(row => row.startsWith('token='));

    if (!tokenCookie) {
        alertaCustomizable('No hay sesión activa', 'error');
        setTimeout(() => {
            window.location.href = '../index.html';
        }, 1500);

    }

    const token = tokenCookie.split('=')[1];

    fetch(`${baseBc}api.php/logout`, {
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
                alertaCustomizable('Sesion cerrada correctamente', 'success');
                window.location.href = '../index.html';
            } else {
                alertaCustomizable(`Error al cerrar sesión: ${data.error}`, 'error');
            }
        })
        .catch(error => {
            alertaCustomizable('Error al cerrar sesion', 'error');
            console.error(error);
        });
});

// Obtener cookie
function getCookie(nombre) {
    const valor = `; ${document.cookie}`;
    const partes = valor.split(`; ${nombre}=`);
    if (partes.length === 2) return partes.pop().split(';').shift();
    return null;
}

// Validar sesión y rol de administrador
async function validarSesionAdmin() {
    const token = getCookie('token');
    const infoAdmin = sessionStorage.getItem('infoAdmin');

    // Si no hay cookie o no hay datos de sesión → redirigir
    if (!token || !infoAdmin) {
        alertaCustomizable('Sesión expirada. Por favor, inicia sesión nuevamente.', 'error');
        setTimeout(() => {
            window.location.href = '../index.html';
        }, 1500);
        return;
    }

    const usuario = JSON.parse(infoAdmin);

    // Validar que el rol sea Admin
    if (usuario.usr_rol !== 'Admin') {
        alertaCustomizable('Acceso denegado. Solo administradores pueden ingresar.', 'error');
        setTimeout(() => {
            window.location.href = '../index.html';
        }, 1500);
        return;
    }

    try {
        //Validar el token con la API
        const response = await fetch(`${baseTest}validarKey`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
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
            setTimeout(() => {
                window.location.href = '../index.html';
            }, 1500);
        }

    } catch (error) {
        console.error('Error al validar token:', error);
        alertaCustomizable('No se pudo verificar tu sesión', 'error');
        setTimeout(() => {
            window.location.href = '../index.html';
        }, 1500);
    }
}


//Funcion para acomodar los formatos a dia/mes/anio
function formatoFecha(entradaFecha) {
    const [anio, mes, dia] = entradaFecha.split("-");
    return dia + "/" + mes + "/" + anio
}

//Funcion para Calcular el crecimiento(%)
function calcularPorcentajeCrecimiento(valorActual, valorAntiguo) {
    let crecimientoBase = (valorActual * 100) / valorAntiguo;
    if (valorAntiguo == 0) {
        return 100;
    } else if (valorActual > valorAntiguo) {
        return (crecimientoBase - 100).toFixed(2);
    } else {
        return (100 - crecimientoBase).toFixed(2);
    }
}

//Loader
window.onload = () =>{
    let loader = document.querySelector('.loader');
    loader.classList.add('loader-hidden');
}