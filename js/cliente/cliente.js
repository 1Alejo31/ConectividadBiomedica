$(document).ready(function() {
    // Configuración del DataTable en español
    const spanishConfig = {
        "sProcessing": "Procesando...",
        "sLengthMenu": "Mostrar _MENU_ registros",
        "sZeroRecords": "No se encontraron resultados",
        "sEmptyTable": "Ningún dato disponible en esta tabla",
        "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
        "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
        "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
        "sInfoPostFix": "",
        "sSearch": "Buscar:",
        "sUrl": "",
        "sInfoThousands": ",",
        "sLoadingRecords": "Cargando...",
        "oPaginate": {
            "sFirst": "Primero",
            "sLast": "Último",
            "sNext": "Siguiente",
            "sPrevious": "Anterior"
        },
        "oAria": {
            "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
            "sSortDescending": ": Activar para ordenar la columna de manera descendente"
        }
    };

    // Inicializar DataTable
    const tablaEquipos = $('#tablaEquipos').DataTable({
        "processing": true,
        "serverSide": false,
        "responsive": true,
        "language": spanishConfig,
        "ajax": {
            // Usar ruta absoluta desde la raíz del proyecto
            "url": "/CrmConectividadBiomedica/controller/cliente/GetListHvController.php",
            "type": "POST",
            "dataSrc": function(json) {
                console.log('Respuesta del servidor:', json);
                if (json.status === 0) {
                    return json.equipos;
                } else {
                    console.error('Error en respuesta:', json.message);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: json.message || 'Error al cargar los equipos'
                    });
                    return [];
                }
            },
            "error": function(xhr, error, thrown) {
                console.error('Error AJAX:', xhr.responseText);
                Swal.fire({
                    icon: 'error',
                    title: 'Error de conexión',
                    text: 'No se pudo conectar con el servidor: ' + error
                });
            }
        },
        "columns": [
            {
                "data": "NOMBRE_EQUIPO",
                "title": "Nombre Equipo",
                "className": "text-center"
            },
            {
                "data": "FABRICANTE",
                "title": "Fabricante",
                "className": "text-center"
            },
            {
                "data": "LOCALIZACION",
                "title": "Localización",
                "className": "text-center"
            },
            {
                "data": null,
                "title": "Acciones",
                "className": "text-center",
                "orderable": false,
                "render": function (data, type, row) {
                    // Botón con data attribute para capturar el ID_HV
                    return `<button id="detail" class="btn btn-primary btn-sm btn-ver-detalle" value="${row.ID}">
                                <i class="bx bx-show"></i> Ver Detalle
                            </button>`;
                }
            }
        ],
        "order": [[0, "asc"]],
        "pageLength": 10,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
        "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip',
        "drawCallback": function(settings) {
            // Aplicar estilos de la plantilla después de cada redibujado
            
            $('.dataTables_wrapper .dataTables_paginate .paginate_button.current').addClass('btn-primary');
            $('.dataTables_wrapper .dataTables_paginate .paginate_button.disabled').removeClass('btn-primary').addClass('btn-outline-secondary');
        }
    });

    // Función para recargar la tabla
    window.recargarTablaEquipos = function() {
        tablaEquipos.ajax.reload();
    };
});


// Función alternativa usando html2canvas + jsPDF
function descargarPDFAlternativo() {
    const modalContent = document.querySelector('#pdf');
    
    html2canvas(modalContent).then(canvas => {
        const imgData = canvas.toDataURL('image/png');
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF();
        
        // Dimensiones correctas para A4 en mm
        const imgWidth = 150; // Ancho A4 en mm
        const pageHeight = 310; // Alto A4 en mm
        const imgHeight = (canvas.height * imgWidth) / canvas.width;
        let heightLeft = imgHeight;
        
        let position = 0;
        
        // Agregar la primera página
        pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
        heightLeft -= pageHeight;
        
        // Solo agregar páginas adicionales si el contenido es más alto que una página
        while (heightLeft >= 0) {
            position = heightLeft - imgHeight;
            pdf.addPage();
            pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
            heightLeft -= pageHeight;
        }
        
        pdf.save('hoja-de-vida-equipo.pdf');
    });
}

