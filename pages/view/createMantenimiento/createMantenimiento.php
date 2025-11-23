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
                                        <a href="../mantenimiento/seleccionMantenimiento.php" class="btn btn-primary text-nowrap">
                                            <i class="fa-solid fa-backward-step" style="margin-right: 5%;"></i>Regresar
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!--/ Header -->

                <!-- User Profile Content -->
                <div class="row">
                    <div class="col-md-12 col-lg-12 col-sm-12 mb-12">
                        <div class="card">
                            <h5 class="card-header text-center">FORMULARIO PARA GENERAR UN INFORME DE MANTENIMIENTO</h5>
                            <div class="card-body">
                                <form class="needs-validation" id="mantenimientoForm" name="mantenimiento_form" onsubmit="return false">
                                    <div class="row g-3">
                                        <!-- EQUIPO -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="equipo">Equipo</label>
                                            <select class="form-select select2" id="equipo" name="equipo" required>
                                                <option value="">Seleccionar equipo</option>
                                            </select>
                                        </div>

                                        <!-- BIOMEDICO -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="biomedico">Biomedico</label>
                                            <select class="form-select select2" id="biomedico" name="biomedico" required>
                                                <option value="">Seleccionar biomédico</option>
                                            </select>
                                        </div>

                                        <!-- TIEMPO DE EJECUCION -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="tiempoEjecucion">Tiempo de Ejecución</label>
                                            <input type="text" class="form-control" id="tiempoEjecucion" name="tiempoEjecucion" placeholder="Ej: 2 horas" required>
                                        </div>

                                        <!-- UBICACION -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="ubicacion">Ubicación</label>
                                            <input type="text" class="form-control" id="ubicacion" name="ubicacion" placeholder="Ej: Consultorio 1" required>
                                        </div>

                                        <!-- TIPO DE MANTENIMIENTO -->
                                        <div class="col-md-6">
                                            <label class="form-label">Tipo de Mantenimiento</label>
                                            <div class="d-flex gap-3 mt-2">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="tipoMantenimiento" id="preventivo" value="preventivo" required>
                                                    <label class="form-check-label" for="preventivo">
                                                        Preventivo
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="tipoMantenimiento" id="correctivo" value="correctivo" required>
                                                    <label class="form-check-label" for="correctivo">
                                                        Correctivo
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- FECHA -->
                                        <div class="col-md-6">
                                            <label class="form-label" for="fecha">Fecha</label>
                                            <input type="date" class="form-control" id="fecha" name="fecha" required>
                                        </div>

                                        <!-- PROCEDIMIENTO -->
                                        <div class="col-12">
                                            <label class="form-label" for="procedimiento">Procedimiento</label>
                                            <textarea class="form-control" id="procedimiento" name="procedimiento" rows="6" placeholder="Describa el procedimiento realizado..." required></textarea>
                                        </div>

                                        <input type="hidden" id="idIps" name="idIps" value="<?php echo $selectedIps; ?>">

                                        <!-- Botones -->
                                        <div class="col-12 d-flex justify-content-center gap-3 mt-4">
                                            <button type="button" onclick="saveInformeMantenimiento()" class="btn btn-primary">GENERAR REPORTE</button>
                                            <!--<button type="button" class="btn btn-secondary" onclick="reestablecerFormulario()">REESTABLECER</button>-->
                                        </div>
                                    </div>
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
                        <a href="https://www.aguisu.com/" target="_blank" class="footer-link fw-medium">Realizado por Aguisu.com ❤️</a>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../../../plantilla/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../../../plantilla/assets/vendor/libs/popper/popper.js"></script>
    <script src="../../../plantilla/assets/vendor/js/bootstrap.js"></script>
    <script src="../../../plantilla/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../../../plantilla/assets/vendor/libs/hammer/hammer.js"></script>
    <script src="../../../plantilla/assets/vendor/libs/i18n/i18n.js"></script>
    <script src="../../../plantilla/assets/vendor/libs/typeahead-js/typeahead.js"></script>
    <script src="../../../plantilla/assets/vendor/js/menu.js"></script>
    <script src="../../../js/informeMantenimiento/informeMantenimiento.js"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="../../../plantilla/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js"></script>

    <!-- Main JS -->
    <script src="../../../plantilla/assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="../../../plantilla/assets/js/app-user-view-account.js"></script>

    <script src="../../../plantilla/assets/vendor/libs/select2/select2.js"></script>

</body>

</html>