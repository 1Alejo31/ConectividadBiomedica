<?php
require '../../../controller/gestorSession/gestorSession.php';

$gestor = new GestorSession();
$gestor->statusSesion();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selectIps'])) {
    $selectedIps = $_POST['selectIps'];
} else {
    header('Location: ../../../index.php');
    exit();
}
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

        .nav-pills {
            gap: 15px;
        }

        .my-swal-container {
            z-index: 10000 !important;
        }

        .swal2-container {
            z-index: 10000 !important;
        }

        .swal2-popup {
            z-index: 10001 !important;
        }
    </style>
    <style>
        .my-swal-container {
            z-index: 9999 !important;
            /* Un valor más alto que el z-index del modal de Bootstrap */
        }
    </style>
</head>

<body>
    <!-- Layout wrapper -->

    <!-- Menu -->

    <!-- / Menu -->

    <!-- Layout container -->
    <div class="">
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
                                        <a href="../cronograma/newCronograma.php" class="btn btn-primary text-nowrap">
                                            <i class="fa-solid fa-backward-step" style="margin-right: 5%;"></i>Regresar
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!--/ Header -->

                <div class="row">
                    <div class="col-md-12">
                        <ul class="nav nav-pills flex-column flex-sm-row mb-4">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="modal" data-bs-target="#addGenerarFecha" href="javascript:void(0);"><i class="fa-solid fa-plus" style="margin-right: 1%;"></i> Generar Fecha</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="modal" data-bs-target="#addGenerarProcedimiento" href="javascript:void(0);"><i class="fa-solid fa-plus" style="margin-right: 1%;"></i> Generar Procedimiento</a>
                            </li>
                            <li class="nav-item" id="verFechasBtn" style="display: none;">
                                <a class="nav-link active" data-bs-toggle="modal" data-bs-target="#modalVerFechas" href="javascript:void(0);" onclick="cargarFechasProgramadas()"><i class="fa-solid fa-eye" style="margin-right: 1%;"></i> Ver Fechas</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- User Profile Content -->
                <div class="row">
                    <div class="col-md-12 col-lg-12 col sm-12 mb-12">
                        <div class="card">
                            <h5 class="card-header">FORMULARIO PARA CREAR UN CRONOGRAMA</h5>
                            <div class="card-body">
                                <form class="needs-validation" name="cronograma_form" onsubmit="return false">
                                    <div class="row g-3">
                                        <!-- FECHA -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="fecha">FECHA</label>
                                            <select class="form-select select2" id="fecha" name="fecha" required>
                                            </select>
                                        </div>

                                        <!-- EQUIPOS DE LA IPS CON HOJA DE VIDA -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="equipos_ips">EQUIPOS DE LA IPS CON HOJA DE VIDA</label>
                                            <select class="form-select select2" id="equipos_ips" name="equipos_ips" required>
                                            </select>
                                        </div>

                                        <!-- PROCEDIMIENTOS -->
                                        <div class="col-12">
                                            <h6 class="fw-semibold mb-3">PROCEDIMIENTOS</h6>
                                        </div>

                                        <!-- PROCEDIMIENTO 1 -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="procedimiento1">PROCEDIMIENTO 1</label>
                                            <select class="form-select select2" id="procedimiento1" name="procedimiento1" required>
                                                <option value="">listado</option>
                                            </select>
                                        </div>

                                        <!-- PROCEDIMIENTO 2 -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="procedimiento2">PROCEDIMIENTO 2</label>
                                            <select class="form-select select2" id="procedimiento2" name="procedimiento2" required>
                                                <option value="">listado</option>
                                            </select>
                                        </div>

                                        <!-- PROCEDIMIENTO 3 -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="procedimiento3">PROCEDIMIENTO 3</label>
                                            <select class="form-select select2" id="procedimiento3" name="procedimiento3" required>
                                                <option value="">listado</option>
                                            </select>
                                        </div>

                                        <!-- PROCEDIMIENTO 4 -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="procedimiento4">PROCEDIMIENTO 4</label>
                                            <select class="form-select select2" id="procedimiento4" name="procedimiento4" required>
                                                <option value="">listado</option>
                                            </select>
                                        </div>

                                        <!-- PROCEDIMIENTO 5 -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="procedimiento5">PROCEDIMIENTO 5</label>
                                            <select class="form-select select2" id="procedimiento5" name="procedimiento5" required>
                                                <option value="">listado</option>
                                            </select>
                                        </div>

                                        <!-- PROCEDIMIENTO 6 -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="procedimiento6">PROCEDIMIENTO 6</label>
                                            <select class="form-select select2" id="procedimiento6" name="procedimiento6" required>
                                                <option value="">listado</option>
                                            </select>
                                        </div>

                                        <!-- PROCEDIMIENTO 7 -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="procedimiento7">PROCEDIMIENTO 7</label>
                                            <select class="form-select select2" id="procedimiento7" name="procedimiento7" required>
                                                <option value="">listado</option>
                                            </select>
                                        </div>

                                        <!-- PROCEDIMIENTO 8 -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="procedimiento8">PROCEDIMIENTO 8</label>
                                            <select class="form-select select2" id="procedimiento8" name="procedimiento8" required>
                                                <option value="">listado</option>
                                            </select>
                                        </div>

                                        <!-- PROCEDIMIENTO 9 -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="procedimiento9">PROCEDIMIENTO 9</label>
                                            <select class="form-select select2" id="procedimiento9" name="procedimiento9" required>
                                                <option value="">listado</option>
                                            </select>
                                        </div>

                                        <!-- PROCEDIMIENTO 10 -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="procedimiento10">PROCEDIMIENTO 10</label>
                                            <select class="form-select select2" id="procedimiento10" name="procedimiento10" required>
                                                <option value="">listado</option>
                                            </select>
                                        </div>

                                        <input hidden="true" type="text" class="form-control" id="idIps" name="idIps" value="<?php echo $selectedIps; ?>" required>

                                        <!-- Botones -->
                                        <div class="col-12 d-flex justify-content-center gap-3 mt-4">
                                            <button type="button" class="btn btn-primary" onclick="guardarProcedimientosCronograma()">
                                                <i class="bx bx-save"></i> CREAR CRONOGRAMA
                                            </button>
                                            <!--<button type="button" class="btn btn-secondary" onclick="reestablecerFormulario()">REESTABLECER</button>-->
                                        </div>
                                    </div>
                                    <input id="ips" type="text" value="<?php echo $selectedIps; ?>" hidden="true">
                                </form>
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

            <!-- Modal Generar Fechas -->
            <div class="modal fade" id="addGenerarFecha" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-simple">
                    <div class="modal-content p-3 p-md-5">
                        <div class="modal-body">
                            <button id="closeModalFecha" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            <div class="text-center mb-4">
                                <h3>FORMULARIO PARA GENERAR UNA FECHA</h3>
                            </div>
                            <form id="addFechaForm" class="row g-3" onsubmit="return false">
                                <!-- AÑO CRONOGRAMA -->
                                <div class="col-12">
                                    <label class="form-label" for="anoCronograma">AÑO CRONOGRAMA</label>
                                    <input type="number" id="anoCronograma" name="anoCronograma" class="form-control" placeholder="0000" min="2020" max="2050" required>
                                </div>

                                <!-- MESES -->
                                <div class="col-md-6">
                                    <label class="form-label" for="enero">Enero</label>
                                    <input type="number" id="enero" name="enero" class="form-control mes-input" placeholder="00" min="0" max="31" data-mes="1">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="febrero">Febrero</label>
                                    <input type="number" id="febrero" name="febrero" class="form-control mes-input" placeholder="00" min="0" max="29" data-mes="2">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="marzo">Marzo</label>
                                    <input type="number" id="marzo" name="marzo" class="form-control mes-input" placeholder="00" min="0" max="31" data-mes="3">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="abril">Abril</label>
                                    <input type="number" id="abril" name="abril" class="form-control mes-input" placeholder="00" min="0" max="30" data-mes="4">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="mayo">Mayo</label>
                                    <input type="number" id="mayo" name="mayo" class="form-control mes-input" placeholder="00" min="0" max="31" data-mes="5">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="junio">Junio</label>
                                    <input type="number" id="junio" name="junio" class="form-control mes-input" placeholder="00" min="0" max="30" data-mes="6">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="julio">Julio</label>
                                    <input type="number" id="julio" name="julio" class="form-control mes-input" placeholder="00" min="0" max="31" data-mes="7">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="agosto">Agosto</label>
                                    <input type="number" id="agosto" name="agosto" class="form-control mes-input" placeholder="00" min="0" max="31" data-mes="8">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="septiembre">Septiembre</label>
                                    <input type="number" id="septiembre" name="septiembre" class="form-control mes-input" placeholder="00" min="0" max="30" data-mes="9">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="octubre">Octubre</label>
                                    <input type="number" id="octubre" name="octubre" class="form-control mes-input" placeholder="00" min="0" max="31" data-mes="10">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="noviembre">Noviembre</label>
                                    <input type="number" id="noviembre" name="noviembre" class="form-control mes-input" placeholder="00" min="0" max="30" data-mes="11">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="diciembre">Diciembre</label>
                                    <input type="number" id="diciembre" name="diciembre" class="form-control mes-input" placeholder="00" min="0" max="31" data-mes="12">
                                </div>

                                <div class="col-12 d-flex justify-content-center gap-3 mt-4">
                                    <button type="button" onclick="crearFechas()" class="btn btn-primary">CREAR FECHAS</button>
                                    <!--<button type="button" onclick="reestablecerFechas()" class="btn btn-secondary">REESTABLECER</button>-->
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Generar Procedimiento -->
            <div class="modal fade" id="addGenerarProcedimiento" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button id="closeModalProcedimiento" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <h3>FORMULARIO PARA GENERAR PROCEDIMIENTO</h3>
                            <form id="addProcedimientoForm" class="row g-3">
                                <div class="col-12">
                                    <label class="form-label" for="nombreEquipo">NOMBRE DEL EQUIPO</label>
                                    <select id="nombreEquipo" name="nombreEquipo" class="form-select" required>
                                        <option value="">Seleccionar equipo</option>
                                        <!-- Agregar más opciones según sea necesario -->
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="procedimiento">INGRESAR PROCEDIMIENTO</label>
                                    <textarea id="procedimiento" name="procedimiento" class="form-control" rows="8" placeholder="Escriba el procedimiento aquí..." required></textarea>
                                </div>

                                <div class="col-12 d-flex justify-content-center gap-3 mt-4">
                                    <button type="button" onclick="crearProcedimiento()" class="btn btn-primary">CREAR PROCEDIMIENTO</button>
                                    <!--<button type="button" onclick="reestablecerProcedimiento()" class="btn btn-secondary">REESTABLECER</button>-->
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Ver Fechas Programadas -->
            <div class="modal fade" id="modalVerFechas" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Mis fechas programadas</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="">
                                <div class="table-responsive">
                                    <table id="tablaFechasProgramadas" class="table table-striped table-bordered" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Año</th>
                                                <th>Enero</th>
                                                <th>Febrero</th>
                                                <th>Marzo</th>
                                                <th>Abril</th>
                                                <th>Mayo</th>
                                                <th>Junio</th>
                                                <th>Julio</th>
                                                <th>Agosto</th>
                                                <th>Septiembre</th>
                                                <th>Octubre</th>
                                                <th>Noviembre</th>
                                                <th>Diciembre</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Los datos se cargarán dinámicamente -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
    <!-- <script src="../../../js/equipo/equipo.js"></script> -->
    <script src="../../../js/createCronograma/createCronograma.js"></script>
    <script>
        // Funciones para el formulario principal de cronograma
        function crearCronograma() {
            // Obtener valores del formulario
            const fecha = $('#fecha').val();
            const equipos = $('#equipos').val();

            // Validar campos obligatorios
            if (!fecha) {
                Swal.fire({
                    title: 'Error',
                    text: 'Por favor selecciona una fecha',
                    icon: 'error'
                });
                return;
            }

            if (!equipos) {
                Swal.fire({
                    title: 'Error',
                    text: 'Por favor selecciona un equipo',
                    icon: 'error'
                });
                return;
            }

            // Recopilar datos de procedimientos
            const procedimientos = [];
            for (let i = 1; i <= 10; i++) {
                const procedimiento = $(`#procedimiento${i}`).val();
                if (procedimiento) {
                    procedimientos.push(procedimiento);
                }
            }

            const cronogramaData = {
                fecha: fecha,
                equipos: equipos,
                procedimientos: procedimientos
            };

            console.log('Datos del cronograma:', cronogramaData);


            // Por ahora, solo mostrar mensaje de éxito
            Swal.fire({
                title: 'Cronograma Creado',
                text: 'El cronograma ha sido creado correctamente',
                icon: 'success'
            }).then(() => {
                reestablecerFormulario();
            });
        }

        function reestablecerFormulario() {
            // Limpiar todos los campos del formulario
            $('#cronogramaForm')[0].reset();

            // Limpiar Select2
            $('#fecha').val(null).trigger('change');
            $('#equipos').val(null).trigger('change');

            for (let i = 1; i <= 10; i++) {
                $(`#procedimiento${i}`).val(null).trigger('change');
            }

            Swal.fire({
                title: 'Formulario Reestablecido',
                text: 'Todos los campos han sido limpiados',
                icon: 'info',
                timer: 1500,
                showConfirmButton: false
            });
        }
    </script>

</body>

</html>