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
                                        <a href="../home/home.php" class="btn btn-primary text-nowrap">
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

                <!-- User Profile Content -->
                <div class="row">
                    <div class="col-md-8 col-lg-8 col sm-12 offset-md-2 offset-lg-2 mb-8">
                        <div class="card">
                            <h5 class="card-header">Hojas de Vida</h5>
                            <div class="card-body">
                                <form class="needs-validation" name="hoja_vida" action="../createHojaDeVida/createHojaDeVida.php" method="POST">
                                    <label class="form-label" for="selectIps">Seleccionar una ips</label>
                                    <div class="mb-3">
                                        <select class="select2 form-select" id="selectIps" name="selectIps" required>
                                            <option value="">IPS</option>
                                        </select>
                                        <div class="valid-feedback">Looks good!</div>
                                        <div class="invalid-feedback">Selecciona una ips</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary">Aceptar</button>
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

            <div class="content-backdrop fade"></div>
        </div>
        <!-- Content wrapper -->

        <!-- Add New Ips -->
        <div class="modal fade" id="addIps" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered1 modal-simple modal-add-new-cc">
                <div class="modal-content p-3 p-md-5">
                    <div class="modal-body">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        <div class="text-center mb-4">
                            <h3>Agregar una nueva Ips</h3>
                        </div>
                        <form id="addNewCCForm" class="row g-3" onsubmit="return false">
                            <div class="col-12 col-md-12">
                                <label class="form-label" for="nameIpsNew">Nombre</label>
                                <input type="text" id="nameIpsNew" class="form-control" placeholder="Ips Colombia" />
                            </div>
                            <div class="col-12">
                                <label class="form-label w-100" for="nit">Nit</label>
                                <div class="input-group input-group-merge">
                                    <input
                                        id="nit"
                                        name="nit"
                                        class="form-control credit-card-mask"
                                        type="text"
                                        placeholder="000000000000"
                                        aria-describedby="modalAddCard2" />
                                    <span class="input-group-text cursor-pointer p-1" id="modalAddCard2"><span class="card-type"></span></span>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="direction">Dirección</label>
                                <input type="text" id="direction" class="form-control" placeholder="Cl 00 # 00- 0" />
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="phone">Teléfono</label>
                                <input type="text" id="phone" class="form-control" placeholder="3058000000" />
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="mail">Correo</label>
                                <input type="text" id="mail" class="form-control" placeholder="Ips@gmail.com" />
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="typeIps">Seleccionar tipo Ips</label>
                                <select class="select2 form-select" id="typeIps" required="">
                                    <option value="">Tipo Ips</option>
                                </select>
                                <div class="valid-feedback">Looks good!</div>
                                <div class="invalid-feedback">Selecciona un tipo</div>
                            </div>
                            <div class="col-12 text-center mt-4">
                                <button onclick="saveIps()" class="btn btn-primary me-sm-3 me-1">Guardar</button>
                                <button
                                    id="closeModalIpsNew"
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
        <!-- Add New Ips -->

        <!-- Add New Type Ips -->
        <div class="modal fade" id="addTypeIps" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered1 modal-simple modal-add-new-cc">
                <div class="modal-content p-3 p-md-5">
                    <div class="modal-body">
                        <button id="cloceModalType" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        <div class="text-center mb-4">
                            <h3>Agregar un nuevo tipo Ips</h3>
                        </div>
                        <form id="addNewCCForm" class="row g-3" onsubmit="return false">
                            <div class="col-12 col-md-12">
                                <label class="form-label" for="nameTypeIps">Nombre del Tipo Ips</label>
                                <input type="text" id="nameTypeIps" class="form-control" placeholder="Ips Colombia" />
                            </div>
                            <div class="col-12 text-center mt-4">
                                <button onclick="saveTypeIps()" class="btn btn-primary me-sm-3 me-1">Guardar</button>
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
        <!-- Add New Type Ips -->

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
    <script src="../../../js/ips/ips.js"></script>
    <script>
        $('#selectIps').select2({
            dropdownParent: $('.card-body'),
            dropdownPosition: 'below',
        }).on('select2:open', function() {
            document.querySelector('.select2-container--open').classList.remove('select2-container--above');
            document.querySelector('.select2-container--open').classList.add('select2-container--below');
        });

        $('#addIps').on('shown.bs.modal', function() {
            $('#typeIps').select2({
                dropdownParent: $('#addIps')
            });
        });

        $(document).ready(function() {
            $('#tipo-ips-select').select2({
                dropdownParent: $('#modalAgregarIps')
            });
        });
    </script>

</body>

</html>