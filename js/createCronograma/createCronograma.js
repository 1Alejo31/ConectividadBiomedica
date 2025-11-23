function crearFechas() {
    // Capturar valores de los campos del formulario (corregir el ID del año)
    const anio = document.getElementById('anoCronograma').value; // Cambiar de 'anioCronograma' a 'anoCronograma'
    const enero = document.getElementById('enero').value;
    const febrero = document.getElementById('febrero').value;
    const marzo = document.getElementById('marzo').value;
    const abril = document.getElementById('abril').value;
    const mayo = document.getElementById('mayo').value;
    const junio = document.getElementById('junio').value;
    const julio = document.getElementById('julio').value;
    const agosto = document.getElementById('agosto').value;
    const septiembre = document.getElementById('septiembre').value;
    const octubre = document.getElementById('octubre').value;
    const noviembre = document.getElementById('noviembre').value;
    const diciembre = document.getElementById('diciembre').value;
    var ips = document.getElementById('ips').value;

    // Validar que el año no esté vacío
    if (!anio) {
        Swal.fire({
            icon: 'warning',
            title: 'Campo requerido',
            text: 'Por favor ingrese el año del cronograma'
        });
        return;
    }

    const fechasData = {
        anio: anio,
        enero: enero,
        febrero: febrero,
        marzo: marzo,
        abril: abril,
        mayo: mayo,
        junio: junio,
        julio: julio,
        agosto: agosto,
        septiembre: septiembre,
        octubre: octubre,
        noviembre: noviembre,
        diciembre: diciembre,
        ips: ips
    };

    // Enviar datos al servidor
    fetch('../../../controller/cronograma/saveFechasController.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(fechasData)
    })
        .then(response => response.json())
        .then(data => {
            console.log("Response data:", data);
            if (data.status === 0) {
                $('#addGenerarFecha').modal('hide');

                $('#addGenerarFecha').on('hidden.bs.modal', function () {
                    Swal.fire({
                        icon: 'success',
                        title: 'Éxito',
                        text: data.message,
                        customClass: {
                            container: 'my-swal-container'
                        },
                        zIndex: 9999
                    }).then(() => {
                        window.window.location.reload();
                        resolve(jsonResponse);
                    });

                    // Remover el event listener para evitar múltiples ejecuciones
                    $(this).off('hidden.bs.modal');
                });

            } else if (data.status === '1') {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message,
                    customClass: {
                        container: 'my-swal-container'
                    },
                    zIndex: 9999
                });
            } else {
                // Para errores, mostrar el mensaje sin cerrar el modal
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message,
                    customClass: {
                        container: 'my-swal-container'
                    },
                    zIndex: 9999
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error de conexión con el servidor',
                customClass: {
                    container: 'my-swal-container'
                },
                zIndex: 9999
            });
        });
}

function getNombresEquipo(idElement, name, ipsGet) {
    return new Promise((resolve, reject) => {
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
                    reject(e);
                    return;
                }
                if (jsonResponse.status == "0") {
                    const select = document.getElementById(idElement);
                    // Limpiar opciones existentes excepto la primera
                    select.innerHTML = '<option value="">Seleccionar equipo</option>';

                    jsonResponse.list.equipos.forEach(equipo => {
                        const option = document.createElement("option");
                        option.value = equipo.ID;
                        option.textContent = equipo.NOMBRE;
                        select.appendChild(option);
                    });

                    resolve(jsonResponse);
                } else {
                    console.error("Error: ", jsonResponse.message);
                    reject(jsonResponse.message);
                }
            })
            .catch(function (error) {
                console.log(error);
                reject(error);
            });
    });
}

function getEquiposConHv(idElement, name, ipsGet) {
    return new Promise((resolve, reject) => {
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

        const url = '../../../controller/cronograma/getEquiposConHvController.php';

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
                    const select = document.getElementById(idElement);
                    // Limpiar opciones existentes excepto la primera
                    select.innerHTML = '<option value="">Seleccionar equipo con HV</option>';

                    jsonResponse.list.equipos.forEach(equipo => {
                        const option = document.createElement("option");
                        option.value = equipo.ID;
                        option.textContent = equipo.NOMBRE;
                        select.appendChild(option);
                    });

                    resolve(jsonResponse);
                } else {
                    console.error("Error: ", jsonResponse.message);
                    reject(jsonResponse.message);
                }
            })
            .catch(function (error) {
                console.log(error);
                reject(error);
            });
    });
}

