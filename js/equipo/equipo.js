function getNombresEquipo(idElement, name, ipsGet) {

    return new Promise(() => {
        const data = {
            name: name,
            ipsGet: ipsGet,
        }

        const requestOptions = {
            method: 'POST',
            headers: {
                'Content-type': 'application/json'
            },
            body: JSON.stringify(data)
        }

        const url = '../../../controller/equipo/getNombresEquipoController.php';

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
                    const select = document.getElementById(idElement);
                    jsonResponse.list.equipos.forEach(equipo => {
                        const option = document.createElement("option");
                        option.value = equipo.ID;
                        option.textContent = equipo.NOMBRE;
                        select.appendChild(option);
                    });

                    $('#nombreEquipo').select2({
                        dropdownParent: $('#addEquipo .modal-content'),
                        dropdownPosition: 'below',
                        placeholder: 'Seleccionar equipo',
                        allowClear: true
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

function saveEquipo() {

    let codeEquipo = document.querySelector("#nombreEquipo").value;
    let marca = document.querySelector("#marca").value;
    let modelo = document.querySelector("#modelo").value;
    let serie = document.querySelector("#serie").value;
    let peso = document.querySelector("#peso").value;
    let presion = document.querySelector("#presion").value;
    let velocidad = document.querySelector("#velocidad").value;
    let vatios = document.querySelector("#vatios").value;
    let frecuencia = document.querySelector("#frecuencia").value;
    let clasificacion = document.querySelector("#clasificacion").value;
    let registroInvima = document.querySelector("#registroInvima").value;
    let claseIce = document.querySelector("#claseIce").value;
    let conexionOtroEquipo = document.querySelector("#conexionOtroEquipo").value;
    let accesorios = document.querySelector("#accesorios").value;
    let voltaje = document.querySelector("#voltaje").value;
    let corriente = document.querySelector("#corriente").value;
    let temperatura = document.querySelector("#temperatura").value;
    let radiacion = document.querySelector("#radiacion").value;
    var ips = document.querySelector("#idIps").value.trim();

    return new Promise(() => {
        const data = {
            codeEquipo: codeEquipo,
            marca: marca,
            modelo: modelo,
            serie: serie,
            peso: peso,
            presion: presion,
            velocidad: velocidad,
            vatios: vatios,
            frecuencia: frecuencia,
            clasificacion: clasificacion,
            registroInvima: registroInvima,
            claseIce: claseIce,
            conexionOtroEquipo: conexionOtroEquipo,
            accesorios: accesorios,
            voltaje: voltaje,
            corriente: corriente,
            temperatura: temperatura,
            radiacion: radiacion,
            ips: ips
        }

        const requestOptions = {
            method: 'POST',
            headers: {
                'Content-type': 'application/json'
            },
            body: JSON.stringify(data)
        }

        const url = '../../../controller/equipo/saveEquipoController.php';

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
                    document.getElementById("closeModalEquipo").click();
                    Swal.fire({
                        title: "¡Equipo registrado exitosamente!",
                        icon: "success",
                        draggable: true,
                        customClass: {
                            container: 'my-swal-container'
                        }
                    }).then(() => {
                        resetForm();
                        // Opcional: recargar la página o actualizar lista
                        window.location.reload();
                    });
                } else if (jsonResponse.list.status == "1") {
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: jsonResponse.list.message,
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

function resetForm() {
    document.getElementById("addEquipoForm").reset();
    $('#nombreEquipo').val(null).trigger('change');
}

function saveLocation() {
    let location = document.querySelector("#locationF").value.trim();
    let idIps = document.querySelector("#idIps").value.trim();

    if (location === "") {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "La ubicación es obligatoria!",
            customClass: {
                container: 'my-swal-container'
            }
        });
        return;
    }

    return new Promise((resolve, reject) => {
        const data = {
            location: location,
            idIps: idIps
        }

        const requestOptions = {
            method: 'POST',
            headers: {
                'Content-type': 'application/json'
            },
            body: JSON.stringify(data)
        }

        const url = '../../../controller/equipo/saveLocationController.php';

        fetch(url, requestOptions)
            .then(response => response.text())
            .then(text => {
                let jsonResponse;
                try {
                    jsonResponse = JSON.parse(text);
                } catch (e) {
                    console.error("No es un JSON válido:", e);
                    reject(e);
                    return;
                }
                if (jsonResponse.status == "0") {
                    Swal.fire({
                        title: "¡Ubicación registrado exitosamente!",
                        icon: "success",
                        draggable: true,
                        customClass: {
                            container: 'my-swal-container'
                        }
                    }).then(() => {
                        window.window.location.reload();
                        resolve(jsonResponse);
                    });
                } else if (jsonResponse.status == "1") {
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: jsonResponse.message,
                        draggable: true,
                        customClass: {
                            container: 'my-swal-container'
                        }
                    });
                    reject(jsonResponse);
                } else {
                    console.error("Error: ", jsonResponse.message);
                    console.log(JSON.stringify(jsonResponse, null, 2));
                    reject(jsonResponse);
                }
            })
            .catch(function (error) {
                alert(error.message);
                console.log(error);
                reject(error);
            });
    });
}

function saveNameEquipo() {

    let nameEquipo = document.querySelector("#nameTypeIps").value.trim();
    var ips = document.querySelector("#idIps").value.trim();

    if (nameEquipo === "") {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "El nombre del equipo es obligatorio",
            customClass: {
                container: 'my-swal-container'
            }
        });
        return;
    }

    return new Promise(() => {
        const data = {
            nameEquipo: nameEquipo,
            ips: ips,
        }

        const requestOptions = {
            method: 'POST',
            headers: {
                'Content-type': 'application/json'
            },
            body: JSON.stringify(data)
        }

        const url = '../../../controller/equipo/saveNameEquipoController.php';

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
                    document.getElementById("cloceModalType").click();
                    Swal.fire({
                        title: "¡Nombre de equipo registrado exitosamente!",
                        icon: "success",
                        draggable: true,
                        customClass: {
                            container: 'my-swal-container'
                        }
                    }).then(() => {
                        resetNameEquipoForm();
                        // Opcional: recargar la página o actualizar lista
                        window.location.reload();
                    });
                } else if (jsonResponse.status == "1") {
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: jsonResponse.message,
                        draggable: true,
                        customClass: {
                            container: 'my-swal-container'
                        }
                    });
                } else {
                    console.error("Error: ", jsonResponse.message);
                    console.log(JSON.stringify(jsonResponse, null, 2));
                }
            })
            .catch(function (error) {
                alert(error.message);
                console.log(error);
            });
    });
}

