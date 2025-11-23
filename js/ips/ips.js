function getIps() {
    return new Promise(() => {
        const requestOptions = {
            method: 'POST',
            headers: {
                'Content-type': 'application/json'
            },
        }

        const url = '../../../controller/ips/getIpsController.php';

        fetch(url, requestOptions)
            .then(response => response.text())
            .then(text => {
                let jsonResponse;
                try {
                    jsonResponse = JSON.parse(text);
                } catch (e) {
                    console.error("No es un JSON válido:", e);
                    return;
                }
                if (jsonResponse.status == "0") {
                    const select = document.getElementById("selectIps");
                    jsonResponse.list.ips.forEach(ips => {
                        const option = document.createElement("option");
                        option.value = ips.ID;
                        option.textContent = ips.NOMBRE;
                        select.appendChild(option);
                    });

                    $('#selectIps').select2({
                        dropdownParent: $('.card-body'),
                        dropdownPosition: 'below'
                    });
                } else {
                    console.error("Error: ", jsonResponse.message);
                }
            })
            .catch(function (error) {
                alert(error.message);
                console.log(error);
            });
    });
}

function getTypeIps() {
    return new Promise(() => {
        const requestOptions = {
            method: 'POST',
            headers: {
                'Content-type': 'application/json'
            },
        }

        const url = '../../../controller/ips/getTypeIpsController.php';

        fetch(url, requestOptions)
            .then(response => response.text())
            .then(text => {
                let jsonResponse;
                try {
                    jsonResponse = JSON.parse(text);
                } catch (e) {
                    console.error("No es un JSON válido:", e);
                    return;
                }
                if (jsonResponse.status == "0") {
                    const select = document.getElementById("typeIps");
                    jsonResponse.list.ips.forEach(ips => {
                        const option = document.createElement("option");
                        option.value = ips.ID;
                        option.textContent = ips.NOMBRE;
                        select.appendChild(option);
                    });

                    // Inicializa Select2 aquí, después de agregar las opciones
                    $('#tipeIps').select2({
                        dropdownParent: $('.card-body'), // Mejor que body
                        dropdownPosition: 'below'
                    });
                } else {
                    console.error("Error: ", jsonResponse.message);
                }
            })
            .catch(function (error) {
                alert(error.message);
                console.log(error);
            });
    });
}

function saveTypeIps() {

    let nameTypeIps = document.querySelector("#nameTypeIps").value;

    if (nameTypeIps === "") {
        document.getElementById("cloceModalType").click();
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Nombre de la Ips es obligatorio",
        });
        return;
    }

    return new Promise(() => {

        const data = {
            nameTypeIps: nameTypeIps,
        }

        const requestOptions = {
            method: 'POST',
            headers: {
                'Content-type': 'application/json'
            },
            body: JSON.stringify(data)
        }

        const url = '../../../controller/ips/saveTypeIpsController.php';

        fetch(url, requestOptions)
            .then(response => response.text())
            .then(text => {
                let jsonResponse;
                try {
                    jsonResponse = JSON.parse(text);
                } catch (e) {
                    console.error("No es un JSON válido:", e);
                    return;
                }
                console.log("jsonResponse.list.status -> " + jsonResponse.list.status);
                if (jsonResponse.list.status == "0") {
                    document.getElementById("cloceModalType").click();
                    Swal.fire({
                        title: "¡Registrado exitosamente!",
                        icon: "success",
                        draggable: true
                    }).then(() => {
                        window.location.reload();
                    });
                    return;
                }
                else if (jsonResponse.list.status == "1") {

                    document.getElementById("cloceModalType").click();
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: jsonResponse.list.message,
                    });
                } else {
                    console.error("Error: " + jsonResponse.list.message);
                    return
                }
            })
            .catch(function (error) {
                alert(error.message);
                console.log(error);
            });
    });
}

function saveIps() {

    let nameIpsNew = document.querySelector("#nameIpsNew").value;
    let nit = document.querySelector("#nit").value;
    let direction = document.querySelector("#direction").value;
    let phone = document.querySelector("#phone").value;
    let mail = document.querySelector("#mail").value;
    let typeIps = document.querySelector("#typeIps").value;


    // Validar que ningún campo esté vacío
    if (nameIpsNew === "" || nit === "" || direction === "" || phone === "" || mail === "" || typeIps === "") {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Todos los campos son obligatorios",
            customClass: {
                container: 'my-swal-container'
            }
        });
        return;
    }

    if (!/^\d+$/.test(phone)) {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "El teléfono debe contener solo números",
            customClass: {
                container: 'my-swal-container'
            }
        });
        return;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(mail)) {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Por favor, ingrese un correo electrónico válido",
            customClass: {
                container: 'my-swal-container'
            }
        });
        return;
    }

    return new Promise(() => {

        const data = {
            nameIps: nameIpsNew,
            nitIps: nit,
            directionIps: direction,
            phoneIps: phone,
            mailIps: mail,
            typeIps: typeIps
        }

        const requestOptions = {
            method: 'POST',
            headers: {
                'Content-type': 'application/json'
            },
            body: JSON.stringify(data)
        }

        const url = '../../../controller/ips/saveIpsController.php';

        fetch(url, requestOptions)
            .then(response => response.text())
            .then(text => {
                let jsonResponse;
                try {
                    jsonResponse = JSON.parse(text);
                } catch (e) {
                    console.error("No es un JSON válido:", e);
                    return;
                }
                if (jsonResponse.list.status == "0") {
                    Swal.fire({
                        title: "¡Registrado exitosamente!",
                        icon: "success",
                        draggable: true,
                        customClass: {
                            container: 'my-swal-container'
                        }
                    }).then(() => {
                        window.location.reload();
                    });
                } else if (jsonResponse.list.status == "1") {
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: "¡La ips ya esta registrada con los mismos datos!",
                        draggable: true,
                        customClass: {
                            container: 'my-swal-container'
                        }
                    });
                } else {
                    console.error("Error: ", jsonResponse.list.message);
                    console.log(JSON.stringify(jsonResponse, null, 2));
                }
            })
            .catch(function (error) {
                alert(error.message);
                console.log(error);
            });
    });
}


document.addEventListener("DOMContentLoaded", function () {

    $('#selectIps').select2({
        dropdownParent: $('.card-body'),
        dropdownPosition: 'below',
        dropdownAutoWidth: true,
        width: '100%'
    }).on('select2:open', function () {
        // Forzar posición hacia abajo
        setTimeout(function () {
            const dropdown = document.querySelector('.select2-container--open');
            if (dropdown) {
                dropdown.classList.remove('select2-container--above');
                dropdown.classList.add('select2-container--below');

                // Ajustar posición del dropdown
                const dropdownEl = dropdown.querySelector('.select2-dropdown');
                if (dropdownEl) {
                    dropdownEl.style.top = 'auto';
                    dropdownEl.style.bottom = 'auto';
                }
            }
        }, 1);
    });

    document.getElementById("selectIps") ? getIps(): "";
    document.getElementById("typeIps") ? getTypeIps() : "";
    
});