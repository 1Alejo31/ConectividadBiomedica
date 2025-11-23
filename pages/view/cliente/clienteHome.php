<?php
require '../../../controller/gestorSession/gestorSession.php';

$gestor = new GestorSession();
$gestor->statusSesion();

?>
<!DOCTYPE html>

<html
    lang="es-419"
    class="light-style layout-navbar-fixed layout-menu-fixed layout-compact"
    dir="ltr"
    data-theme="theme-default"
    data-assets-path="../../../plantilla/assets/"
    data-template="vertical-menu-template">

<head>
    <meta charset="utf-8" />
    <meta name="google" content="notranslate" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Conectividad Biomedica</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../../../assets/img/icono.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="../../../plantilla/assets/vendor/fonts/boxicons.css" />
    <link rel="stylesheet" href="../../../plantilla/assets/vendor/fonts/boxicons.css" />
    <link rel="stylesheet" href="../../../plantilla/assets/vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="../../../plantilla/assets/vendor/fonts/flag-icons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../../../plantilla/assets/vendor/css/rtl/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../../../plantilla/assets/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../../../plantilla/assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../../../plantilla/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="../../../plantilla/assets/vendor/libs/typeahead-js/typeahead.css" />
    <link rel="stylesheet" href="../../../plantilla/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css" />
    <link rel="stylesheet" href="../../../plantilla/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css" />
    <link rel="stylesheet" href="../../../plantilla/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css" />
    <link rel="stylesheet" href="../../../plantilla/assets/vendor/libs/sweetalert2/sweetalert2.css" />

    <!-- Librerías para generar PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="../../../plantilla/assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="../../../plantilla/assets/vendor/css/pages/page-profile.css" />
    <link rel="stylesheet" href="../../../plantilla/assets/vendor/libs/select2/select2.css" />

    <!-- Helpers -->
    <script src="../../../plantilla/assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <script src="../../../plantilla/assets/vendor/js/template-customizer.js"></script>
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="../../../plantilla/assets/js/config.js"></script>
    <style>
        .selectB {
            top: 65% !important;
        }

        .my-swal-container {
            z-index: 9999 !important;
        }

        .nav-pills {
            gap: 15px;
        }
    </style>
</head>