function resetNameEquipoForm() {
    document.getElementById("addNewCCForm").reset();
}

function saveFabricante() {
    let nombre = document.querySelector("#nombreFabricante").value.trim();
    let direccion = document.querySelector("#direccionFabricante").value.trim();
    let telefono = document.querySelector("#telefonoFabricante").value.trim();
    let web = document.querySelector("#webFabricante").value.trim();
    let email = document.querySelector("#emailFabricante").value.trim();
    var ips = document.querySelector("#idIps").value.trim();

    // Validaciones
    //if (nombre === "" || direccion === "" || telefono === "" || email === "") {
    //    Swal.fire({
    //        icon: "error",
    //        title: "Oops...",
    //        text: "Los campos Nombre, Dirección, Teléfono y Email son obligatorios",
    //        customClass: {
    //            container: 'my-swal-container'
    //        }
    //    });
    //    return;
    //}

    if (!/^\d+$/.test(telefono)) {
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

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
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
            nombre: nombre,
            direccion: direccion,
            telefono: telefono,
            web: web,
            email: email,
            ips: ips
        }

        const requestOptions = {
            method: 'POST',
            headers: {
                'Content-type': 'application/json'
            },
            body: JSON.stringify(data)
        }

        const url = '../../../controller/equipo/saveFabricanteController.php';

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
                    document.getElementById("closeModalFabricante").click();
                    Swal.fire({
                        title: "¡Fabricante registrado exitosamente!",
                        icon: "success",
                        draggable: true,
                        customClass: {
                            container: 'my-swal-container'
                        }
                    }).then(() => {
                        resetFabricanteForm();
                        window.location.reload();
                    });
                } else if (jsonResponse.status == "1") {
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: jsonResponse.message,
                        draggable: true,
                        customClass: {
                            container: 'my-swal-container'
                        }
                    });
                } else {
                    console.error("Error: ", jsonResponse.message);
                    console.log(JSON.stringify(jsonResponse, null, 2));
                }
            })
            .catch(function (error) {
                alert(error.message);
                console.log(error);
            });
    });
}

