<?php
require_once __DIR__ . '/../../models/informeMantenimiento/getFuncionariosByIpsModel.php';

class GetFuncionariosByIpsController extends GetFuncionariosByIpsModel
{
    public function listar()
    {
        try {
            // Obtener el parámetro IPS
            $ips = $_POST['ips'] ?? $_GET['ips'] ?? null;
            
            if (!$ips) {
                $response = [
                    'status' => '1',
                    'message' => 'Parámetro IPS requerido',
                    'list' => [
                        'funcionarios' => []
                    ]
                ];
            } else {
                // Llamar al modelo
                $response = $this->getFuncionariosByIps($ips);
            }
            
            // Retornar respuesta JSON
            header('Content-Type: application/json');
            echo json_encode($response);
            
        } catch (Exception $e) {
            $response = [
                'status' => '1',
                'message' => 'Error en el controlador: ' . $e->getMessage(),
                'list' => [
                    'funcionarios' => []
                ]
            ];
            
            header('Content-Type: application/json');
            echo json_encode($response);
        }
    }
}

// Instanciar y ejecutar
$controller = new GetFuncionariosByIpsController();
$controller->listar();
?>