<body>
    <!-- Layout wrapper -->

    <!-- Menu -->

    <!-- / Menu -->

    <!-- Layout container -->
    <div class=>
        <!-- Navbar -->
        <nav class="layout-navbar navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar" style="background-color: #ffffff;">
            <div class="container-xxl">
                <div class="navbar-nav-right d-flex align-items-center center" id="navbar-collapse">
                    <!-- Search -->
                    <span class="text-muted fw-light center">
                        <img src="../../../assets/img/logo4.png" alt="" width="50%" style="padding: 10%">
                    </span>
                    <!-- /Search -->

                    <ul class="navbar-nav flex-row align-items-center ms-auto">
                        <!--/ Language -->

                        <!-- Style Switcher -->
                        <li class="nav-item dropdown-style-switcher dropdown me-2 me-xl-0">
                            <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                                <i class="bx bx-sm"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-styles">
                                <li>
                                    <a class="dropdown-item" href="javascript:void(0);" data-theme="light">
                                        <span class="align-middle"><i class="bx bx-sun me-2"></i>Light</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="javascript:void(0);" data-theme="dark">
                                        <span class="align-middle"><i class="bx bx-moon me-2"></i>Dark</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="javascript:void(0);" data-theme="system">
                                        <span class="align-middle"><i class="bx bx-desktop me-2"></i>System</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <!-- / Style Switcher-->
                        <!-- Quick links -->
                        <!--/ Notification -->

                        <!-- User -->
                        <li class="nav-item navbar-dropdown dropdown-user dropdown">
                            <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                                <div class="avatar avatar-online">
                                    <img src="../../../assets/img/icono.png" alt class="rounded-circle" />
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="../../../controller/login/logout.php">
                                        <i class="bx bx-power-off me-2"></i>
                                        <span class="align-middle">Cerrar Sesión</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <!--/ User -->
                    </ul>
                </div>

                <!-- Search Small Screens -->
                <div class="navbar-search-wrapper search-input-wrapper container-xxl d-none">
                    <input
                        type="text"
                        class="form-control search-input border-0"
                        placeholder="Search..."
                        aria-label="Search..." />
                    <i class="bx bx-x bx-sm search-toggler cursor-pointer"></i>
                </div>
            </div>
        </nav>
        <!-- / Navbar -->
        <!-- Content wrapper -->
        <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
                <h4 class="py-3 breadcrumb-wrapper s">
                    <br>
                </h4>

                <!-- Header -->
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="user-profile-header-banner font">
                                <img src="../../../assets/img/home.png" alt="Banner image" style="width: 100%; height: auto; display: block;" />
                            </div>
                            <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mb-4">
                                <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto">
                                    <img
                                        src="../../../plantilla/assets/img/avatars/1.png"
                                        alt="user image"
                                        class="d-block h-auto ms-0 ms-sm-4 rounded-3 user-profile-img" />
                                </div>
                                <div class="flex-grow-1 mt-3 mt-sm-5">
                                    <div
                                        class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
                                        <div class="user-profile-info">
                                            <h4><?php echo isset($_SESSION['N_US']) ? $_SESSION['N_US'] : 'Invitado'; ?></h4>
                                            <ul
                                                class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-2">
                                                <li class="list-inline-item fw-medium"><i class="bx bx-pen"></i> </li>
                                                <li class="list-inline-item fw-medium"><i class="bx bx-map"></i> Colombia</li>
                                                <li class="list-inline-item fw-medium">
                                                    <i class="bx bx-calendar-alt"></i> <?php date_default_timezone_set('America/Bogota');
                                                                                        $fecha_actual = date("d F Y");
                                                                                        echo $fecha_actual; ?>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--/ Header 
                <div class="row">
                    <div class="col-md-12">
                        <ul class="nav nav-pills flex-column flex-sm-row mb-4">
                            <li class="nav-item">
                                <button href="javascript:void(0)" class="nav-link btn btn-primary text-nowrap" data-bs-toggle="modal"
                                    data-bs-target="#addIps">
                                    <i class="fa-solid fa-book-medical" style="margin-right: 5%;"></i> Crear Ips
                                </button>
                            </li>
                            <li class="nav-item">
                                <button href="javascript:void(0)" class="nav-link btn btn-primary text-nowrap" data-bs-toggle="modal"
                                    data-bs-target="#addTypeIps">
                                    <i class="fa-solid fa-book-medical" style="margin-right: 5%;"></i> Nuevo tipo ips
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
                -->

                <!-- User Profile Content -->
                <div class="row">
                    <div class="col-md-12 col-lg-12 col sm-12 mb-12">
                        <div class="card">
                            <h5 class="card-header">Hojas de Vida</h5>
                            <div class="card-body">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="tablaEquipos" class="table table-striped table-hover" style="width:100%">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>Nombre Equipo</th>
                                                    <th>Fabricante</th>
                                                    <th>Localización</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Los datos se cargarán dinámicamente -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="modal fade" id="modalDetalleEquipo" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-xl modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Hoja de Vida del Equipo Biomédico</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-0">
                                                <div class="container-xxl flex-grow-1 container-p-y">
                                                    <div class="row invoice-preview">
                                                        <!-- Invoice -->
                                                        <div id="pdf" class="col-xl-9 col-md-8 col-12 mb-md-0 mb-4 shadow-lg  mb-5 rounded">
                                                            <div class="card invoice-preview-card">
                                                                <div class="card-body">
                                                                    <div class="d-flex justify-content-between flex-xl-row flex-md-column flex-sm-row flex-column p-sm-3 p-0">
                                                                        <div class="mb-xl-0 mb-4">
                                                                            <div class="d-flex svg-illustration mb-3 gap-2">
                                                                                <img src="../../../assets/img/logo4.png" alt="" width="40%">
                                                                            </div>
                                                                            <p class="mb-1"></p>
                                                                            <p class="mb-1"></p>
                                                                            <p class="mb-0"></p>
                                                                            <p class="mb-0"></p>
                                                                        </div>
                                                                        <div>
                                                                            <h4 class="fw-medium">HOJA DE VIDA EQUIPO BIOMEDICO</h4>
                                                                            <div class="mb-2">
                                                                                <span class="text-muted">IDENTIFICACION</span>
                                                                                <span class="fw-medium"></span>
                                                                            </div>
                                                                            <div class="mb-2">
                                                                                <span class="text-muted">CLASE(ICE):</span>
                                                                                <span id="ic" class="fw-medium"></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <hr class="my-0" />
                                                                <div class="card-body">
                                                                    <div class="row p-sm-3 p-0">
                                                                        <div class="col-xl-6 col-md-12 col-sm-5 col-12 mb-xl-0 mb-md-4 mb-sm-0 mb-4">
                                                                            <h6 class="pb-2">INFORMACIÓN BÁSICA:</h6>
                                                                            <table class="table table-borderless">
                                                                                <tr>
                                                                                    <td><strong>NOMBRE:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>MARCA:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>MODELO:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>SERIE:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>INVENTARIO:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>CLASIFICACION:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>REGISTRO INVIMA:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>EMAIL FABRICANTE:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                            </table>
                                                                        </div>
                                                                        <div class="col-xl-6 col-md-12 col-sm-7 col-12">
                                                                            <h6 class="pb-2">INFORMACIÓN TÉCNICA:</h6>
                                                                            <table class="table table-borderless">
                                                                                <tr>
                                                                                    <td><strong>CONEXION EXTERNA:</strong></td>
                                                                                    <td id="conectionEx"></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>ACCESORIOS:</strong></td>
                                                                                    <td id="accesorios"></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>FABRICANTE:</strong></td>
                                                                                    <td id="fabricante"></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>DIRECCION:</strong></td>
                                                                                    <td id="direccionf"></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>TEL:</strong></td>
                                                                                    <td id="telefonof"></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>WEB:</strong></td>
                                                                                    <td id="webf"></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>LOCALIZACION:</strong></td>
                                                                                    <td id="localizacionf"></td>
                                                                                </tr>
                                                                            </table>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row p-sm-3 p-0">
                                                                        <div class="col-xl-6 col-md-12 col-sm-5 col-12 mb-xl-0 mb-md-4 mb-sm-0 mb-4" style="margin-top: 5%;">
                                                                            <h6 class="pb-2">UNIDAD FUNCIONAL:</h6>
                                                                            <table class="table table-borderless">
                                                                                <tr>
                                                                                    <td><strong>SERVICIO:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                            </table>

                                                                            <h6 class="pb-2 pt-3">DATOS DE ADQUISICION:</h6>
                                                                            <table class="table table-borderless">
                                                                                <tr>
                                                                                    <td><strong>FECHA DE COMPRA:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>FECHA DE INSTALACION:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>COSTO DE ADQUISICION:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>VENDEDOR:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>DIRECCION:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                            </table>
                                                                        </div>
                                                                        <div class="col-xl-6 col-md-12 col-sm-7 col-12">
                                                                            <h6 class="pb-2">ESPECIFICACIONES TÉCNICAS:</h6>
                                                                            <table class="table table-borderless">
                                                                                <tr>
                                                                                    <td><strong>TEL:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>WEB:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>EMAIL:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>GARANTIA:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>VENCIMIENTO DE GARANTIA:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                            </table>

                                                                            <table class="table table-borderless mt-3">
                                                                                <tr>
                                                                                    <td><strong>VOLTAJE:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>CORRIENTE:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>VATIOS:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>FRECUENCIA:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>TEMPERATURA:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>RADIACION EMITIDA:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                            </table>

                                                                            <table class="table table-borderless mt-3">
                                                                                <tr>
                                                                                    <td><strong>PESO:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>PRESION:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>VELOCIDAD:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>MANUALES:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>OTROS:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><strong>REPUESTOS STOCK:</strong></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- /Invoice -->

                                                        <!-- Invoice Actions -->
                                                        <div class="col-xl-3 col-md-4 col-12 invoice-actions">
                                                            <div class="card">
                                                                <div class="card-body">
                                                                    <button class="btn btn-primary d-grid w-100 mb-3" onclick="descargarPDFAlternativo()">
                                                                        <span class="d-flex align-items-center justify-content-center text-nowrap">
                                                                            <i class="bx bx-download bx-xs me-1"></i>Descargar PDF
                                                                        </span>
                                                                    </button>
                                                                    <button class="btn btn-outline-secondary d-grid w-100 mb-3" onclick="window.print()">
                                                                        <i class="bx bx-printer me-1"></i>Imprimir
                                                                    </button>
                                                                    <a class="btn btn-outline-secondary d-grid w-100" href="#" target="_blank">
                                                                        <span class="d-flex align-items-center justify-content-center text-nowrap">
                                                                            <i class="bx bx-send me-1"></i>Enviar por Email
                                                                        </span>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- /Invoice Actions -->
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--/ User Profile Content -->
                </div>
                <!-- / Content -->
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>

                <!-- Footer -->
                <footer class="content-footer footer bg-footer-theme">
                    <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                        <div class="mb-2 mb-md-0">
                            ©
                            <script>
                                document.write(new Date().getFullYear());
                            </script>
                            ,
                            <a href="https://www.aguisu.com/" target="_blank" class="footer-link fw-medium">Relizado por Aguisu.com ❤️</a>
                        </div>
                        <div class="d-none d-lg-inline-block">
                        </div>
                    </div>
                </footer>
                <!-- / Footer -->

                <div class="content-backdrop fade"></div>
            </div>
            <!-- Content wrapper -->

            <!-- Overlay -->
            <div class="layout-overlay layout-menu-toggle"></div>

            <!-- Drag Target Area To SlideIn Menu On Small Screens -->
            <div class="drag-target"></div>
        </div>
        <!-- / Layout wrapper -->

        <!-- Core JS -->
        <!-- build:js assets/vendor/js/core.js -->
        <style>
            @media print {

                .modal-header,
                .modal-footer,
                .invoice-actions {
                    display: none !important;
                }

                .modal-dialog {
                    max-width: 100% !important;
                    margin: 0 !important;
                }

                .modal-content {
                    border: none !important;
                    box-shadow: none !important;
                }

                .container-xxl {
                    max-width: 100% !important;
                    padding: 0 !important;
                }
            }

            .invoice-preview-card {
                box-shadow: 0 0.125rem 0.25rem rgba(161, 172, 184, 0.15) !important;
            }

            .table-borderless td {
                padding: 0.25rem 0.5rem;
                border: none;
            }

            .app-brand-text {
                color: #0B9FAC !important;
            }
        </style>
        <!-- Librerías para generar PDF -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="../../../plantilla/assets/vendor/libs/jquery/jquery.js"></script>
        <script src="../../../plantilla/assets/vendor/libs/popper/popper.js"></script>
        <script src="../../../plantilla/assets/vendor/js/bootstrap.js"></script>
        <script src="../../../plantilla/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
        <script src="../../../plantilla/assets/vendor/libs/hammer/hammer.js"></script>
        <script src="../../../plantilla/assets/vendor/libs/i18n/i18n.js"></script>
        <script src="../../../plantilla/assets/vendor/libs/typeahead-js/typeahead.js"></script>
        <script src="../../../plantilla/assets/vendor/js/menu.js"></script>


        <!-- endbuild -->

        <!-- Vendors JS -->
        <script src="../../../plantilla/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js"></script>

        <!-- Main JS -->
        <script src="../../../plantilla/assets/js/main.js"></script>

        <!-- Page JS -->
        <script src="../../../plantilla/assets/js/app-user-view-account.js"></script>

        <script src="../../../plantilla/assets/vendor/libs/select2/select2.js"></script>
        <script src="../../../js/cliente/cliente.js"></script>

        <script>
            // Función para descargar PDF
            function descargarPDF() {
                const elemento = document.querySelector('.invoice-preview-card');
                const opciones = {
                    margin: 1,
                    filename: 'Hoja_de_Vida_Equipo_Biomedico.pdf',
                    image: {
                        type: 'jpeg',
                        quality: 0.98
                    },
                    html2canvas: {
                        scale: 2
                    },
                    jsPDF: {
                        unit: 'in',
                        format: 'letter',
                        orientation: 'portrait'
                    }
                };

                // Mostrar loading
                Swal.fire({
                    title: 'Generando PDF...',
                    text: 'Por favor espera mientras se genera el documento',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                html2pdf().set(opciones).from(elemento).save().then(() => {
                    Swal.close();
                    Swal.fire({
                        icon: 'success',
                        title: '¡PDF Generado!',
                        text: 'El archivo se ha descargado correctamente',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }).catch((error) => {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se pudo generar el PDF. Inténtalo de nuevo.'
                    });
                    console.error('Error al generar PDF:', error);
                });
            }

            // Función para imprimir
            function imprimirHojaVida() {
                window.print();
            }

            // Función para enviar por email (placeholder)
            function enviarPorEmail() {
                Swal.fire({
                    icon: 'info',
                    title: 'Función en desarrollo',
                    text: 'La función de envío por email estará disponible próximamente'
                });
            }
        </script>
</body>

</html>