function resetFabricanteForm() {
    document.getElementById("addFabricanteForm").reset();
}

function saveVendedor() {
    let nombreV = document.querySelector("#vendedorNombre").value.trim();
    let direccionV = document.querySelector("#vendedorDireccion").value.trim();
    let telefonoV = document.querySelector("#vendedorTelefono").value.trim();
    let webV = document.querySelector("#vendedorWeb").value.trim();
    let emailV = document.querySelector("#vendedorEmail").value.trim();
    var idIps = document.querySelector("#idIps").value.trim();

    // Validaciones
    //if (nombreV === "" || direccionV === "" || telefonoV === "" || emailV === "") {
    //    Swal.fire({
    //        icon: "error",
    //        title: "Oops...",
    //        text: "Los campos Nombre, Dirección, Teléfono y Email son obligatorios",
    //        customClass: {
    //            container: 'my-swal-container'
    //        }
    //    });
    //    return;
    //}

    if (!/^\d+$/.test(telefonoV)) {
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

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailV)) {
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

    return new Promise((resolve, reject) => {
        const vendedorData = {
            nombre: nombreV,
            direccion: direccionV,
            telefono: telefonoV,
            web: webV,
            email: emailV,
            idIps: idIps
        };

        const requestOptions = {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(vendedorData)
        };

        fetch('../../../controller/equipo/saveVendedorController.php', requestOptions)
            .then(response => response.text())
            .then(text => {
                let jsonResponse;
                try {
                    jsonResponse = JSON.parse(text);
                } catch (e) {
                    console.error("No es un JSON válido:", e);
                    reject(e);
                    return;
                }
                if (jsonResponse.status == "0") {
                    Swal.fire({
                        title: "¡Vendedor registrado exitosamente!",
                        icon: "success",
                        draggable: true,
                        customClass: {
                            container: 'my-swal-container'
                        }
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: jsonResponse.message,
                        draggable: true,
                        customClass: {
                            container: 'my-swal-container'
                        }
                    });
                    reject(new Error(jsonResponse));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error al guardar el vendedor',
                    customClass: {
                        container: 'my-swal-container'
                    }
                });
                reject(error);
            });
    });
}