function getFechasCronograma(idElement, ipsGet) {
    return new Promise((resolve, reject) => {
        const data = {
            ipsGet: ipsGet,
        }

        const requestOptions = {
            method: 'POST',
            headers: {
                'Content-type': 'application/json'
            },
            body: JSON.stringify(data)
        }

        const url = '../../../controller/cronograma/getFechasCronogramaController.php';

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
                    const select = document.getElementById(idElement);
                    // Limpiar opciones existentes excepto la primera
                    select.innerHTML = '<option value="">Seleccionar año</option>';

                    jsonResponse.list.fechas.forEach(fecha => {
                        const option = document.createElement("option");
                        option.value = fecha.ID;
                        option.textContent = fecha.ANIO;
                        select.appendChild(option);
                    });

                    resolve(jsonResponse);
                } else {
                    console.error("Error: ", jsonResponse.message);
                    reject(jsonResponse.message);
                }
            })
            .catch(function (error) {
                console.log(error);
                reject(error);
            });
    });
}

function getProcedimientos(idElement, ipsGet) {
    return new Promise((resolve, reject) => {
        const data = {
            ipsGet: ipsGet,
        }

        const requestOptions = {
            method: 'POST',
            headers: {
                'Content-type': 'application/json'
            },
            body: JSON.stringify(data)
        }

        const url = '../../../controller/procedimiento/getProcedimientosController.php';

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
                    const select = document.getElementById(idElement);
                    // Limpiar opciones existentes excepto la primera
                    select.innerHTML = '<option value="">Seleccionar procedimiento</option>';

                    jsonResponse.list.procedimientos.forEach(procedimiento => {
                        const option = document.createElement("option");
                        option.value = procedimiento.ID;
                        option.textContent = procedimiento.PROCEDIMIENTO;
                        select.appendChild(option);
                    });

                    resolve(jsonResponse);
                } else {
                    console.error("Error: ", jsonResponse.message);
                    reject(jsonResponse.message);
                }
            })
            .catch(function (error) {
                console.log(error);
                reject(error);
            });
    });
}

// Nueva función para obtener procedimientos genéricos
function getProcedimientosGenericos() {
    return new Promise((resolve, reject) => {
        const requestOptions = {
            method: 'POST',
            headers: {
                'Content-type': 'application/json'
            },
            body: JSON.stringify({})
        }

        const url = '../../../controller/procedimiento/getProcedimientoGenericoController.php';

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
                    resolve(jsonResponse);
                } else {
                    console.error("Error: ", jsonResponse.message);
                    reject(jsonResponse.message);
                }
            })
            .catch(function (error) {
                console.log(error);
                reject(error);
            });
    });
}

// Función modificada para agregar procedimientos genéricos a un select específico
function agregarProcedimientosGenericos(idElement) {
    return new Promise((resolve, reject) => {
        getProcedimientosGenericos()
            .then(response => {
                const select = document.getElementById(idElement);
                if (!select) {
                    reject(`Elemento ${idElement} no encontrado`);
                    return;
                }

                // Agregar los procedimientos genéricos sin limpiar las opciones existentes
                if (response.list && response.list.procedimientos) {
                    response.list.procedimientos.forEach(procedimiento => {
                        const option = document.createElement("option");
                        // Usar ES_THRE_DETALLE1 como valor y texto (ajustar según los campos que necesites)
                        option.value = procedimiento.ES_THRE_DETALLE1;
                        option.textContent = procedimiento.ES_THRE_DETALLE1;
                        option.setAttribute('data-generico', 'true'); // Marcar como procedimiento genérico
                        select.appendChild(option);
                    });
                }
                resolve(response);
            })
            .catch(error => {
                console.error(`Error cargando procedimientos genéricos en ${idElement}:`, error);
                reject(error);
            });
    });
}

