<?php
    session_start();
    session_destroy();
?>
<!DOCTYPE html>

<html
    lang="en"
    class="light-style layout-wide customizer-hide"
    dir="ltr"
    data-theme="theme-default"
    data-assets-path="plantilla/assets/"
    data-template="vertical-menu-template">

<head>
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Conectividad Biomedica</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/img/icono.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="plantilla/assets/vendor/fonts/boxicons.css" />
    <link rel="stylesheet" href="plantilla/assets/vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="plantilla/assets/vendor/fonts/flag-icons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="plantilla/assets/vendor/css/rtl/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="plantilla/assets/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="plantilla/assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="plantilla/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="plantilla/assets/vendor/libs/typeahead-js/typeahead.css" />
    <!-- Vendor -->
    <link rel="stylesheet" href="plantilla/assets/vendor/libs/@form-validation/umd/styles/index.min.css" />

    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="plantilla/assets/vendor/css/pages/page-auth.css" />

    <!-- Helpers -->
    <script src="plantilla/assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <script src="plantilla/assets/vendor/js/template-customizer.js"></script>
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="plantilla/assets/js/config.js"></script>
</head>

<body>
    <!-- Content -->

    <div class="authentication-wrapper authentication-cover">
        <div class="authentication-inner row m-0">
            <!-- /Left Text -->
            <div class="d-none d-lg-flex col-lg-8 col-xl-8 align-items-center font">
                <div class="flex-row text-center mx-auto">
                    <div class="mx-auto">
                    </div>
                </div>
            </div>
            <!-- /Left Text -->

            <!-- Login -->
            <div class="d-flex col-12 col-lg-4 col-xl-4 align-items-center authentication-bg p-sm-5 p-4">
                <div class="w-px-400 mx-auto">
                    <!-- Logo -->
                    <div class="app-brand mb-4 center">
                        <img src="assets/img/logo.png" alt="" width="100%">
                    </div>
                    <!-- /Logo -->
                    <h4 class="mb-2">Bienvenido! 👋</h4>
                    <p class="mb-4">Inicia sesión para gestionar hojas de vida de equipos, generar informes técnicos y mantener al día los protocolos biomédicos.</p>

                    <form class="mb-3" action="#">
                        <div class="mb-3">
                            <label for="email" class="form-label">Usuario</label>
                            <input
                                type="text"
                                class="form-control"
                                id="text_usuario"
                                name="email-username"
                                placeholder="Enter your email or username"
                                autofocus />
                        </div>
                        <div class="mb-3 form-password-toggle">
                            <div class="d-flex justify-content-between">
                                <label class="form-label" for="password">Contraseña</label>
                                <a href="auth-forgot-password-cover.html">
                                    <!--
                                    <small>Recuperar contraseña?</small>
                                    -->
                                </a>
                            </div>
                            <div class="input-group input-group-merge">
                                <input
                                    type="password"
                                    id="text_pass"
                                    class="form-control"
                                    name="password"
                                    placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                    aria-describedby="password" />
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember" />
                                <label class="form-check-label" for="remember-me"> Remember Me </label>
                            </div>
                        </div>
                        <a class="btn btn-primary d-grid w-100" style="color: white;" onclick="iniciar_sesion()">Ingresar</a>
                    </form>

                    <!--
                    <p class="text-center">
                        <span>New on our platform?</span>
                        <a href="auth-register-cover.html">
                            <span>Create an account</span>
                        </a>
                    </p>

                    <div class="divider my-4">
                        <div class="divider-text">or</div>
                    </div>

                    <div class="d-flex justify-content-center">
                        <a href="javascript:;" class="btn btn-icon btn-label-facebook me-3">
                            <i class="tf-icons bx bxl-facebook"></i>
                        </a>

                        <a href="javascript:;" class="btn btn-icon btn-label-google-plus me-3">
                            <i class="tf-icons bx bxl-google-plus"></i>
                        </a>

                        <a href="javascript:;" class="btn btn-icon btn-label-twitter">
                            <i class="tf-icons bx bxl-twitter"></i>
                        </a>
                    </div>
                    -->
                </div>
            </div>
            <!-- /Login -->
        </div>
    </div>

    <!-- / Content -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="plantilla/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="plantilla/assets/vendor/libs/popper/popper.js"></script>
    <script src="plantilla/assets/vendor/js/bootstrap.js"></script>
    <script src="plantilla/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="plantilla/assets/vendor/libs/hammer/hammer.js"></script>
    <script src="plantilla/assets/vendor/libs/i18n/i18n.js"></script>
    <script src="plantilla/assets/vendor/libs/typeahead-js/typeahead.js"></script>
    <script src="plantilla/assets/vendor/js/menu.js"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="plantilla/assets/vendor/libs/@form-validation/umd/bundle/popular.min.js"></script>
    <script srrememberc="plantilla/assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js"></script>
    <script src="plantilla/assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js"></script>

    <!-- Main JS -->
    <script src="plantilla/assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="plantilla/assets/js/pages-auth.js"></script>
    <!-- Page JS -->
    <script src="js/login/login.js?rev=<?php echo time(); ?>"></script>
    <script>
        const rmcheck = document.querySelector("#remember"),
            usuarioImput = document.querySelector("#text_usuario"),
            passImput = document.querySelector("#text_pass");

        if (localStorage.checkbox && localStorage.checkbox != '') {
            rmcheck.setAttribute("checked", "checked");
            usuarioImput.value = localStorage.user;
            passImput.value = localStorage.pass;
        } else {
            rmcheck.removeAttribute("checked", "checked");
            usuarioImput.value = '';
            passImput.value = '';
        }

        function recuerdame() {
            if (rmcheck.checked && usuarioImput.value != "" && passImput.value != "") {
                localStorage.user = usuarioImput.value;
                localStorage.pass = passImput.value;
                localStorage.checkbox = rmcheck.value;
            } else {
                localStorage.user = "";
                localStorage.pass = "";
                localStorage.checkbox = "";
            }
        }
    </script>

</body>

</html>