function saveHojaVida() {

    return new Promise((resolve, reject) => {
        // Capturar todos los valores del formulario
        let nombreEquipo = document.querySelector("#nombre_equipoF").value;
        let inventario = document.querySelector("#inventario").value;
        let fabricante = document.querySelector("#fabricante").value;
        let unidadFuncional = document.querySelector("#location").value;
        let servicio = document.querySelector("#servicio").value;
        let fechaCompra = document.querySelector("#fecha_compra").value;
        let fechaInstalacion = document.querySelector("#fecha_instalacion").value;
        let costoAdquisicion = document.querySelector("#costo_adquisicion").value;
        let vendedor = document.querySelector("#vendedor").value;
        let garantia = document.querySelector("#garantia").value;
        let vencimientoGarantia = document.querySelector("#vencimiento_garantia").value;
        let manuales = document.querySelector("#manuales").value;
        let otros = document.querySelector("#otros").value;
        let repuestosStock = document.querySelector("#repuestos_stock").value;
        var idIps = document.querySelector("#idIps").value;

        // Validaciones básicas
        if (!nombreEquipo) {
            Swal.fire({
                icon: 'warning',
                title: 'Campo requerido',
                text: 'Por favor selecciona el nombre del equipo'
            });
            reject('Campo nombre equipo requerido');
            return;
        }

        /*
        if (!fabricante) {
            Swal.fire({
                icon: 'warning',
                title: 'Campo requerido',
                text: 'Por favor selecciona el fabricante'
            });
            reject('Campo fabricante requerido');
            return;
        }

        if (!unidadFuncional) {
            Swal.fire({
                icon: 'warning',
                title: 'Campo requerido',
                text: 'Por favor selecciona la unidad funcional'
            });
            reject('Campo unidad funcional requerido');
            return;
        }

        if (!vendedor) {
            Swal.fire({
                icon: 'warning',
                title: 'Campo requerido',
                text: 'Por favor selecciona el vendedor'
            });
            reject('Campo vendedor requerido');
            return;
        }

        // Validar fechas
        if (!fechaCompra || !fechaInstalacion || !vencimientoGarantia) {
            Swal.fire({
                icon: 'warning',
                title: 'Campos requeridos',
                text: 'Por favor completa todas las fechas'
            });
            reject('Fechas requeridas');
            return;
        }

        if (!costoAdquisicion || costoAdquisicion <= 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Campo requerido',
                text: 'Por favor ingresa un costo de adquisición válido'
            });
            reject('Costo de adquisición inválido');
            return;
        }


        if (manuales === "") {
            Swal.fire({
                icon: 'warning',
                title: 'Campo requerido',
                text: 'Por favor ingresa el campo manuales!'
            });
            reject('El campo manuales es requerido');
            return;
        }

        if (otros === "") {
            Swal.fire({
                icon: 'warning',
                title: 'Campo requerido',
                text: 'Por favor ingresa el campo otros!'
            });
            reject('El campo otros es requerido');
            return;
        }

        if (repuestosStock === "") {
            Swal.fire({
                icon: 'warning',
                title: 'Campo requerido',
                text: 'Por favor ingresa el campo repuestosStock!'
            });
            reject('El campo repuestosStock es requerido');
            return;
        }

        const data = {
            nombreEquipo: nombreEquipo,
            inventario: inventario,
            fabricante: fabricante,
            unidadFuncional: unidadFuncional,
            servicio: servicio,
            fechaCompra: fechaCompra,
            fechaInstalacion: fechaInstalacion,
            costoAdquisicion: costoAdquisicion,
            vendedor: vendedor,
            garantia: garantia,
            vencimientoGarantia: vencimientoGarantia,
            manuales: manuales,
            otros: otros,
            repuestosStock: repuestosStock,
            idIps: idIps
        };

        const requestOptions = {
            method: 'POST',
            headers: {
                'Content-type': 'application/json'
            },
            body: JSON.stringify(data)
        };

        */
        const url = '../../../controller/equipo/saveHojaVidaController.php';

        fetch(url, requestOptions)
            .then(response => response.text())
            .then(text => {
                let jsonResponse;
                try {
                    jsonResponse = JSON.parse(text);
                } catch (e) {
                    console.error("No es un JSON válido:", e);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error en la respuesta del servidor'
                    });
                    reject('Error en respuesta del servidor');
                    return;
                }

                if (jsonResponse.status == "0") {
                    Swal.fire({
                        icon: 'success',
                        title: 'Éxito',
                        text: jsonResponse.message
                    }).then(() => {
                        window.window.location.reload();
                        resolve(jsonResponse);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: jsonResponse.message
                    });
                    reject(jsonResponse.message);
                }
            })
            .catch(function (error) {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error de conexión: ' + error.message
                });
                reject(error);
            });
    });
}