// Función actualizada para cargar procedimientos en todos los selects dinámicamente
function cargarProcedimientosEnTodos(ipsGet) {
    // Cargar procedimientos en todos los selects de procedimiento (procedimiento1 a procedimiento10)
    for (let i = 1; i <= 10; i++) {
        const selectId = `procedimiento${i}`;
        const selectElement = document.getElementById(selectId);

        if (selectElement) {
            // Destruir Select2 existente si existe
            if ($(`#${selectId}`).hasClass('select2-hidden-accessible')) {
                $(`#${selectId}`).select2('destroy');
            }

            // Cargar procedimientos normales primero
            getProcedimientos(selectId, ipsGet)
                .then(() => {
                    // Luego agregar procedimientos genéricos
                    return agregarProcedimientosGenericos(selectId);
                })
                .then(() => {
                    // Inicializar Select2 después de cargar todos los datos
                    $(`#${selectId}`).select2({
                        placeholder: 'Seleccionar procedimiento',
                        allowClear: true,
                        width: '100%'
                    });
                })
                .catch(error => {
                    console.error(`Error cargando procedimientos en ${selectId}:`, error);
                    // Aún así inicializar Select2 aunque haya error
                    $(`#${selectId}`).select2({
                        placeholder: 'Seleccionar procedimiento',
                        allowClear: true,
                        width: '100%'
                    });
                });
        }
    }
}

function crearProcedimiento() {
    // Capturar valores de los campos del formulario
    const nombreEquipo = document.getElementById('nombreEquipo').value;
    const procedimiento = document.getElementById('procedimiento').value;
    const ips = document.getElementById('ips').value;

    // Validar campos requeridos
    if (!nombreEquipo) {
        Swal.fire({
            icon: 'warning',
            title: 'Campo requerido',
            text: 'Por favor ingrese el nombre del equipo'
        });
        return;
    }

    if (!procedimiento) {
        Swal.fire({
            icon: 'warning',
            title: 'Campo requerido',
            text: 'Por favor ingrese el procedimiento'
        });
        return;
    }

    if (!ips) {
        Swal.fire({
            icon: 'warning',
            title: 'Campo requerido',
            text: 'Por favor seleccione una IPS'
        });
        return;
    }

    const procedimientoData = {
        nombreEquipo: nombreEquipo,
        procedimiento: procedimiento,
        ips: ips
    };

    // Enviar datos al servidor
    fetch('../../../controller/procedimiento/saveProcedimientoController.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(procedimientoData)
    })
        .then(response => response.json())
        .then(data => {
            console.log("Response data:", data);
            if (data.status === 0) {
                // Cerrar el modal primero
                $('#addGenerarProcedimiento').modal('hide');

                // Esperar a que el modal se cierre completamente
                $('#addGenerarProcedimiento').on('hidden.bs.modal', function () {
                    Swal.fire({
                        icon: 'success',
                        title: 'Éxito',
                        text: data.message,
                        customClass: {
                            container: 'my-swal-container'
                        },
                        zIndex: 9999
                    }).then(() => {
                        window.window.location.reload();
                        resolve(jsonResponse);
                    });

                    // Remover el event listener para evitar múltiples ejecuciones
                    $(this).off('hidden.bs.modal');
                });
            } else {
                // Para errores, mostrar el mensaje sin cerrar el modal
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message,
                    customClass: {
                        container: 'my-swal-container'
                    },
                    zIndex: 9999
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error de conexión con el servidor',
                customClass: {
                    container: 'my-swal-container'
                },
                zIndex: 9999
            });
        });
}

