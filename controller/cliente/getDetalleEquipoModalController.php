<?php

require_once '../../models/cliente/getDetalleEquipoModalModel.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hvCodigo = $_POST['hvCodigo'] ?? '';
    $peUsuario = $_SESSION['K_US'] ?? '';
    
    if (empty($hvCodigo)) {
        echo json_encode([
            'status' => 1,
            'message' => 'CÓDIGO DE HOJA DE VIDA REQUERIDO',
            'datosEquipo' => []
        ]);
        exit;
    }
    
    if (empty($peUsuario)) {
        echo json_encode([
            'status' => 1,
            'message' => 'USUARIO NO AUTENTICADO',
            'datosEquipo' => []
        ]);
        exit;
    }
    
    $model = new GetDetalleEquipoModalModel();
    $response = $model->getDetalleEquipoModal($hvCodigo, $peUsuario);
    
    header('Content-Type: application/json');
    echo json_encode($response);
} else {
    echo json_encode([
        'status' => 1,
        'message' => 'MÉTODO NO PERMITIDO',
        'datosEquipo' => []
    ]);
}
?>