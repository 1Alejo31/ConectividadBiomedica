<?php

class GestorSession
{
    public function __construct()
    {
        session_start();
    }

    function statusSesion()
    {
        if (!isset($_SESSION['K_US'])) {
            $this->logout();
        }
    }

    function gestorSession()
    {
        if (isset($_SESSION['T_US']) && $_SESSION['T_US'] === "4151523041514578415178304D443D3D") {
            header("Location: /CrmConectividadBiomedica/pages/view/home/home.php");
            exit();
        } else if (isset($_SESSION['T_US']) && $_SESSION['T_US'] === "41515A304C6D4435415148304D4748304151483D") {
            header("Location: /CrmConectividadBiomedica/pages/view/cliente/clienteHome.php");
            exit();
        } else {
            $this->logout();
        }
    }

    function logout()
    {
        session_destroy();
        header("Location: /CrmConectividadBiomedica/index.php");
        exit();
    }
}