// Función para guardar tipo de funcionario
function saveTypeFuncionario() {
    // Capturar valores del formulario
    var typeFuncionario = document.getElementById('typeFuncionarios').value;
    var idIps = document.getElementById('idIps').value;

    // Validaciones
    if (typeFuncionario == "") {
        Swal.fire({
            title: 'Error',
            text: 'Por favor selecciona un tipo de funcionario',
            icon: 'error',
            draggable: true,
            customClass: {
                container: 'my-swal-container'
            }
        });
        return;
    }

    if (idIps == "") {
        Swal.fire({
            title: 'Error',
            text: 'Por favor selecciona una IPS',
            icon: 'error',
            draggable: true,
            customClass: {
                container: 'my-swal-container'
            }
        });
        return;
    }

    // Preparar datos para enviar
    const data = {
        typeFuncionario: typeFuncionario,
        idIps: idIps
    };

    // Realizar petición fetch
    fetch('../../../controller/equipo/saveTypeFuncionarioController.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Error en la respuesta del servidor');
            }
            return response.json();
        })
        .then(data => {
            if (data.status == 0) {
                Swal.fire({
                    title: 'Éxito',
                    text: data.message,
                    icon: 'success',
                    draggable: true,
                    customClass: {
                        container: 'my-swal-container'
                    }
                }).then(() => {
                    resetFabricanteForm();
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message,
                    icon: 'error',
                    draggable: true,
                    customClass: {
                        container: 'my-swal-container'
                    }
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                title: 'Error',
                text: 'Error de conexión con el servidor',
                icon: 'error',
                draggable: true,
                customClass: {
                    container: 'my-swal-container'
                }
            });
        });
}