// Función para cargar datos del modal
function cargarDatosModal(hvCodigo) {
    $.ajax({
        url: '../../../controller/cliente/getDetalleEquipoModalController.php', // Ruta relativa corregida
        type: 'POST',
        data: { hvCodigo: hvCodigo },
        dataType: 'json',
        beforeSend: function() {
            Swal.fire({
                title: 'Cargando...',
                text: 'Obteniendo datos del equipo',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        },
        success: function(response) {
            Swal.close();
            
            if (response.status === 0 && response.datosEquipo.length > 0) {
                const datos = response.datosEquipo[0];
                
                // Llenar INFORMACIÓN BÁSICA (primera tabla)
                const tablaBasica = $('.modal-body .row:first .col-xl-6:first .table-borderless');
                tablaBasica.find('tr:nth-child(1) td:nth-child(2)').text(datos.nombre_equipo || 'N/A');
                tablaBasica.find('tr:nth-child(2) td:nth-child(2)').text(datos.marca || 'N/A');
                tablaBasica.find('tr:nth-child(3) td:nth-child(2)').text(datos.modelo || 'N/A');
                tablaBasica.find('tr:nth-child(4) td:nth-child(2)').text(datos.serie || 'N/A');
                tablaBasica.find('tr:nth-child(5) td:nth-child(2)').text(datos.inventario || 'N/A');
                tablaBasica.find('tr:nth-child(6) td:nth-child(2)').text(datos.clasificacion || 'N/A');
                tablaBasica.find('tr:nth-child(7) td:nth-child(2)').text(datos.registro_invima || 'N/A');
                tablaBasica.find('tr:nth-child(8) td:nth-child(2)').text(datos.email_fabricante || 'N/A');
                
                // Llenar INFORMACIÓN TÉCNICA (segunda tabla)
                const tablaTecnica = $('.modal-body .row:first .col-xl-6:last .table-borderless');
                $('#conectionEx').text(datos.conexion_externa || 'N/A');
                $('#accesorios').text(datos.accesorios || 'N/A');
                $('#fabricante').text(datos.fabricante || 'N/A');
                $('#direccionf').text(datos.direccion_fabricante || 'N/A');
                $('#telefonof').text(datos.telefono_fabricante || 'N/A');
                $('#webf').text(datos.web_fabricante || 'N/A');
                $('#localizacionf').text(datos.unidad_funcional || 'N/A');
                
                // Actualizar identificación y clase ICE en la sección superior
                //$('.modal-body .d-flex div .mb-2:nth-child(1) .fw-medium').text(datos.inventario || 'N/A');
                $('#ic').text(datos.claseIce || 'N/A');
                
                // Llenar UNIDAD FUNCIONAL
                const tablaUnidadFuncional = $('.modal-body .row:nth-child(2) .col-xl-6:first .table-borderless:first');
                tablaUnidadFuncional.find('tr:nth-child(1) td:nth-child(2)').text(datos.servicio || 'N/A');
                
                // Llenar DATOS DE ADQUISICIÓN
                const tablaAdquisicion = $('.modal-body .row:nth-child(2) .col-xl-6:first .table-borderless:last');
                tablaAdquisicion.find('tr:nth-child(1) td:nth-child(2)').text(datos.FECHA_COMPRA || 'N/A');
                tablaAdquisicion.find('tr:nth-child(2) td:nth-child(2)').text(datos.FECHA_INSTALACION || 'N/A');
                tablaAdquisicion.find('tr:nth-child(3) td:nth-child(2)').text(datos.COSTO_ADQUISICION || 'N/A');
                tablaAdquisicion.find('tr:nth-child(4) td:nth-child(2)').text(datos.VENDEDOR || 'N/A');
                tablaAdquisicion.find('tr:nth-child(5) td:nth-child(2)').text(datos.direccion_vendedor || 'N/A');
                
                // Llenar ESPECIFICACIONES TÉCNICAS (primera tabla del lado derecho)
                const tablaEspecificaciones = $('.modal-body .row:nth-child(2) .col-xl-6:last .table-borderless:first');
                tablaEspecificaciones.find('tr:nth-child(1) td:nth-child(2)').text(datos.telefono_vendedor || 'N/A');
                tablaEspecificaciones.find('tr:nth-child(2) td:nth-child(2)').text(datos.web_vendedor || 'N/A');
                tablaEspecificaciones.find('tr:nth-child(3) td:nth-child(2)').text(datos.email_vendedor || 'N/A');
                tablaEspecificaciones.find('tr:nth-child(4) td:nth-child(2)').text(datos.GARANTIA || 'N/A');
                tablaEspecificaciones.find('tr:nth-child(5) td:nth-child(2)').text(datos.VENCIMIENTO_GARANTIA || 'N/A');
                
                // Llenar especificaciones técnicas adicionales (segunda tabla del lado derecho)
                const tablaEspecTecnicas = $('.modal-body .row:nth-child(2) .col-xl-6:last .table-borderless:nth-child(3)');
                tablaEspecTecnicas.find('tr:nth-child(1) td:nth-child(2)').text(datos.voltaje || 'N/A');
                tablaEspecTecnicas.find('tr:nth-child(2) td:nth-child(2)').text(datos.corriente || 'N/A');
                tablaEspecTecnicas.find('tr:nth-child(3) td:nth-child(2)').text(datos.vatios || 'N/A');
                tablaEspecTecnicas.find('tr:nth-child(4) td:nth-child(2)').text(datos.frecuencia || 'N/A');
                tablaEspecTecnicas.find('tr:nth-child(5) td:nth-child(2)').text(datos.temperatura || 'N/A');
                tablaEspecTecnicas.find('tr:nth-child(6) td:nth-child(2)').text(datos.radiacion || 'N/A');
                
                // Llenar última tabla (peso, presión, etc.)
                const tablaFinal = $('.modal-body .row:nth-child(2) .col-xl-6:last .table-borderless:last');
                tablaFinal.find('tr:nth-child(1) td:nth-child(2)').text(datos.peso || 'N/A');
                tablaFinal.find('tr:nth-child(2) td:nth-child(2)').text(datos.presion || 'N/A');
                tablaFinal.find('tr:nth-child(3) td:nth-child(2)').text(datos.velocidad || 'N/A');
                tablaFinal.find('tr:nth-child(4) td:nth-child(2)').text(datos.MANUALES || 'N/A');
                tablaFinal.find('tr:nth-child(5) td:nth-child(2)').text(datos.OTROS || 'N/A');
                tablaFinal.find('tr:nth-child(6) td:nth-child(2)').text(datos.REPUESTOS_STOCK || 'N/A');
                
                // Llenar datos de la IPS en la sección superior
                $('.modal-body .d-flex .mb-xl-0 p:nth-child(2)').text(datos.NOMBRE_IPS || 'IPS Llano Smile SAS');
                $('.modal-body .d-flex .mb-xl-0 p:nth-child(3)').text(datos.DIRECTION || 'Calle 35 No 16a-23 Villavicencio Meta Colombia');
                $('.modal-body .d-flex .mb-xl-0 p:nth-child(4)').text('Email: ' + (datos.MAIL || 'biomedicina@gmail.com'));
                $('.modal-body .d-flex .mb-xl-0 p:nth-child(5)').text('Cel ' + (datos.PHONE || '3174311780'));
                
                // Mostrar el modal
                $('#modalDetalleEquipo').modal('show');
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'No se encontraron datos'
                });
            }
        },
        error: function(xhr, status, error) {
            Swal.close();
            Swal.fire({
                icon: 'error',
                title: 'Error de conexión',
                text: 'No se pudo conectar con el servidor'
            });
        }
    });
}

// Event listener para el botón "Ver Detalle"
$(document).on('click', '.btn-ver-detalle', function() {
    const hvCodigo = $(this).val();
    if (hvCodigo) {
        cargarDatosModal(hvCodigo);
    } else {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudo obtener el ID del equipo'
        });
    }
});