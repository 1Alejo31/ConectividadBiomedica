<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../../models/funcionario/saveUsuarioModel.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Obtener datos del POST
        $cedula = $_POST['cedula'] ?? '';
        $primerNombre = $_POST['primerNombre'] ?? '';
        $segundoNombre = $_POST['segundoNombre'] ?? '';
        $primerApellido = $_POST['primerApellido'] ?? '';
        $segundoApellido = $_POST['segundoApellido'] ?? '';
        $telefono = $_POST['telefono'] ?? '';
        $celular = $_POST['celular'] ?? '';
        $direccion = $_POST['direccion'] ?? '';
        $tipoFuncionario = $_POST['tipoFuncionario'] ?? '';
        $ips = $_POST['ips'] ?? '';

        // Validaciones básicas
        if (empty($cedula) || empty($primerNombre) || empty($primerApellido) || empty($tipoFuncionario)) {
            echo json_encode([
                'status' => 1,
                'message' => 'Los campos cédula, primer nombre, primer apellido y tipo de funcionario son obligatorios'
            ]);
            exit;
        }

        // Crear instancia del modelo y guardar
        $model = new SaveUsuarioModel();
        $result = $model->saveUsuario(
            $cedula,
            $primerNombre,
            $segundoNombre,
            $primerApellido,
            $segundoApellido,
            $telefono,
            $celular,
            $direccion,
            $tipoFuncionario,
            $ips
        );

        echo json_encode($result);
        
    } catch (Exception $e) {
        echo json_encode([
            'status' => 500,
            'message' => 'Error en el servidor: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'status' => 1,
        'message' => 'Método no permitido'
    ]);
}
?>