function getTypeFuncionario(idIps) {
    return new Promise((resolve, reject) => {
        const requestOptions = {
            method: 'POST',
            headers: {
                'Content-type': 'application/json'
            },
            body: JSON.stringify({
                idIps: idIps
            })
        };

        const url = '../../../controller/equipo/getTypeFuncionarioController.php';

        fetch(url, requestOptions)
            .then(response => response.text())
            .then(text => {
                let jsonResponse;
                try {
                    jsonResponse = JSON.parse(text);
                } catch (e) {
                    console.error('Error parsing JSON:', text);
                    reject('Error en la respuesta del servidor');
                    return;
                }

                if (jsonResponse.status == '0' && jsonResponse.list.status == "0") {
                    const selectElement = $('#selectTypeFuncionario');
                    if (selectElement.length) {
                        // Limpiar opciones existentes
                        selectElement.empty();
                        selectElement.append('<option value="">Seleccionar Tipo de Funcionario</option>');

                        // Agregar nuevas opciones
                        jsonResponse.list.tipos.forEach(tipo => {
                            selectElement.append(new Option(tipo.NOMBRE, tipo.ID));
                        });

                        // Refrescar Select2
                        selectElement.trigger('change');
                    }
                    resolve(jsonResponse.list.tipos);
                } else {
                    console.log('No hay tipos de funcionario disponibles para esta IPS');
                    const selectElement = $('#selectTypeFuncionario');
                    if (selectElement.length) {
                        selectElement.empty();
                        selectElement.append('<option value="">No hay tipos disponibles</option>');
                        selectElement.trigger('change');
                    }
                    resolve([]);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                reject(error);
            });
    });
}

// Función para cargar tipos cuando cambie la IPS
function onIpsChange(idIps) {
    if (idIps) {
        getTypeFuncionario(idIps)
            .then(tipos => {
                console.log('Tipos de funcionario cargados:', tipos);
            })
            .catch(error => {
                console.error('Error cargando tipos de funcionario:', error);
            });
    } else {
        // Limpiar select si no hay IPS seleccionada
        const selectElement = document.getElementById('selectTypeFuncionario');
        if (selectElement) {
            selectElement.innerHTML = '<option value="">Seleccionar Tipo de Funcionario</option>';
            if (typeof $.fn.select2 !== 'undefined') {
                $('#selectTypeFuncionario').select2();
            }
        }
    }
}

// Función para auto-completar usuario y contraseña con la cédula
function autoCompleteUserData() {
    const cedula = document.getElementById('cedulaUsuario').value;
    document.getElementById('usuarioLogin').value = cedula;
    // La contraseña se mantiene como asteriscos visualmente pero será la cédula
}

// Función para guardar nuevo usuario
function saveNuevoUsuario() {
    const form = document.getElementById('formNuevoUsuario');
    const formData = new FormData();

    // Obtener todos los valores del formulario
    const cedula = document.getElementById('cedulaUsuario').value;
    const primerNombre = document.getElementById('nombreUsuario').value;
    const segundoNombre = document.getElementById('segundoNombre').value;
    const primerApellido = document.getElementById('primerApellido').value;
    const segundoApellido = document.getElementById('segundoApellido').value;
    const telefono = document.getElementById('telefonoUsuario').value;
    const celular = document.getElementById('numeroCelular').value;
    const direccion = document.getElementById('direccionUsuario').value;
    const tipoFuncionario = document.getElementById('selectTypeFuncionario').value;
    const fechaNacimiento = document.getElementById('fechaNacimiento').value;
    var ips = document.getElementById('idIps').value;


    // Validaciones
    if (!cedula || !tipoFuncionario) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Por favor complete todos los campos obligatorios (cédula, tipo de funcionario)',
            draggable: true,
            customClass: {
                container: 'my-swal-container'
            }
        });
        return;
    }

    // Agregar datos al FormData
    formData.append('cedula', cedula);
    formData.append('primerNombre', primerNombre);
    formData.append('segundoNombre', segundoNombre);
    formData.append('primerApellido', primerApellido);
    formData.append('segundoApellido', segundoApellido);
    formData.append('telefono', telefono);
    formData.append('celular', celular);
    formData.append('direccion', direccion);
    formData.append('tipoFuncionario', tipoFuncionario);
    formData.append('ips', ips); // Cambiar por el usuario actual del sistema

    // Realizar petición AJAX
    fetch('../../../controller/funcionario/saveUsuarioController.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.status === 0) {
                Swal.fire({
                    icon: 'success',
                    title: 'Éxito',
                    text: data.message,
                    draggable: true,
                    customClass: {
                        container: 'my-swal-container'
                    }
                }).then(() => {
                    // Limpiar formulario y cerrar modal
                    form.reset();
                    $('#modalNuevoUsuario').modal('hide');
                    window.location.reload();
                    // Opcional: recargar lista de usuarios si existe
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message,
                    draggable: true,
                    customClass: {
                        container: 'my-swal-container'
                    }
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error de conexión con el servidor',
                draggable: true,
                customClass: {
                    container: 'my-swal-container'
                }
            });
        });
}

// Función para obtener datos del equipo por nombre
function getByNameEquipo(nombreEquipo) {
    return new Promise((resolve, reject) => {
        const requestOptions = {
            method: 'POST',
            headers: {
                'Content-type': 'application/json'
            },
            body: JSON.stringify({
                nombreEquipo: nombreEquipo
            })
        };

        const url = '../../../controller/equipo/getByNameEquipoController.php';

        fetch(url, requestOptions)
            .then(response => response.text())
            .then(text => {
                let jsonResponse;
                try {
                    jsonResponse = JSON.parse(text);
                } catch (e) {
                    console.error('Error parsing JSON:', text);
                    reject('Error en la respuesta del servidor');
                    return;
                }

                if (jsonResponse.status === '0' && jsonResponse.list.status === 0) {
                    // Auto completar formulario con los datos
                    autoCompletarFormularioEquipo(jsonResponse.list.equipos[0]);
                    resolve(jsonResponse);
                } else if (jsonResponse.list.status === 1) {
                    // No se encontraron registros, no hacer nada
                    console.log('No se encontraron registros para el equipo:', nombreEquipo);
                    resolve(jsonResponse);
                } else {
                    reject('Error en la consulta: ' + jsonResponse.list.message);
                }
            })
            .catch(error => {
                console.error('Error en la petición:', error);
                reject(error);
            });
    });
}