document.addEventListener("DOMContentLoaded", function () {
    var ipsGet = document.querySelector("#ips").value.trim();

    if ($('#equipos_ips').hasClass('select2-hidden-accessible')) {
        $('#equipos_ips').select2('destroy');
    }

    getFechasCronograma('fecha', ipsGet);

    // Cargar equipos con HV y luego inicializar Select2
    getEquiposConHv('equipos_ips', "EQUIPO-NAME", ipsGet)
        .then(() => {
            // Inicializar Select2 después de cargar los datos
            $('#equipos_ips').select2({
                placeholder: 'Seleccionar equipo con HV',
                allowClear: true,
                width: '100%'
            });
        })
        .catch(error => {
            console.error('Error cargando equipos con HV:', error);
        });

    // Inicializar select2 cuando se abra el modal de procedimiento
    $('#addGenerarProcedimiento').on('shown.bs.modal', function () {
        // Destruir select2 existente si existe
        if ($('#nombreEquipo').hasClass('select2-hidden-accessible')) {
            $('#nombreEquipo').select2('destroy');
        }

        // Cargar los datos primero
        getNombresEquipo("nombreEquipo", "EQUIPO-NAME", ipsGet)
            .then(() => {
                // Después de cargar los datos, inicializar select2
                $('#nombreEquipo').select2({
                    dropdownParent: $('#addGenerarProcedimiento .modal-content'),
                    placeholder: 'Seleccionar equipo',
                    allowClear: true,
                    width: '100%'
                });
            })
            .catch(error => {
                console.error('Error cargando equipos:', error);
            });
    });

    // Limpiar select2 cuando se cierre el modal
    $('#addGenerarProcedimiento').on('hidden.bs.modal', function () {
        if ($('#nombreEquipo').hasClass('select2-hidden-accessible')) {
            $('#nombreEquipo').select2('destroy');
        }
    });

    $('#fecha').select2({
        placeholder: 'Seleccionar fecha',
        allowClear: true,
        width: '100%'
    });

    $('#equipos').select2({
        placeholder: 'Seleccionar equipo',
        allowClear: true,
        width: '100%'
    });

    $('#nombreEquipo').select2({
        placeholder: 'Seleccionar equipo',
        allowClear: true,
        width: '100%'
    });

    for (let i = 1; i <= 10; i++) {
        $(`#procedimiento${i}`).select2({
            placeholder: 'Seleccionar procedimiento',
            allowClear: true,
            width: '100%'
        });
    }

    cargarProcedimientosEnTodos(ipsGet);
    for (let i = 1; i <= 10; i++) {
        if ($(`#procedimiento${i}`).hasClass('select2-hidden-accessible')) {
            $(`#procedimiento${i}`).select2('destroy');
        }
    }
});

// Función para guardar procedimientos del cronograma
function guardarCronogramaProcedimientos() {
    // Capturar valores de todos los procedimientos
    const procedimientos = {};

    const fecha = document.getElementById('fecha').value;
    const equipo = document.getElementById('equipos_ips').value;
    const ips = document.getElementById('ips').value;

    // Validar que se haya seleccionado una IPS
    if (!ips) {
        Swal.fire({
            icon: 'warning',
            title: 'Campo requerido',
            text: 'Por favor seleccione una IPS'
        });
        return;
    }

    // Capturar valores de procedimiento1 a procedimiento10
    for (let i = 1; i <= 10; i++) {
        const selectElement = document.getElementById(`procedimiento${i}`);
        if (selectElement) {
            // Si no hay valor seleccionado, usar cadena vacía
            procedimientos[`procedimiento${i}`] = selectElement.value || '';
        } else {
            procedimientos[`procedimiento${i}`] = '';
        }
    }

    // Agregar campos al objeto de datos
    procedimientos.fecha = fecha;
    procedimientos.equipo = equipo;
    procedimientos.ips = ips;

    // Configurar la petición
    const requestOptions = {
        method: 'POST',
        headers: {
            'Content-type': 'application/json'
        },
        body: JSON.stringify(procedimientos)
    };

    const url = '../../../controller/cronograma/saveCronogramaProcedimientosController.php';

    // Mostrar loading
    Swal.fire({
        title: 'Guardando...',
        text: 'Por favor espere mientras se guardan los procedimientos',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Realizar la petición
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
                return;
            }

            if (jsonResponse.status == "0") {
                Swal.fire({
                    icon: 'success',
                    title: 'Éxito',
                    text: jsonResponse.message
                }).then(() => {
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: jsonResponse.message
                });
            }
        })
        .catch(function (error) {
            console.log(error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error de conexión con el servidor'
            });
        });
}

