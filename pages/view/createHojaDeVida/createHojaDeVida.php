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
                                        <a href="../hojasDeVida/hojaDeVida.php" class="btn btn-primary text-nowrap">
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
                                <a class="nav-link active btn btn-xs" data-bs-toggle="modal" data-bs-target="#addNameEquipo" href="javascript:void(0);" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;"><i class="fa-solid fa-plus" style="margin-right: 1%;"></i> Nombre Equipo</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active btn btn-xs" data-bs-toggle="modal" data-bs-target="#addEquipo" href="javascript:void(0);" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;"><i class="fa-solid fa-plus" style="margin-right: 1%;"></i> Equipo</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="modal" data-bs-target="#addFabricante" href="javascript:void(0);" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;"><i class="fa-solid fa-plus" style="margin-right: 1%;"></i> Fabricante</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="modal" data-bs-target="#addVendedor" href="javascript:void(0);" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;"><i class="fa-solid fa-plus" style="margin-right: 1%;"></i> Vendedor</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="modal" data-bs-target="#addLocation" href="javascript:void(0);" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;"><i class="fa-solid fa-plus" style="margin-right: 1%;"></i> Ubicación</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="modal" data-bs-target="#typeFuncionario" href="javascript:void(0);" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;"><i class="fa-solid fa-plus" style="margin-right: 1%;"></i> Tipo Funcionario</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="modal" data-bs-target="#modalNuevoUsuario" href="javascript:void(0);" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;"><i class="fa-solid fa-plus" style="margin-right: 1%;"></i> Funcionario</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- User Profile Content -->
                <div class="row">
                    <div class="col-md-8 col-lg-8 col sm-12 offset-md-2 offset-lg-2 mb-8">
                        <div class="card">
                            <h5 class="card-header">DATOS PARA HOJA DE VIDA DE EQUIPO BIOMEDICO</h5>
                            <div class="card-body">
                                <form class="needs-validation" name="hoja_vida_equipo" onsubmit="return false">
                                    <!-- IDENTIFICACION DEL EQUIPO -->
                                    <div class="mb-4">
                                        <h6 class="fw-semibold">IDENTIFICACION DEL EQUIPO</h6>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label" for="nombre_equipoF">Nombre del equipo:</label>
                                                <select class="form-select" id="nombre_equipoF" name="nombre_equipoF" required>
                                                    <option value="">Seleccionar una opción</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="inventario">Inventario:</label>
                                                <input type="text" class="form-control" id="inventario" name="inventario" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="fabricante">Fabricante:</label>
                                                <select class="form-select" id="fabricante" name="fabricante" required>
                                                    <option value="">Seleccionar una opción</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- LOCALIZACION -->
                                    <div class="mb-4">
                                        <h6 class="fw-semibold">LOCALIZACION</h6>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label" for="location">Unidad Funcional:</label>
                                                <select class="form-select" id="location" name="unidad_funcional" required>
                                                    <option value="">Selecciona una opción</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="servicio">Servicio:</label>
                                                <input type="text" class="form-control" id="servicio" name="servicio" required>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ADQUISICION -->
                                    <div class="mb-4">
                                        <h6 class="fw-semibold">ADQUISICION</h6>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label" for="fecha_compra">Fecha de Compra:</label>
                                                <input type="date" class="form-control" id="fecha_compra" name="fecha_compra" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="fecha_instalacion">Fecha de Instalación:</label>
                                                <input type="date" class="form-control" id="fecha_instalacion" name="fecha_instalacion" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="costo_adquisicion">Costo de Adquisición:</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">$</span>
                                                    <input type="number" class="form-control" id="costo_adquisicion" name="costo_adquisicion" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="vendedor">Vendedor:</label>
                                                <select class="form-select" id="vendedor" name="vendedor" required>
                                                    <option value="">Seleccionar una opción</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="garantia">Garantía:</label>
                                                <input type="text" class="form-control" id="garantia" name="garantia" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="vencimiento_garantia">Vencimiento de la Garantía:</label>
                                                <input type="date" class="form-control" id="vencimiento_garantia" name="vencimiento_garantia" required>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- INFORMACION TECNICA -->
                                    <div class="mb-4">
                                        <h6 class="fw-semibold">INFORMACION TECNICA</h6>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label" for="manuales">Manuales:</label>
                                                <input type="text" class="form-control" id="manuales" name="manuales" value="" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="otros">Otros:</label>
                                                <input type="text" class="form-control" id="otros" name="otros" value="" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="repuestos_stock">Repuestos en Stock:</label>
                                                <input type="text" class="form-control" id="repuestos_stock" name="repuestos_stock" value="" required>
                                            </div>
                                        </div>
                                    </div>

                                    <input hidden="true" type="text" class="form-control" id="idIps" name="idIps" value="<?php echo $selectedIps; ?>" required>

                                    <div class="row mt-4">
                                        <div class="col-12">
                                            <button onclick="saveHojaVida()" class="btn btn-primary">CREAR HOJA</button>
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
                        <a href="https://www.aguisu.com/" target="_blank" class="footer-link fw-medium">Relizado por Aguisu.com ❤️</a>
                    </div>
                    <div class="d-none d-lg-inline-block">
                    </div>
                </div>
            </footer>

            <!-- / Footer -->

            <!-- name equipo -->
            <div class="modal fade" id="addNameEquipo" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered1 modal-simple modal-add-new-cc">
                    <div class="modal-content p-3 p-md-5">
                        <div class="modal-body">
                            <button id="cloceModalType" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            <div class="text-center mb-4">
                                <h3>Agregar nombre de equipo</h3>
                            </div>
                            <form id="addNewCCForm" class="row g-3" onsubmit="return false">
                                <div class="col-12 col-md-12">
                                    <label class="form-label" for="nameTypeIps">Nombre del equipo</label>
                                    <input type="text" id="nameTypeIps" class="form-control" placeholder="" />
                                </div>
                                <div class="col-12 text-center mt-4">
                                    <button onclick="saveNameEquipo()" class="btn btn-primary me-sm-3 me-1">Guardar</button>
                                    <button
                                        id=""
                                        type="reset"
                                        class="btn btn-label-secondary btn-reset"
                                        data-bs-dismiss="modal"
                                        aria-label="Close">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- name equipo -->

            <!-- Modal Equipo -->
            <div class="modal fade" id="addEquipo" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-simple">
                    <div class="modal-content p-3 p-md-5">
                        <div class="modal-body">
                            <button id="closeModalEquipo" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            <div class="text-center mb-4">
                                <h3>INGRESAR EQUIPO BIOMEDICO</h3>
                            </div>
                            <form id="addEquipoForm" class="row g-3" onsubmit="return false">
                                <div class="col-12">
                                    <h6 class="fw-semibold mb-3">DATOS DE IDENTIFICACION DEL EQUIPO</h6>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="nombreEquipo">Nombre del equipo:</label>
                                    <select class="select form-select" id="nombreEquipo" name="nombreEquipo" required>
                                        <option value="">Seleccionar equipo</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="marca">Marca</label>
                                    <input type="text" id="marca" name="marca" class="form-control" placeholder="No Registra" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="modelo">Modelo</label>
                                    <input type="text" id="modelo" name="modelo" class="form-control" placeholder="No Registra" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="serie">Serie</label>
                                    <input type="text" id="serie" name="serie" class="form-control" placeholder="No Registra" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="peso">Peso</label>
                                    <input type="text" id="peso" name="peso" class="form-control" placeholder="Desconocido" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="presion">Presión</label>
                                    <input type="text" id="presion" name="presion" class="form-control" placeholder="Desconocido o No Aplica" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="velocidad">Velocidad</label>
                                    <input type="text" id="velocidad" name="velocidad" class="form-control" placeholder="Desconocido o No Aplica" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="vatios">Vatios</label>
                                    <input type="text" id="vatios" name="vatios" class="form-control" placeholder="Desconocido o No Aplica" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="frecuencia">Frecuencia</label>
                                    <input type="text" id="frecuencia" name="frecuencia" class="form-control" placeholder="Desconocido o No Aplica" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="clasificacion">Clasificación</label>
                                    <input type="text" id="clasificacion" name="clasificacion" class="form-control" placeholder="Desconocida" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="registroInvima">Registro Invima</label>
                                    <input type="text" id="registroInvima" name="registroInvima" class="form-control" placeholder="Desconocido" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="claseIce">Clase ICE</label>
                                    <input type="text" id="claseIce" name="claseIce" class="form-control" placeholder="Desconocida" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="conexionOtroEquipo">Conexión con Otro Equipo</label>
                                    <input type="text" id="conexionOtroEquipo" name="conexionOtroEquipo" class="form-control" placeholder="Desconocido o No Aplica" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="accesorios">Accesorios</label>
                                    <input type="text" id="accesorios" name="accesorios" class="form-control" placeholder="Desconocidos o No Aplica" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="voltaje">Voltaje</label>
                                    <input type="text" id="voltaje" name="voltaje" class="form-control" placeholder="Desconocido o No Aplica" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="corriente">Corriente</label>
                                    <input type="text" id="corriente" name="corriente" class="form-control" placeholder="Desconocida o No Aplica" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="temperatura">Temperatura</label>
                                    <input type="text" id="temperatura" name="temperatura" class="form-control" placeholder="Desconocido o No Aplica" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="radiacion">Radiación</label>
                                    <input type="text" id="radiacion" name="radiacion" class="form-control" placeholder="Desconocida o No Aplica" required>
                                </div>

                                <div class="col-12 text-center mt-4">
                                    <button type="button" onclick="saveEquipo()" class="btn btn-primary me-sm-3 me-1">CREAR EQUIPO</button>
                                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancelar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Modal Equipo -->

            <!-- Modal Fabricante -->
            <div class="modal fade" id="addFabricante" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-simple modal-add-new-cc">
                    <div class="modal-content p-3 p-md-5">
                        <div class="modal-body">
                            <button id="closeModalFabricante" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            <div class="text-center mb-4">
                                <h3>INGRESE OTRO FABRICANTE</h3>
                            </div>
                            <form id="addFabricanteForm" class="row g-3" onsubmit="return false">
                                <div class="col-12">
                                    <label class="form-label" for="nombreFabricante">NOMBRE</label>
                                    <input type="text" id="nombreFabricante" class="form-control" placeholder="Nombre del fabricante" required />
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="direccionFabricante">DIRECCION</label>
                                    <input type="text" id="direccionFabricante" class="form-control" placeholder="Dirección del fabricante" required />
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="telefonoFabricante">TELEFONO</label>
                                    <input type="text" id="telefonoFabricante" class="form-control" placeholder="Teléfono del fabricante" required />
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="webFabricante">WEB</label>
                                    <input type="text" id="webFabricante" class="form-control" placeholder="Sitio web del fabricante" />
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="emailFabricante">EMAIL</label>
                                    <input type="email" id="emailFabricante" class="form-control" placeholder="Email del fabricante" required />
                                </div>
                                <div class="col-12 text-center mt-4">
                                    <button onclick="saveFabricante()" class="btn btn-primary me-sm-3 me-1">AGREGAR</button>
                                    <button
                                        type="reset"
                                        class="btn btn-label-secondary btn-reset"
                                        data-bs-dismiss="modal"
                                        aria-label="Close">
                                        Cancelar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Modal Fabricante -->

            <!-- Modal Agregar Vendedor -->
            <div class="modal fade" id="addVendedor" tabindex="-1" aria-labelledby="addVendedorLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addVendedorLabel">Agregar Nuevo Vendedor</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="formVendedor">
                                <div class="mb-3">
                                    <label for="vendedorNombre" class="form-label">Nombre *</label>
                                    <input type="text" class="form-control" id="vendedorNombre" name="vendedorNombre" required>
                                </div>
                                <div class="mb-3">
                                    <label for="vendedorDireccion" class="form-label">Dirección</label>
                                    <input type="text" class="form-control" id="vendedorDireccion" name="vendedorDireccion">
                                </div>
                                <div class="mb-3">
                                    <label for="vendedorTelefono" class="form-label">Teléfono</label>
                                    <input type="text" class="form-control" id="vendedorTelefono" name="vendedorTelefono">
                                </div>
                                <div class="mb-3">
                                    <label for="vendedorWeb" class="form-label">Sitio Web</label>
                                    <input type="url" class="form-control" id="vendedorWeb" name="vendedorWeb">
                                </div>
                                <div class="mb-3">
                                    <label for="vendedorEmail" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="vendedorEmail" name="vendedorEmail">
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" onclick="saveVendedor()">Guardar</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- name equipo -->
            <div class="modal fade" id="addLocation" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered1 modal-simple modal-add-new-cc">
                    <div class="modal-content p-3 p-md-5">
                        <div class="modal-body">
                            <button id="cloceModalType" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            <div class="text-center mb-4">
                                <h3>Ingresar Nueva Ubicación</h3>
                            </div>
                            <form id="addNewCCForm" class="row g-3" onsubmit="return false">
                                <div class="col-12 col-md-12">
                                    <label class="form-label" for="locationF">Ubicación</label>
                                    <input type="text" id="locationF" class="form-control" placeholder="" />
                                </div>
                                <div class="col-12 text-center mt-4">
                                    <button onclick="saveLocation()" class="btn btn-primary me-sm-3 me-1">Guardar</button>
                                    <button
                                        id=""
                                        type="reset"
                                        class="btn btn-label-secondary btn-reset"
                                        data-bs-dismiss="modal"
                                        aria-label="Close">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- name equipo -->

            <!-- Modal Ingrese un Nuevo Usuario -->
            <div class="modal fade" id="modalNuevoUsuario" tabindex="-1" aria-labelledby="modalNuevoUsuarioLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalNuevoUsuarioLabel">Ingrese un Nuevo Usuario</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="formNuevoUsuario">
                                <div class="row">
                                    <!-- Columna 1 -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="cedulaUsuario" class="form-label">Cédula del usuario</label>
                                            <input type="number" class="form-control" id="cedulaUsuario" name="cedulaUsuario" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="nombreUsuario" class="form-label">Primer Nombre</label>
                                            <input type="text" class="form-control" id="nombreUsuario" name="nombreUsuario" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="segundoNombre" class="form-label">Segundo Nombre</label>
                                            <input type="text" class="form-control" id="segundoNombre" name="segundoNombre">
                                        </div>
                                        <div class="mb-3">
                                            <label for="primerApellido" class="form-label">Primer Apellido</label>
                                            <input type="text" class="form-control" id="primerApellido" name="primerApellido" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="segundoApellido" class="form-label">Segundo Apellido</label>
                                            <input type="text" class="form-control" id="segundoApellido" name="segundoApellido">
                                        </div>
                                    </div>

                                    <!-- Columna 2 -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="usuarioLogin" class="form-label">Usuario (Bloqueado)</label>
                                            <input type="text" class="form-control" id="usuarioLogin" name="usuarioLogin" readonly style="background-color: #f8f9fa;">
                                            <small class="form-text text-muted">Se auto-completa con el número de documento</small>
                                        </div>
                                        <div class="mb-3">
                                            <label for="passwordUsuario" class="form-label">Contraseña (Deshabilitada)</label>
                                            <input type="password" class="form-control" id="passwordUsuario" name="passwordUsuario" readonly style="background-color: #f8f9fa;" value="********">
                                            <small class="form-text text-muted">Se auto-completa con el número de documento</small>
                                        </div>
                                        <div class="mb-3">
                                            <label for="telefonoUsuario" class="form-label">Teléfono</label>
                                            <input type="tel" class="form-control" id="telefonoUsuario" name="telefonoUsuario">
                                        </div>
                                        <div class="mb-3">
                                            <label for="numeroCelular" class="form-label">Número Celular</label>
                                            <input type="number" class="form-control" id="numeroCelular" name="numeroCelular">
                                        </div>
                                    </div>
                                </div>

                                <!-- Fila completa para campos restantes -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="direccionUsuario" class="form-label">Dirección</label>
                                            <input type="text" class="form-control" id="direccionUsuario" name="direccionUsuario">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="fechaNacimiento" class="form-label">Fecha de Nacimiento</label>
                                            <input type="date" class="form-control" id="fechaNacimiento" name="fechaNacimiento">
                                        </div>
                                    </div>
                                </div>

                                <!-- Campo Tipo de Funcionario en fila completa -->
                                <div class="row">
                                    <div class="col-12 col-md-12">
                                        <label class="form-label" for="selectTypeFuncionario">Tipo de Funcionario</label>
                                        <select class="select2 form-select" id="selectTypeFuncionario" name="selectTypeFuncionario" required>
                                            <option value="">Seleccionar Tipo de Funcionario</option>
                                        </select>
                                        <div class="valid-feedback">Looks good!</div>
                                        <div class="invalid-feedback">Selecciona un tipo de funcionario</div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Panel Principal</button>
                            <button type="button" class="btn btn-primary" id="btnAgregarUsuario">Agregar Usuario</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="typeFuncionario" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered1 modal-simple modal-add-new-cc">
                    <div class="modal-content p-3 p-md-5">
                        <div class="modal-body">
                            <button id="cloceModalType" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            <div class="text-center mb-4">
                                <h3>Agregar tipo funcionario</h3>
                            </div>
                            <form id="addNewCCForm" class="row g-3" onsubmit="return false">
                                <div class="col-12 col-md-12">
                                    <label class="form-label" for="typeFuncionarios">Tipo Funcionario</label>
                                    <input type="text" id="typeFuncionarios" class="form-control" placeholder="" />
                                </div>
                                <div class="col-12 text-center mt-4">
                                    <button onclick="saveTypeFuncionario()" class="btn btn-primary me-sm-3 me-1">Guardar</button>
                                    <button
                                        id=""
                                        type="reset"
                                        class="btn btn-label-secondary btn-reset"
                                        data-bs-dismiss="modal"
                                        aria-label="Close">
                                        Cancel
                                    </button>
                                </div>
                            </form>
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
    <script src="../../../js/equipo/equipo.js"></script>
    <script>
        // JavaScript para auto-completar usuario y contraseña con el número de documento
        document.addEventListener('DOMContentLoaded', function() {
            const cedulaInput = document.getElementById('cedulaUsuario');
            const usuarioInput = document.getElementById('usuarioLogin');
            const passwordInput = document.getElementById('passwordUsuario');

            if (cedulaInput && usuarioInput && passwordInput) {
                cedulaInput.addEventListener('input', function() {
                    const cedula = this.value.trim();
                    if (cedula) {
                        usuarioInput.value = cedula;
                        passwordInput.value = cedula;
                    } else {
                        usuarioInput.value = '';
                        passwordInput.value = '********';
                    }
                });
            }
        });
    </script>

</body>

</html>