// Función para autocompletar el formulario con los datos del equipo
function autoCompletarFormularioEquipo(equipoData) {
    // Mapear los campos del procedimiento a los campos del formulario

    if (equipoData.ES_THRE_DETALLE5) {
        const campo5 = document.getElementById('peso');
        if (campo5) campo5.value = equipoData.ES_THRE_DETALLE5;
    }

    if (equipoData.ES_THRE_DETALLE6) {
        const campo6 = document.getElementById('presion');
        if (campo6) campo6.value = equipoData.ES_THRE_DETALLE6;
    }

    if (equipoData.ES_THRE_DETALLE7) {
        const campo7 = document.getElementById('velocidad');
        if (campo7) campo7.value = equipoData.ES_THRE_DETALLE7;
    }

    if (equipoData.ES_THRE_DETALLE8) {
        const campo8 = document.getElementById('vatios');
        if (campo8) campo8.value = equipoData.ES_THRE_DETALLE8;
    }

    if (equipoData.ES_THRE_DETALLE9) {
        const campo9 = document.getElementById('frecuencia');
        if (campo9) campo9.value = equipoData.ES_THRE_DETALLE9;
    }

    if (equipoData.ES_THRE_DETALLE10) {
        const campo10 = document.getElementById('clasificacion');
        if (campo10) campo10.value = equipoData.ES_THRE_DETALLE10;
    }

    if (equipoData.ES_THRE_DETALLE11) {
        const campo11 = document.getElementById('registroInvima');
        if (campo11) campo11.value = equipoData.ES_THRE_DETALLE11;
    }

    if (equipoData.ES_THRE_DETALLE12) {
        const campo12 = document.getElementById('claseIce');
        if (campo12) campo12.value = equipoData.ES_THRE_DETALLE12;
    }

    if (equipoData.ES_THRE_DETALLE13) {
        const campo13 = document.getElementById('conexionOtroEquipo');
        if (campo13) campo13.value = equipoData.ES_THRE_DETALLE13;
    }

    if (equipoData.ES_THRE_DETALLE14) {
        const campo14 = document.getElementById('accesorios');
        if (campo14) campo14.value = equipoData.ES_THRE_DETALLE14;
    }

    if (equipoData.ES_THRE_DETALLE15) {
        const campo15 = document.getElementById('voltaje');
        if (campo15) campo15.value = equipoData.ES_THRE_DETALLE15;
    }

    if (equipoData.ES_THRE_DETALLE16) {
        const campo16 = document.getElementById('corriente');
        if (campo16) campo16.value = equipoData.ES_THRE_DETALLE16;
    }

    if (equipoData.ES_THRE_DETALLE17) {
        const campo17 = document.getElementById('temperatura');
        if (campo17) campo17.value = equipoData.ES_THRE_DETALLE17;
    }

    if (equipoData.ES_THRE_DETALLE18) {
        const campo18 = document.getElementById('radiacion');
        if (campo18) campo18.value = equipoData.ES_THRE_DETALLE18;
    }

    console.log('Formulario autocompletado con datos del equipo:', equipoData.ES_THRE_DETALLE1);
}