// Función para validar procedimientos antes de guardar
function validarProcedimientos() {
    let procedimientosSeleccionados = 0;

    for (let i = 1; i <= 10; i++) {
        const selectElement = document.getElementById(`procedimiento${i}`);
        if (selectElement && selectElement.value) {
            procedimientosSeleccionados++;
        }
    }

    if (procedimientosSeleccionados === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Sin procedimientos',
            text: 'Debe seleccionar al menos un procedimiento'
        });
        return false;
    }

    return true;
}

// Función principal para guardar con validación
function guardarProcedimientosCronograma() {
    if (validarProcedimientos()) {
        guardarCronogramaProcedimientos();
    }
}

// Función para cargar fechas programadas
function cargarFechasProgramadas() {
    const ips = document.getElementById('ips').value;
    
    if (!ips) {
        Swal.fire({
            icon: 'warning',
            title: 'Campo requerido',
            text: 'Por favor seleccione una IPS'
        });
        return;
    }

    const data = {
        ipsGet: ips
    };

    const requestOptions = {
        method: 'POST',
        headers: {
            'Content-type': 'application/json'
        },
        body: JSON.stringify(data)
    };

    fetch('../../../controller/cronograma/getFechasProgramadasController.php', requestOptions)
        .then(response => response.json())
        .then(data => {
            if (data.status == "0") {
                llenarTablaFechas(data.data);
            } else {
                Swal.fire({
                    icon: 'info',
                    title: 'Sin datos',
                    text: 'No se encontraron fechas programadas para esta IPS'
                });
                // Limpiar la tabla
                if ($.fn.DataTable.isDataTable('#tablaFechasProgramadas')) {
                    $('#tablaFechasProgramadas').DataTable().clear().draw();
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al cargar las fechas programadas'
            });
        });
}

// Función para llenar la tabla con los datos
function llenarTablaFechas(fechas) {
    // Destruir DataTable existente si existe
    if ($.fn.DataTable.isDataTable('#tablaFechasProgramadas')) {
        $('#tablaFechasProgramadas').DataTable().destroy();
    }

    // Limpiar el tbody
    $('#tablaFechasProgramadas tbody').empty();

    // Llenar la tabla con los datos
    fechas.forEach(function(fecha) {
        const fila = `
            <tr>
                <td>${fecha.ANIO}</td>
                <td>${fecha.ENERO}</td>
                <td>${fecha.FEBRERO}</td>
                <td>${fecha.MARZO}</td>
                <td>${fecha.ABRIL}</td>
                <td>${fecha.MAYO}</td>
                <td>${fecha.JUNIO}</td>
                <td>${fecha.JULIO}</td>
                <td>${fecha.AGOSTO}</td>
                <td>${fecha.SEPTIEMBRE}</td>
                <td>${fecha.OCTUBRE}</td>
                <td>${fecha.NOVIEMBRE}</td>
                <td>${fecha.DICIEMBRE}</td>
            </tr>
        `;
        $('#tablaFechasProgramadas tbody').append(fila);
    });

    // Inicializar DataTable
    $('#tablaFechasProgramadas').DataTable({
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
        },
        scrollX: true,
        pageLength: 10,
        order: [[0, 'desc']] // Ordenar por año descendente
    });
}

// Función para verificar si hay fechas y mostrar/ocultar el botón
function verificarFechasExistentes() {
    const ips = document.getElementById('ips').value;
    
    if (!ips) {
        document.getElementById('verFechasBtn').style.display = 'none';
        return;
    }

    const data = {
        ipsGet: ips
    };

    const requestOptions = {
        method: 'POST',
        headers: {
            'Content-type': 'application/json'
        },
        body: JSON.stringify(data)
    };

    fetch('../../../controller/cronograma/getFechasProgramadasController.php', requestOptions)
        .then(response => response.json())
        .then(data => {
            if (data.status == "0" && data.data.length > 0) {
                document.getElementById('verFechasBtn').style.display = 'block';
            } else {
                document.getElementById('verFechasBtn').style.display = 'none';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('verFechasBtn').style.display = 'none';
        });
}

// Agregar event listener para cuando cambie la IPS
document.addEventListener('DOMContentLoaded', function() {
    verificarFechasExistentes();
    getProcedimientosGenericos();
});

