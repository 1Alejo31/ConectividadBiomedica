function getFuncionariosByIps(ipsId) {
    if (!ipsId) {
        $('#selectTypeFuncionario').empty().append('<option value="">Seleccione un funcionario</option>');
        return Promise.resolve();
    }

    // Mostrar estado de carga
    $('#selectTypeFuncionario').empty().append('<option value="">Cargando funcionarios...</option>');

    return new Promise((resolve, reject) => {
        $.ajax({
            url: '../../../controller/informeMantenimiento/getFuncionariosByIpsController.php',
            type: 'POST',
            data: { ips: ipsId },
            dataType: 'json'
        })
            .done(function (response) {
                if (response.status == 0) {
                    populateFuncionariosSelect(response.list.funcionarios);
                    resolve(response);
                } else {
                    console.error('Error al obtener funcionarios:', response.message);
                    $('#selectTypeFuncionario').empty().append('<option value="">No hay funcionarios disponibles</option>');
                    reject(new Error(response.message));
                }
            })
            .fail(function (xhr, status, error) {
                console.error('Error AJAX:', error);
                $('#selectTypeFuncionario').empty().append('<option value="">Error de conexión</option>');
                reject(new Error(`Error de conexión: ${error}`));
            });
    });
}

// Función para poblar el select de funcionarios
function populateFuncionariosSelect(funcionarios) {
    const select = $('#biomedico');
    select.empty();
    select.append('<option value="">Seleccione un funcionario</option>');

    if (funcionarios && funcionarios.length > 0) {
        funcionarios.forEach(function (funcionario) {
            select.append(`<option value="${funcionario.PE_CODIGO}">${funcionario.NOMBRE_COMPLETO}</option>`);
        });
    }

    // Refrescar Select2 si está inicializado
    if (select.hasClass('select2-hidden-accessible')) {
        select.trigger('change');
    }
}

// Uso con async/await (más moderno)
async function onIpsChangeFuncionarios() {
    const ipsId = $('#selectIps').val();

    try {
        await getFuncionariosByIps(ipsId);
        console.log('Funcionarios cargados exitosamente');
    } catch (error) {
        console.error('Error al cargar funcionarios:', error.message);
    }
}

// Uso con .then() (alternativa)
function onIpsChangeFuncionariosAlternative() {
    const ipsId = $('#selectIps').val();

    getFuncionariosByIps(ipsId)
        .then(response => {
            console.log('Funcionarios cargados exitosamente:', response);
        })
        .catch(error => {
            console.error('Error al cargar funcionarios:', error.message);
        });
}

// Evento para cuando cambie la IPS
$('#selectIps').on('change', onIpsChangeFuncionarios);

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

// Función para guardar el informe de mantenimiento usando async/await
async function saveInformeMantenimiento() {
    // Obtener datos del formulario
    const formData = {
        equipo: $('#equipo').val(),
        biomedico: $('#biomedico').val(),
        tiempoEjecucion: $('#tiempoEjecucion').val(),
        ubicacion: $('#ubicacion').val(),
        tipoMantenimiento: $('input[name="tipoMantenimiento"]:checked').val(),
        fecha: $('#fecha').val(),
        procedimiento: $('#procedimiento').val(),
        idIps: $('#idIps').val()
    };

    // Validar campos requeridos
    if (!formData.equipo || !formData.biomedico || !formData.tiempoEjecucion || 
        !formData.ubicacion || !formData.tipoMantenimiento || !formData.fecha || 
        !formData.procedimiento || !formData.idIps) {
        
        Swal.fire({
            icon: 'warning',
            title: 'Campos incompletos',
            text: 'Por favor complete todos los campos requeridos',
            confirmButtonText: 'Entendido'
        });
        throw new Error('Campos incompletos');
    }

    // Mostrar loading
    Swal.fire({
        title: 'Guardando...',
        text: 'Por favor espere mientras se guarda el informe',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    try {
        const response = await fetch('../../../controller/informeMantenimiento/saveInformeMantenimientoController.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: new URLSearchParams(formData)
        });
        
        const jsonResponse = await response.json();
        
        Swal.close();
        
        if (jsonResponse.status == 0) {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: jsonResponse.message,
                confirmButtonText: 'Aceptar'
            }).then(() => {
                window.location.reload();
            });
            return jsonResponse;
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: jsonResponse.message,
                confirmButtonText: 'Aceptar'
            });
        }
    } catch (error) {
        Swal.close();
        
        Swal.fire({
            icon: 'error',
            title: 'Error de conexión',
            text: 'No se pudo conectar con el servidor. Intente nuevamente.',
            confirmButtonText: 'Aceptar'
        });
        throw new Error(`Error de conexión: ${error.message}`);
    }
}

// Función para generar reporte actualizada
async function generarReporte() {
    try {
        const response = await saveInformeMantenimiento();
        console.log('Informe guardado exitosamente:', response);
    } catch (error) {
        console.error('Error al guardar informe:', error.message);
    }
}

// Función para reestablecer el formulario
function reestablecerFormulario() {
    // Limpiar campos del formulario
    $('#mantenimientoForm')[0].reset();
    
    // Limpiar selects con Select2
    $('#equipo').val('').trigger('change');
    $('#biomedico').val('').trigger('change');
    
    // Desmarcar radio buttons
    $('input[name="tipoMantenimiento"]').prop('checked', false);
    
    console.log('Formulario reestablecido');
}

document.addEventListener("DOMContentLoaded", function () {
    var ipsGet = document.querySelector("#idIps").value.trim();
    getFuncionariosByIps(ipsGet);

    if (typeof $.fn.select2 !== 'undefined') {
        $('#biomedico').select2({
            placeholder: 'Seleccione un biomédico',
            allowClear: true,
            width: '100%'
        });
    } else {
        console.error('Select2 no está cargado');
    }

    getEquiposConHv('equipo', "EQUIPO-NAME", ipsGet)
        .then(() => {
            // Inicializar Select2 después de cargar los datos
            $('#equipo').select2({
                placeholder: 'Seleccionar equipo con HV',
                allowClear: true,
                width: '100%'
            });
        })
        .catch(error => {
            console.error('Error cargando equipos con HV:', error);
        });
});