// Event listener para el botón de guardar
document.addEventListener("DOMContentLoaded", function () {


    // Configurar event listeners cuando se abra el modal addEquipo
    $('#addEquipo').on('shown.bs.modal', function () {
        // Remover event listeners previos para evitar duplicados
        $('#nombreEquipo').off('change.select2.getByName');
        
        // Registrar el event listener DESPUÉS de que el modal esté completamente abierto
        $('#nombreEquipo').on('change.select2.getByName', function (e) {
            const nombreSeleccionado = $(this).find('option:selected').text();
        
            if (nombreSeleccionado && nombreSeleccionado.trim() !== '' && nombreSeleccionado !== 'Seleccionar equipo') {
                getByNameEquipo(nombreSeleccionado)
                    .then(response => {
                        console.log('Datos del equipo obtenidos exitosamente');
                    })
                    .catch(error => {
                        console.error('Error al obtener datos del equipo:', error);
                    });
            }
        });
        
    });

    // Event listener para el botón de guardar
    const btnAgregarUsuario = document.getElementById('btnAgregarUsuario');
    if (btnAgregarUsuario) {
        btnAgregarUsuario.addEventListener('click', saveNuevoUsuario);
    }

    // Auto-completar usuario cuando cambie la cédula
    const cedulaInput = document.getElementById('cedulaUsuario');
    if (cedulaInput) {
        cedulaInput.addEventListener('input', autoCompleteUserData);
    }

    var ipsGet = document.querySelector("#idIps").value.trim();
    getNombresEquipo("nombreEquipo", "EQUIPO-NAME", ipsGet);
    getNombresEquipo("nombre_equipoF", "EQUIPO-NAME", ipsGet);
    getNombresEquipo("fabricante", "FABRICANTE", ipsGet);
    getNombresEquipo("vendedor", "VENDEDOR", ipsGet);
    getNombresEquipo("location", "LOCATION", ipsGet);


    // Inicializar select2 cuando se abra el modal que contiene selectTypeFuncionario
    $('#modalNuevoUsuario').on('shown.bs.modal', function () {
        if (!$('#selectTypeFuncionario').hasClass('select2-hidden-accessible')) {
            $('#selectTypeFuncionario').select2({
                dropdownParent: $('#modalNuevoUsuario .modal-content'),
                placeholder: 'Seleccionar Tipo de Funcionario',
                allowClear: true,
                width: '100%'
            });
        }

        // Cargar tipos de funcionario si hay una IPS seleccionada
        if (ipsGet) {
            getTypeFuncionario(ipsGet);
        }
    });

    // Limpiar el formulario cuando se cierre el modal
    $('#addEquipo').on('hidden.bs.modal', function () {
        resetForm();
    });

    const Toast = Swal.mixin({
        customClass: {
            container: 'my-swal-container'
        },
        didOpen: () => {
            const swalContainer = document.querySelector('.swal2-container');
            if (swalContainer) {
                swalContainer.style.zIndex = '9999';
            }
        }
    });

    // Inicializar todos los select2 EXCEPTO selectTypeFuncionario
    $('#nombre_equipo').select2({
        placeholder: 'Seleccionar equipo',
        allowClear: true,
        width: '100%'
    });

    $('#nombre_equipoF').select2({
        placeholder: 'Seleccionar equipo',
        allowClear: true,
        width: '100%'
    });

    $('#fabricante').select2({
        placeholder: 'Seleccionar fabricante',
        allowClear: true,
        width: '100%'
    });

    $('#unidad_funcional').select2({
        placeholder: 'Seleccionar unidad funcional',
        allowClear: true,
        width: '100%'
    });

    $('#vendedor').select2({
        placeholder: 'Seleccionar vendedor',
        allowClear: true,
        width: '100%'
    });

    $('#selectIps').select2({
        placeholder: 'Seleccionar IPS',
        allowClear: true,
        width: '100%'
    });

    // Event listener para cambio de IPS
    $('#selectIps').on('change', function () {
        const idIps = $(this).val();
        onIpsChange(idIps);
    });
});
