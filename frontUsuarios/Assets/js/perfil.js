validarSesion();

fetch(`${baseUs}api.php/usuarios/${idSocioActual}`)
    .then(response => {
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return response.json();
    })
    .then(data => {
        console.log(data);
        cargarInfo(data);
    })
    .catch(error => {
        console.error('Error:', error);
    });


function cargarInfo(data) {
    const nombre = document.getElementById('usr_nombre');
    const apellido = document.getElementById('usr_apellido');
    const telefono = document.getElementById('usr_tel');
    const nacimiento = document.getElementById('usr_nac');
    const email = document.getElementById('usr_email');
    const boton = document.getElementById('btnActualizar');

    nombre.value = data.usr_nombre;
    apellido.value = data.usr_apellido;
    telefono.value = data.usr_tel;
    nacimiento.value = data.usr_nac;
    email.value = data.usr_email;

    boton.addEventListener("click", (e) => {
        e.preventDefault();

        const info = {
            usr_id: idSocioActual,
            usr_nombre: nombre.value,
            usr_apellido: apellido.value,
            usr_tel: telefono.value,
            usr_nac: nacimiento.value,
            usr_email: email.value
        };

        console.log(info);

        fetch(`${baseUs}api.php/actualizarPerfil`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(info)
        })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    const socioInfo = JSON.parse(sessionStorage.getItem("infoUsuario"));

                    const infoUsuario = {
                        usr_id: socioInfo.usr_id,
                        usr_ci: socioInfo.usr_ci,
                        usr_nombre: info.usr_nombre,
                        usr_apellido: info.usr_apellido,
                        usr_email: info.usr_email,
                        imagen: socioInfo.imagen,
                        uni_id: socioInfo.uni_id,
                        usr_rol: socioInfo.usr_rol
                    }

                    //Guardar en el almacenamiento de la sesion
                    sessionStorage.setItem('infoUsuario', JSON.stringify(infoUsuario));

                    alertaCustomizable("El perfil fue actualizado exitosamente", "success");

                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                } else {
                    alertaCustomizable("Lo sentimos, no se pudo actualizar el perfil", "error");
                }
            })
            .catch(error => {
                console.error('Error al modificar la información del perfil:', error);
                alertaCustomizable("Error al modificar la información del perfil", "error");
            });
    });
}



